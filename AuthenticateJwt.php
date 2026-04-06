<?php

namespace App\Http\Middleware;

use App\Support\JwtService;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateJwt
{
    public function handle(Request $request, Closure $next): Response
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader || !preg_match('/Bearer\s+(\S+)/', $authHeader, $matches)) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Invalid or missing token',
            ], 401);
        }

        $payload = JwtService::decode($matches[1]);

        if (!$payload) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Invalid or missing token',
            ], 401);
        }

        $request->attributes->set('auth_user', $payload);

        return $next($request);
    }
}