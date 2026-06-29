<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Support\Api\ApiResponse;
use Illuminate\Http\Request;

final class RoleExampleController extends Controller
{
    public function admin(Request $request)
    {
        return ApiResponse::success('Admin access granted.', [
            'user' => $request->user()?->load('role'),
        ]);
    }

    public function faculty(Request $request)
    {
        return ApiResponse::success('Faculty access granted.', [
            'user' => $request->user()?->load('role'),
        ]);
    }

    public function student(Request $request)
    {
        return ApiResponse::success('Student access granted.', [
            'user' => $request->user()?->load('role'),
        ]);
    }
}
