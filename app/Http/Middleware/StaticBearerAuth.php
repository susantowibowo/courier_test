<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StaticBearerAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'status' => [
                    'code' => 401,
                    'description' => 'Bearer token tidak ditemukan'
                ]
            ], 401);
        }

        $validToken = config('api.static_bearer_token');

        // timing attack safe compare
        if (!hash_equals($validToken, $token)) {
            return response()->json([
                'status' => [
                    'code' => 401,
                    'description' => 'Bearer token tidak valid'
                ]
            ], 401);
        }

        return $next($request);
    }
}
