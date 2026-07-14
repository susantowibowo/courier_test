<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiCredentialAuth
{
    public function handle(Request $request, Closure $next)
    {
        $clientId = $request->header('X-Client-Id') ?? $request->client_id;
        $apiKey   = $request->header('X-Api-Key') ?? $request->api_key;

        if (!$clientId || !$apiKey) {
            return response()->json([
                'status' => [
                    'code' => 401,
                    'description' => 'Client ID dan API Key wajib diisi'
                ]
            ], 401);
        }

        $valid = DB::table('api_credentials')
            ->where([
                'client_id'     => $clientId,
                'client_api'    => $apiKey,
                'client_name'   => 'Apps HRIS',
                'client_status' => '1',
            ])
            ->exists();

        if (!$valid) {
            return response()->json([
                'status' => [
                    'code' => 401,
                    'description' => 'Credential id dan api key tidak valid'
                ]
            ], 401);
        }

        return $next($request);
    }
}
