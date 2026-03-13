<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class IdempotencyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('POST')) {
            return $next($request);
        }

        $idempotencyKey = $request->header('X-Idempotency-Key');

        if (! $idempotencyKey) {
            return $next($request);
        }

        $cacheKey = "idempotency_key:{$idempotencyKey}";

        if (Cache::has($cacheKey)) {
            return response()->json([
                'error' => 'Uma solicitação idêntica já foi processada recentemente.',
                'message' => 'Duplicate request detected.',
            ], 409);
        }

        Cache::put($cacheKey, true, now()->addMinutes(10));

        return $next($request);
    }
}
