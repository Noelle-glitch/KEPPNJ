<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

class EnsureCampusNetwork
{
    public function handle(Request $request, Closure $next): Response
    {
        $allowedIps = config('campus.allowed_ips', []);
        $userIp = $request->ip();

        foreach ($allowedIps as $allowedIp) {
            if (IpUtils::checkIp($userIp, trim($allowedIp))) {
                return $next($request);
            }
        }

        return response()->view('errors.campus-only', [], 404);
    }
}
