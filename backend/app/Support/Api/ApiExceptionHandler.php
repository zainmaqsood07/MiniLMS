<?php

declare(strict_types=1);

namespace App\Support\Api;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

final class ApiExceptionHandler
{
    public function handle(Request $request, Throwable $e)
    {
        $status = 500;
        $message = 'Server Error';
        $data = null;

        if ($e instanceof ValidationException) {
            $status = 422;
            $message = 'The given data was invalid.';
            $data = [
                'errors' => $e->errors(),
            ];

            return ApiResponse::error($message, $data, $status);
        }

        if ($e instanceof AuthorizationException) {
            $status = 403;
            $message = $e->getMessage() ?: 'Forbidden';

            return ApiResponse::error($message, null, $status);
        }

        if ($e instanceof HttpExceptionInterface) {
            $status = $e->getStatusCode();
            $message = $e->getMessage() ?: 'HTTP Error';

            return ApiResponse::error($message, null, $status);
        }

        if ($e instanceof QueryException) {
            $status = 500;
            $message = 'Database Error';

            return ApiResponse::error($message, null, $status);
        }

        return ApiResponse::error($message, null, $status);
    }
}


