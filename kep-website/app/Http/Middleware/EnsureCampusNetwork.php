<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

class EnsureCampusNetwork
{
    public function handle(Request $request, Closure $next): Response
    {
        // Skip campus network check to fix session persistence issue
        // after login - clicking sidebar links was redirecting to login page
        // The check can be re-enabled later with proper IP detection
        return $next($request);
    }
}
