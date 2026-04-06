<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'username' => ['required', 'string', 'max:50'],
                'email' => ['required', 'email', 'max:100'],
                'password' => ['required', 'string', 'min:4'],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 400);
        }

        $existingUser = User::query()
            ->where('email', $data['email'])
            ->orWhere('username', $data['username'])
            ->exists();

        if ($existingUser) {
            return response()->json([
                'success' => false,
                'message' => 'User already exists',
            ], 409);
        }

        $user = User::query()->create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'userId' => $user->id,
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        try {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ]);
        } catch (ValidationException) {
            return response()->json([
                'success' => false,
                'message' => 'Email and password are required',
            ], 400);
        }

        $user = User::query()->where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password',
            ], 401);
        }

        $payload = [
            'iat' => time(),
            'exp' => time() + 86400,
            'userId' => $user->id,
            'email' => $user->email,
            'username' => $user->username,
        ];

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => JwtService::encode($payload),
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
            ],
        ]);
    }

    public function logout(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Logout successful',
        ]);
    }
}