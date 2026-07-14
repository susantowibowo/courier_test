<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckToken
{
    public function handle(Request $request, Closure $next)
    {
        $token_id = $request->token_id;

        if (!$token_id) {
            return response()->json([
                'status' => false,
                'message' => 'Token required'
            ], 401);
        }

        $user_auth = DB::table('hris_tokens')
            ->where('ht_token', $token_id)
            ->where('ht_expires', '>', now())
            ->where('ht_delete', 0)
            ->first();

        if (!$user_auth) {
            return response()->json([
                'status' => [
                    'code' => 401,
                    'description' => 'Token tidak valid!'
                ]
            ]);
        }

        // optional: kirim user ke request
        $request->attributes->add(['auth_user' => $user_auth]);

        return $next($request);
    }
}
?>