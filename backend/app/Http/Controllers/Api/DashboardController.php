<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Support\Api\ApiResponse;
use Illuminate\Http\Request;

final class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()?->load('role');

        return ApiResponse::success('Dashboard data fetched successfully.', [
            'user' => $user,
            'stats' => [
                'courses' => 0,
                'assignments' => 0,
                'attendance' => 0,
            ],
        ]);
    }
}
