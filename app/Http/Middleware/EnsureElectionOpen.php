<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureElectionOpen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $election = $request->route('election'); // Route-model bound
        abort_if(!$election || $election->status !== 'open', 403, 'Election not open.');
        abort_if(now()->lt($election->starts_at) || now()->gt($election->ends_at), 403, 'Out of time window.');
        return $next($request);
    }
}
