<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CatatAktivitas
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            Log::info('Aktivitas Admin', [
                'email' => $request->user()->email,
                'path'  => $request->path(),
                'method' => $request->method(),
            ]);
        }

        return $next($request);
    }
}