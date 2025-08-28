<?php
declare(strict_types=1);

namespace App\Http;

class Request
{
    private array $queryParams;
    private array $postData;
    private array $server;
    private ?array $jsonBody;

    public function __construct()
    {
        $this->queryParams = $_GET ?? [];
        $this->postData = $_POST ?? [];
        $this->server = $_SERVER ?? [];
        $this->jsonBody = null;
    }

    public function method(): string
    {
        return strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');
    }

    public function path(): string
    {
        $uri = $this->server['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        return rtrim($path, '/') ?: '/';
    }

    public function header(string $name): ?string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        return $this->server[$key] ?? null;
    }

    public function json(): array
    {
        if ($this->jsonBody !== null) {
            return $this->jsonBody;
        }
        $raw = file_get_contents('php://input') ?: '';
        $decoded = json_decode($raw, true);
        $this->jsonBody = is_array($decoded) ? $decoded : [];
        return $this->jsonBody;
    }
}


