<?php

namespace App\AiAgent;

use Illuminate\Support\Facades\Log;

class ChatGPT{
    private string $baseUrl;
    private string $apiKey;

    public function __construct(){
        $this->baseUrl = env('OPENAI_BASE_URL', 'https://api.openai.com');
        $this->apiKey = env('OPENAI_API_KEY');
    }

    /**
     * @throws \Exception
     */
    public function getChatCompletion(array $messages, array $tools = null): array{
        $client = new \GuzzleHttp\Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
        ]);

        $body['model']      = env('OPENAI_MODEL', 'gpt-4o-mini');
        $body['messages']   = $messages;

        if ($tools){
            $body['tools']          = $tools;
            $body['tool_choice']    = 'auto';
        }

        Log::info("Body getChatCompletion");
        Log::info(json_encode($body));

        try {
            $response = $client->post('/v1/chat/completions', [
                'json' => $body,
            ]);

            $responseText = $response->getBody()->getContents();
            Log::info('Response getChatCompletion');
            Log::info($responseText);
            return json_decode($responseText, true);
        } catch (\GuzzleHttp\Exception\GuzzleException $e) {
            Log::error($e->getMessage());
            throw new \Exception('Error communicating with OpenAI: ' . $e->getMessage());
        }
    }

    /**
     * @throws \Exception
     */
    public function getEmbedding(string $input, string $model = 'text-embedding-3-small'): array{
        $client = new \GuzzleHttp\Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
        ]);

        try {
            $response = $client->post('/v1/embeddings', [
                'json' => [
                    'model' => $model,
                    'input' => $input,
                ],
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\GuzzleException $e) {
            Log::error($e->getMessage());
            throw new \Exception('Error communicating with OpenAI: ' . $e->getMessage());
        }
    }
}
