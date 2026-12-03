<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveApplicant
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if(in_array($request->user()->status, ['pending_approval', 'suspended', 'not_qualified'], true), 403, 'An approved active account is required.');

        return $next($request);
    }
}
