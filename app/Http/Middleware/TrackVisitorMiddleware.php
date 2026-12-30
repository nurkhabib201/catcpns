<?php

namespace App\Http\Middleware;

use App\Support\VisitorStats;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Dicatat sebelum halaman dibuat agar pengunjung saat ini
        // langsung ikut terhitung di footer.
        VisitorStats::record($request);

        return $next($request);
    }
}
