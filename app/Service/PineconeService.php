<?php

namespace App\Service;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class PineconeService{
    protected string $apiKey;
    protected string $host;

    public function __construct()
    {
        $this->apiKey = env('PINECONE_KEY');
        $this->host   = env('PINECONE_HOST');

        if (empty($this->apiKey) || empty($this->host)) {
            throw new \RuntimeException('PINECONE_API_KEY atau PINECONE_INDEX_HOST belum diset.');
        }
    }

    /**
     * @throws ConnectionException
     */
    public function upsertVectors(array $vectors, ?string $namespace = null): array
    {
        $payload = [
            'vectors' => $vectors,
        ];
        $payload['namespace'] = $namespace;

        $resp = Http::withHeaders([
            'Api-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])
            ->post($this->host.'/vectors/upsert', $payload);

        if ($resp->failed()) {
            throw new \RuntimeException('Gagal upsert ke Pinecone: '.$resp->body());
        }

        return $resp->json();
    }

    /**
     * @throws ConnectionException
     */
    public function query(array $vector, int $topK = 5, ?string $namespace = null, ?array $filter = null, bool $includeValues=false, bool $includeMetadata=true): array{
        $payload = [
            'vector' => $vector,
            'topK' => $topK,
            'includeValues' => $includeValues,
            'includeMetadata' => $includeMetadata,
        ];

        if (!empty($namespace)) {
            $payload['namespace'] = $namespace;
        }
        if (!empty($filter)) {
            $payload['filter'] = $filter;
        }

        $resp = Http::withHeaders([
            'Api-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])
            ->post($this->host.'/query', $payload);

        if ($resp->failed()) {
            throw new \RuntimeException('Gagal query Pinecone: '.$resp->body());
        }

        return $resp->json();
    }
}
