<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;

class FigmaService
{
    private $client;
    private $token;
    
    public function __construct()
    {
        $this->client = new Client();
        $this->token = env('FIGMA_ACCESS_TOKEN');
    }
    
    public function getDesignTokens($fileId)
    {
        return Cache::remember("figma_tokens_{$fileId}", 3600, function () use ($fileId) {
            $response = $this->client->get("https://api.figma.com/v1/files/{$fileId}", [
                'headers' => [
                    'X-Figma-Token' => $this->token
                ]
            ]);
            
            return json_decode($response->getBody(), true);
        });
    }
}