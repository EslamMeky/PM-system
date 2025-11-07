<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogUserActivity
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $user = $request->user();
        $endpoint = $request->path();
        $timestamp = now();

        Log::info('User activity', [
            'user_id' => $user?->id,
            'endpoint' => $endpoint,
            'timestamp' => $timestamp,
        ]);

        return $response;
    }
}
