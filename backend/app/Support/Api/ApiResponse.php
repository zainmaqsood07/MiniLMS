<?php

declare(strict_types=1);

namespace App\Support\Api;

use Illuminate\Http\JsonResponse;

final class ApiResponse
{
    /**
     * @param array<mixed>|object|null $data
     */
    public static function success(string $message = '', array|object|null $data = null, int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data ?? new \stdClass(),
        ], $status);
    }

    /**
     * @param array<mixed>|object|null $data
     */
    public static function error(string $message = '', array|object|null $data = null, int $status = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => $data ?? new \stdClass(),
        ], $status);
    }
}

