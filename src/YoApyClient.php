<?php

namespace YoApy\Laravel;

use Illuminate\Support\Facades\Http;
use YoApy\Laravel\Exceptions\YoApyException;

class YoApyClient
{
    protected string $baseUrl;
    protected string $keyId;
    protected string $secretHex;
    protected int $timeout;

    public function __construct(string $baseUrl, string $keyId, string $secretHex, int $timeout = 30)
    {
        $this->baseUrl  = rtrim($baseUrl, '/');
        $this->keyId    = $keyId;
        $this->secretHex= $secretHex;
        $this->timeout  = $timeout;
    }

    public function authPing(): array { return $this->get('/v1/auth_ping'); }
    public function createPost(array $payload): array { return $this->post('/v1/posts', $payload); }
    public function getTaskResult(string $taskId): array { return $this->get('/v1/get_task_result', ['task_id' => $taskId]); }

    protected function get(string $path, array $query = []): array
    {
        $path = HmacSigner::normalizePath($path);
        $sig  = HmacSigner::sign('GET', $path, '', $this->secretHex);
        $headers = [
            'X-Key-Id'    => $this->keyId,
            'X-Timestamp' => (string)$sig['timestamp'],
            'X-Nonce'     => $sig['nonce'],
            'X-Signature' => $sig['signature'],
        ];
        $resp = Http::withHeaders($headers)->timeout($this->timeout)->baseUrl($this->baseUrl)->get($path, $query);
        return $this->handle($resp);
    }

    protected function post(string $path, array $json): array
    {
        $path = HmacSigner::normalizePath($path);
        $body = json_encode($json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($body === false) throw new YoApyException('Failed to encode JSON body');

        $sig = HmacSigner::sign('POST', $path, $body, $this->secretHex);
        $headers = [
            'Content-Type' => 'application/json',
            'X-Key-Id'     => $this->keyId,
            'X-Timestamp'  => (string)$sig['timestamp'],
            'X-Nonce'      => $sig['nonce'],
            'X-Signature'  => $sig['signature'],
        ];
        $resp = Http::withHeaders($headers)->timeout($this->timeout)->baseUrl($this->baseUrl)->withBody($body, 'application/json')->post($path);
        return $this->handle($resp);
    }

    protected function handle($response): array
    {
        if ($response->successful()) {
            $data = $response->json();
            return $data ?? ['raw' => (string)$response->body()];
        }
        throw new YoApyException('YoApy API error: HTTP ' . $response->status() . ' — ' . $response->body());
    }
}
