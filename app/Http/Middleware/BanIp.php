<?php

namespace App\Http\Middleware;

use App\Security\BannedIpList;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BanIp
{
    public function handle(Request $request, Closure $next): Response
    {
        if (BannedIpList::matches($request->ip())) {
            abort(403);
        }

        return $next($request);
    }
}
