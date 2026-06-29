<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Support\Api\ApiResponse;
use Illuminate\Http\Request;

final class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()?->load(['role']);

        return ApiResponse::success('Profile fetched successfully.', [
            'user' => $user,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'unique:users,email,' . $user->id],
        ]);

        $user->fill($data);
        $user->save();

        return ApiResponse::success('Profile updated successfully.', [
            'user' => $user->fresh()->load('role'),
        ]);
    }
}
