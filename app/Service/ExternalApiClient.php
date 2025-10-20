<?php

namespace App\Service;

use App\Enums\AuthTypeEnum;
use App\Models\ExternalApiConfig;
use App\Repository\ExternalApi\ExternalApiRepositoryInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class ExternalApiClient{

    public function __construct(
        protected ExternalApiRepositoryInterface $externalApiRepository,
    ){}

    /**
     * @throws ConnectionException
     */
    public function call(
        string $chatbotId,
        string $apiCode,
        string $endpointKeyOrCode,
        array $params = []
    ): array {
        $config = $this->externalApiRepository->findByCode($chatbotId, $apiCode);

        if (!$config) {
            Log::error("External API config not found/active for {$apiCode}.");
            throw new RuntimeException("External API config not found/active for {$apiCode}.");
        }

        // endpoints_config: array of objects
        $endpoints = $config->endpoints_config ?? [];
        $ep = $this->findEndpointByCode($endpoints, $endpointKeyOrCode);
        if (!$ep) {
            Log::error("Endpoint code '{$endpointKeyOrCode}' not found.");
            throw new RuntimeException("Endpoint code '{$endpointKeyOrCode}' not found.");
        }

        // credentials (mungkin terenkripsi)
        $credentials = $config->credentials;
        if ($credentials && is_string($credentials)) {
            $credentials = $this->tryDecryptJson($credentials);
        }

        $method  = strtoupper($ep['method'] ?? 'GET');
        $path    = $ep['url'] ?? '/';
        $timeout = (int) ($ep['timeout'] ?? 20);

        // Path replacement: /posts/{post_id}
        $path = preg_replace_callback('/\{(\w+)\}/', function ($m) use (&$params) {
            $key = $m[1];
            $val = Arr::pull($params, $key);
            if (is_null($val)) throw new RuntimeException("Missing path param: {$key}");
            return urlencode((string) $val);
        }, $path);

        $authType = null;
        if ($config->auth_type !== AuthTypeEnum::NONE){
            $authType = $config->auth_type->value;
        }

        $client = $this->buildClient($config->base_url, $authType, (array)$credentials, $timeout);

        $query = [];
        $body  = [];

        // param_map array: [{type:'query'|'field'|'header', field:'...'}]
        foreach ((array) ($ep['param_map'] ?? []) as $map) {
            $type = $map['type'] ?? null;
            $field = $map['field'] ?? null;
            if (!$field) continue;

            if (!array_key_exists($field, $params)) continue;
            $val = $params[$field];

            if ($type === 'query') {
                $query[$field] = $val;
            } elseif ($type === 'field') {
                Arr::set($body, $field, $val);
            }
//            elseif ($type === 'header') {
                // jika perlu dukung header dinamis, extend di sini
                // $headers[$field] = $val;
//            }
        }

        // Masukkan param yang tidak terpetakan (opsional: ke query untuk GET, ke body untuk POST/PUT/PATCH)
        $unmapped = array_diff_key($params, array_flip(array_column((array)$ep['param_map'], 'field')));
        if ($method === 'GET' || $method === 'DELETE') {
            $query = array_merge($unmapped, $query);
        } else {
            $body = array_merge($unmapped, $body);
        }

        $headers = (array) ($ep['headers'] ?? []);

        $url = ltrim($path, '/');

        $response = match ($method) {
            'GET'    => $client->withHeaders($headers)->get($url, $query),
            'DELETE' => $client->withHeaders($headers)->delete($url, $query),
            'POST'   => $client->withHeaders($headers)->asJson()->post($url, $body),
            'PUT'    => $client->withHeaders($headers)->asJson()->put($url, $body),
            'PATCH'  => $client->withHeaders($headers)->asJson()->patch($url, $body),
            default  => throw new RuntimeException("Unsupported method: {$method}"),
        };

        if ($response->failed()) {
            throw new RuntimeException("External API error ({$response->status()}): ".$response->body());
        }

        return $response->json() ?? ['raw' => $response->body()];
    }

    protected function findEndpointByCode(array $endpoints, string $code): ?array
    {
        foreach ($endpoints as $ep) {
            if (($ep['code'] ?? null) === $code) return $ep;
        }
        return null;
    }

    protected function tryDecryptJson(string $value): array
    {
        try {
            return json_decode(\Illuminate\Support\Facades\Crypt::decryptString($value), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            return json_decode($value, true) ?: [];
        }
    }

    protected function buildClient(string $baseUrl, ?string $authType, array $credentials = null, int $timeout): PendingRequest{
        $client = Http::baseUrl(rtrim($baseUrl, '/').'/')->timeout($timeout);

        if ($authType){
            $authType = strtolower($authType);

            return match ($authType) {
                'api_key_header' => $client->withHeaders([
                        $credentials['header_name'] ?? 'X-API-Key' => $credentials['api_key'] ?? '',
                ]),
                'bearer' => $client->withToken($credentials['access_token'] ?? $credentials['token'] ?? ''),
                'basic'  => $client->withBasicAuth($credentials['username'] ?? '', $credentials['password'] ?? ''),
                'custom_header' => $client->withHeaders((array) ($credentials['headers'] ?? [])),
                default => $client,
            };
        }

        return $client;
    }
}
