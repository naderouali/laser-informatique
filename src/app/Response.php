<?php
declare(strict_types=1);

namespace App;

final class Response
{
    public static function json(array|object|null $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        if ($data === null) {
            echo json_encode(new \stdClass(), JSON_UNESCAPED_UNICODE);
            return;
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    public static function error(string $message, int $statusCode = 400, array $errors = []): void
    {
        self::json([
            'message' => $message,
            'errors' => $errors,
        ], $statusCode);
    }
}


