<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyIntegrationKey
{
    public function handle(Request $request, Closure $next)
    {
        $secret = (string) config('services.stock_integration.shared_secret');
        $provided = (string) $request->header('X-Integration-Key');

        if ($secret === '' || $provided === '' || !hash_equals($secret, $provided)) {
            return response()->json(['message' => 'Invalid integration credentials.'], 401);
        }

        return $next($request);
    }
}
