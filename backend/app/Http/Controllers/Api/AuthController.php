<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Support\Api\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

final class AuthController extends Controller
{
    /**
     * @throws ValidationException
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['nullable', 'string', 'in:admin,faculty,student'],
        ]);

        $role = Role::where('name', $data['role'] ?? 'student')->first();

        if (!$role) {
            $role = Role::firstOrCreate(['name' => 'student']);
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role_id' => $role->id,
        ]);

        $token = $user->createToken('mini-lms')->plainTextToken;

        return ApiResponse::success('User registered successfully.', [
            'user' => $user->load('role'),
            'token' => $token,
        ], 201);
    }

    /**
     * @throws ValidationException
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($data)) {
            throw ValidationException::withMessages([
                'email' => ['These credentials do not match our records.'],
            ]);
        }

        $user = Auth::user();
        $token = $user->createToken('mini-lms')->plainTextToken;

        return ApiResponse::success('Login successful.', [
            'user' => $user->load('role'),
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()?->currentAccessToken()?->delete();

        return ApiResponse::success('Logout successful.');
    }

    public function me(Request $request)
    {
        return ApiResponse::success('Authenticated user fetched successfully.', [
            'user' => $request->user()?->load('role'),
        ]);
    }
}
