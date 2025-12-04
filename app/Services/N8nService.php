<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class N8nService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = env('N8N_URL');
        $this->apiKey = env('N8N_API_KEY');
    }

    public function triggerWorkflow($workflowId, $data = [])
    {
        $url = "{$this->baseUrl}/webhook/{$workflowId}";
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
        ])->post($url, $data);

        return $response->json();
    }
}