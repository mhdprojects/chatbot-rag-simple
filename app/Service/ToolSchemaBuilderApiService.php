<?php

namespace App\Service;

use App\Repository\ExternalApi\ExternalApiRepositoryInterface;
use Illuminate\Support\Str;

class ToolSchemaBuilderApiService{

    public function __construct(protected ExternalApiRepositoryInterface $externalApiRepository){}

    public function buildTools(string $chatbotId): array{
        $configs = $this->externalApiRepository->get($chatbotId);

        $tools = [];
        foreach ($configs as $cfg) {
            // FORMAT: [ { name, method, url, param_map:[{type, field}], description, code } ... ]
            $endpoints = $cfg->endpoints_config;

            foreach ($endpoints as $ep) {
                $code = (string) ($ep['code'] ?? Str::slug(($ep['name'] ?? 'endpoint'), '_'));
                $fnName = $this->toolName($cfg->api_name, $code);

                [$properties, $required] = $this->buildParamSchema($ep);

                $tools[] = [
                    'type' => 'function',
                    'function' => [
                        'name' => $fnName,
                        'description' => $this->buildDescription($cfg->api_name, $ep),
                        'parameters' => [
                            'type' => 'object',
                            'properties' => $properties,
                            'required' => $required,
                            'additionalProperties' => true,
                        ],
                    ],
                ];
            }
        }

        return $tools;
    }

    protected function toolName(string $apiName, string $code): string{
        return Str::slug($apiName, '_').'__'.Str::slug($code, '_');
    }

    protected function buildDescription(string $apiName, array $ep): string{
        $desc = $ep['description'] ?? ($ep['name'] ?? 'Endpoint');
        $method = strtoupper($ep['method'] ?? 'GET');
        $url = $ep['url'] ?? '/';
        return trim("{$desc} [API: {$apiName}, {$method} {$url}]");
    }

    /**
     * Buat schema parameter:
     * - path params: dari url pattern /{id}
     * - query params: dari param_map.type == 'query'
     * - body fields: dari param_map.type == 'field'
     */
    protected function buildParamSchema(array $ep): array{
        $properties = [];
        $required = [];

        // 1) Path params dari URL, ex: /posts/{post_id}
        if (!empty($ep['url'])) {
            if (preg_match_all('/\{(\w+)\}/', $ep['url'], $m)) {
                foreach ($m[1] as $p) {
                    // Path → wajib & string
                    $properties[$p] = [
                        'type' => 'string',
                        'description' => 'Path parameter "'.$p.'".'
                    ];
                    $required[] = $p;
                }
            }
        }

        // 2) param_map: query/field/header → treat as string secara default
        foreach ((array) ($ep['param_map'] ?? []) as $map) {
            $type  = $map['type']  ?? null; // 'query' | 'field' | 'header'
            $field = $map['field'] ?? null;
            if (!$field) continue;

            // Jangan duplikasi kalau sudah ada (mis. juga jadi path param)
            if (!array_key_exists($field, $properties)) {
                $desc = match ($type) {
                    'query'  => "Query parameter \"{$field}\"",
                    'field'  => "Body field \"{$field}\"",
                    'header' => "Header \"{$field}\"",
                    default  => "Parameter \"{$field}\"",
                };

                // Default aman: string
                $properties[$field] = [
                    'type' => 'string',
                    'description' => $desc,
                ];
            }
            // Catatan: tidak otomatis required; atur sendiri jika memang wajib
        }

        // 3) Fallback 'q' hanya jika belum ada
        if (!isset($properties['q'])) {
            $properties['q'] = [
                'type' => 'string',
                'description' => 'Kata kunci pencarian (opsional).'
            ];
        }

        // Unique & return
        $required = array_values(array_unique($required));

        return [$properties, $required];
    }
}
