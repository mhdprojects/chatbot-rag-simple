<?php

namespace App\Service;

use App\Enums\KnowledgeStatusEnum;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * SemanticSearchService (versi schema: knowledge & knowledge_chunks)
 *
 * Tabel:
 *  - knowledge(id uuid, team_id uuid, chatbot_id uuid, status, deleted_at, created_at, ...)
 *  - knowledge_chunks(id uuid, knowledge_id uuid, text, vector (pgvector), tsv tsvector,
 *                     token_count text, chunk_index int, deleted_at, created_at, ...)
 *
 * Catatan:
 *  - Operator cosine pgvector: <=>
 *  - Disarankan index:
 *      CREATE INDEX kc_vector_ivfflat ON knowledge_chunks USING ivfflat (vector vector_cosine_ops) WITH (lists=100);
 *      CREATE INDEX kc_tsv_gin       ON knowledge_chunks USING GIN (tsv);
 *  - Pastikan filter soft delete (deleted_at IS NULL) & status dokumen jika perlu (mis. status='ready').
 */
class SemanticSearchService{

    /**
     * Pencarian RAG utama.
     *
     * @param string $teamId      UUID
     * @param string $chatbotId   UUID
     * @param array  $queryEmbedding  array<float>
     * @param array  $opts  = [
     *   'k' => 5,
     *   'k_vec' => 50,
     *   'lambda' => 0.7,
     *   'qtext' => null,          // string untuk hybrid
     *   'hybrid' => false,
     *   'filters' => [
     *       'knowledge_ids' => string[] UUID,
     *       'since' => 'YYYY-MM-DD',
     *       'until' => 'YYYY-MM-DD',
     *       'min_chunk_index' => int,
     *       'max_chunk_index' => int,
     *       'only_ready' => true,
     *   ],
     *   'include_text' => true,
     *   'include_score' => true,
     *   'include_embedding' => false,
     * ]
     */
    public function search(string $teamId, string $chatbotId, array $queryEmbedding, array $opts = []): array
    {
        $k                 = (int)   ($opts['k']                 ?? 5);
        $kVec              = (int)   ($opts['k_vec']             ?? 50);
        $lambda            = (float) ($opts['lambda']            ?? 0.7);
        $qtext             =          $opts['qtext']             ?? null;
        $hybrid            = (bool)   ($opts['hybrid']            ?? false);
        $filters           =          $opts['filters']           ?? [];
        $includeText       = (bool)   ($opts['include_text']      ?? true);
        $includeScore      = (bool)   ($opts['include_score']     ?? true);
        $includeEmbedding  = (bool)   ($opts['include_embedding'] ?? false);

        $baseFilterSql = $this->buildBaseFilters($teamId, $chatbotId, $filters);

        if ($hybrid && $qtext) {
            $candidates = $this->fetchHybridCandidates(
                $queryEmbedding,
                $qtext,
                $kVec,
                $lambda,
                $baseFilterSql,
                $filters,
                $includeText,
                $includeEmbedding
            );
        } else {
            $candidates = $this->fetchVectorCandidates(
                $queryEmbedding,
                $kVec,
                $baseFilterSql,
                $filters,
                $includeText,
                $includeEmbedding
            );
        }

        if (empty($candidates)) return [];

        $final = $this->mmrRerank($candidates, $queryEmbedding, $k, $lambda);

        $out = [];
        foreach ($final as $row) {
            $item = [
                'chunk_id'    => $row['chunk_id'],
                'knowledge_id'=> $row['knowledge_id'],
            ];
            if ($includeText)  { $item['text']  = $row['text']  ?? null; }
            if ($includeScore) { $item['score'] = $row['sim_q'] ?? null; }
            $out[] = $item;
        }
        return $out;
    }

    /** ==================== Query Builders ==================== */

    private function fetchVectorCandidates(
        array $queryEmbedding,
        int $kVec,
        string $baseFilterSql,
        array $filters,
        bool $includeText,
        bool $includeEmbedding
    ): array {
        $params = [
            'query_embedding' => $this->toPgvectorLiteral($queryEmbedding),
            'k'               => $kVec,
        ];
        $where = $baseFilterSql; // sudah berisi AND ...

        if (!empty($filters['min_chunk_index'])) { $where .= ' AND kc.chunk_index >= :min_ci'; $params['min_ci'] = (int)$filters['min_chunk_index']; }
        if (!empty($filters['max_chunk_index'])) { $where .= ' AND kc.chunk_index <= :max_ci'; $params['max_ci'] = (int)$filters['max_chunk_index']; }

        $select = 'kc.id AS chunk_id, kc.knowledge_id, kc.vector <=> :query_embedding AS distance';
        if ($includeText)      { $select .= ', kc.text'; }
        if ($includeEmbedding) { $select .= ', kc.vector'; }

        $sql = "
            SELECT {$select}
            FROM knowledge_chunks kc
            JOIN knowledge k ON k.id = kc.knowledge_id
            WHERE {$where}
            ORDER BY distance ASC
            LIMIT :k
        ";

        $pdo  = DB::getPdo();
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $val) {
            $type = ($key === 'k') ? \PDO::PARAM_INT : \PDO::PARAM_STR;
            $stmt->bindValue(':'.$key, $val, $type);
        }
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($rows as &$r) {
            $dist       = (float) ($r['distance'] ?? 1);
            $r['sim_q'] = $this->distanceToSimilarity($dist);
            if ($includeEmbedding && isset($r['vector'])) {
                $r['embedding'] = $this->parsePgvector($r['vector']);
            }
        }
        return $rows;
    }

    private function fetchHybridCandidates(
        array $queryEmbedding,
        string $qtext,
        int $kVec,
        float $lambda,
        string $baseFilterSql,
        array $filters,
        bool $includeText,
        bool $includeEmbedding
    ): array {
        $params = [
            'query_embedding' => $this->toPgvectorLiteral($queryEmbedding),
            'qtext'           => $qtext,
            'k_vec'           => $kVec,
        ];

        $where = $baseFilterSql;
        if (!empty($filters['min_chunk_index'])) { $where .= ' AND kc.chunk_index >= :min_ci'; $params['min_ci'] = (int)$filters['min_chunk_index']; }
        if (!empty($filters['max_chunk_index'])) { $where .= ' AND kc.chunk_index <= :max_ci'; $params['max_ci'] = (int)$filters['max_chunk_index']; }

        $select = 'kc.id AS chunk_id, kc.knowledge_id, vec.dist_vec, txt.rank_txt';
        if ($includeText)      { $select .= ', kc.text'; }
        if ($includeEmbedding) { $select .= ', kc.vector'; }

        $sql = "
            WITH vec AS (
              SELECT kc.id AS chunk_id, (kc.vector <=> :query_embedding) AS dist_vec
              FROM knowledge_chunks kc
              JOIN knowledge k ON k.id = kc.knowledge_id
              WHERE {$where}
              ORDER BY dist_vec ASC
              LIMIT :k_vec
            ),
            txt AS (
              SELECT kc.id AS chunk_id, ts_rank(kc.tsv, plainto_tsquery('simple', :qtext)) AS rank_txt
              FROM knowledge_chunks kc
              JOIN knowledge k ON k.id = kc.knowledge_id
              WHERE {$where}
                AND kc.tsv @@ plainto_tsquery('simple', :qtext)
              ORDER BY rank_txt DESC
              LIMIT :k_vec
            )
            SELECT {$select},
                   (COALESCE(1 - (vec.dist_vec / (vec.dist_vec + 1)), 0)) * :lambda
                 + (COALESCE(txt.rank_txt / (txt.rank_txt + 1), 0)) * (1 - :lambda) AS hybrid_score
            FROM knowledge_chunks kc
            LEFT JOIN vec ON vec.chunk_id = kc.id
            LEFT JOIN txt ON txt.chunk_id = kc.id
            WHERE (vec.chunk_id IS NOT NULL OR txt.chunk_id IS NOT NULL)
            ORDER BY hybrid_score DESC
            LIMIT :k_vec
        ";

        $pdo  = DB::getPdo();
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $val) {
            $type = ($key === 'k_vec') ? \PDO::PARAM_INT : \PDO::PARAM_STR;
            $stmt->bindValue(':'.$key, $val, $type);
        }
        $stmt->bindValue(':lambda', $lambda, \PDO::PARAM_STR);
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($rows as &$r) {
            $vecPart = isset($r['dist_vec']) ? $this->distanceToSimilarity((float)$r['dist_vec']) : 0.0;
            $txtPart = isset($r['rank_txt']) ? ((float)$r['rank_txt'] / ((float)$r['rank_txt'] + 1.0)) : 0.0;
            $r['sim_q'] = $lambda * $vecPart + (1 - $lambda) * $txtPart;
            if ($includeEmbedding && isset($r['vector'])) {
                $r['embedding'] = $this->parsePgvector($r['vector']);
            }
        }
        return $rows;
    }

    /** ==================== MMR Re-rank ==================== */

    private function mmrRerank(array $candidates, array $queryEmbedding, int $k, float $lambda): array
    {
        if ($k <= 0) return [];
        // Sort awal by sim_q desc
        usort($candidates, fn($a,$b) => ($b['sim_q'] ?? 0) <=> ($a['sim_q'] ?? 0));

        $selected = [];
        $selectedEmb = [];

        if (empty($candidates)) return [];
        $first = array_shift($candidates);
        $selected[] = $first;
        if (isset($first['embedding']) && is_array($first['embedding'])) {
            $selectedEmb[] = $first['embedding'];
        }

        while (count($selected) < $k && !empty($candidates)) {
            $bestIdx = -1; $bestScore = -INF;
            foreach ($candidates as $idx => $cand) {
                $simQ = (float) ($cand['sim_q'] ?? 0);
                $maxSimToS = 0.0;
                if (!empty($selectedEmb) && isset($cand['embedding']) && is_array($cand['embedding'])) {
                    foreach ($selectedEmb as $se) {
                        $maxSimToS = max($maxSimToS, $this->cosine($cand['embedding'], $se));
                    }
                }
                $mmr = $lambda * $simQ - (1 - $lambda) * $maxSimToS;
                if ($mmr > $bestScore) { $bestScore = $mmr; $bestIdx = $idx; }
            }
            $pick = $candidates[$bestIdx];
            $selected[] = $pick;
            if (isset($pick['embedding']) && is_array($pick['embedding'])) {
                $selectedEmb[] = $pick['embedding'];
            }
            array_splice($candidates, $bestIdx, 1);
        }
        return $selected;
    }

    /** ==================== Helpers ==================== */

    private function buildBaseFilters(string $teamId, string $chatbotId, array $filters): string
    {
        // Soft delete & tenant scoping
        $where = "k.deleted_at IS NULL AND kc.deleted_at IS NULL AND k.team_id = '{$teamId}' AND k.chatbot_id = '{$chatbotId}'";
        // status dokumen
        $status = KnowledgeStatusEnum::COMPLETED->value;
        $where .= " AND k.status = '{$status}'";
//        if (!empty($filters['only_ready'])) {
//            $status = KnowledgeStatusEnum::COMPLETED->value;
//            $where .= " AND k.status = '{$status}'";
//        }

        // tanggal berdasar created_at knowledge
        if (!empty($filters['since'])) { $where .= ' AND k.created_at >= :since'; }
        if (!empty($filters['until'])) { $where .= ' AND k.created_at <= :until'; }
        // filter dokumen tertentu
        if (!empty($filters['knowledge_ids'])) {
            // Gunakan ANY(uuid[]). Binding array uuid ke string literal {uuid,uuid}
            $ids = array_map(fn($x) => (string)$x, $filters['knowledge_ids']);
            $list = '{'.implode(',', $ids).'}';
            // Trik: kita tidak bisa bind di sini; kembalikan placeholder & pada eksekusi query, append AND kc.knowledge_id = ANY(:k_ids)
            $where .= ' AND kc.knowledge_id = ANY(:k_ids)';
            // Simpan di session PDO? Tidak; builder pemanggil fungsi akan mengikat :k_ids di method fetch*.
            // Untuk menjaga kerapihan, kita tidak mengikat di sini, tapi di fetch* setelah params dibuat.
        }
        // Return string; pengikatan param dilakukan di fetch* methods
        // Tambahkan base params via caller
        return $where;
    }

    private function distanceToSimilarity(float $dist): float
    {
        return 1.0 - ($dist / ($dist + 1.0));
    }

    private function toPgvectorLiteral(array $v): string
    {
        $nums = array_map(fn($x) => is_numeric($x) ? (string)(float)$x : '0', $v);
        return '['.implode(',', $nums).']';
    }

    private function parsePgvector($val): ?array
    {
        if ($val === null) return null;
        if (is_array($val)) return array_map('floatval', $val);
        $s = trim((string)$val, "[]{} ");
        if ($s === '') return [];
        return array_map('floatval', explode(',', $s));
    }

    private function cosine(?array $a, ?array $b): float
    {
        if (!$a || !$b) return 0.0;
        $len = min(count($a), count($b));
        if ($len === 0) return 0.0;
        $dot=0.0; $na=0.0; $nb=0.0;
        for ($i=0; $i<$len; $i++) {
            $ai=(float)$a[$i]; $bi=(float)$b[$i];
            $dot += $ai*$bi; $na += $ai*$ai; $nb += $bi*$bi;
        }
        if ($na<=0 || $nb<=0) return 0.0;
        return $dot / (sqrt($na)*sqrt($nb));
    }
}
