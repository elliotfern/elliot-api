<?php

//src/Infraestructure/Http/ApiResponse.php
namespace Infrastructure\Http;

use Symfony\Component\HttpFoundation\JsonResponse;

class ApiResponse
{
    public static function success(string $message = '', $data = null, int $httpCode = 200): JsonResponse
    {
        $payload = [
            'status' => 'success',
            'message' => $message,
            'errors' => [],
            'data' => $data,
        ];

        return new JsonResponse($payload, $httpCode);
    }

    public static function error(string $message = '', array $errors = [], int $httpCode = 400): JsonResponse
    {
        $payload = [
            'status' => 'error',
            'message' => $message,
            'errors' => $errors,
            'data' => null,
        ];

        return new JsonResponse($payload, $httpCode);
    }
}
