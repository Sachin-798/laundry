<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {  
        $user = Auth::user();
        if (!$user || $user->role !== 'superadmin') {
            // redirect to login or unauthorized page
            return redirect('/')->with('error', 'Unauthorized access.');
        }
        return $next($request);
    }
}
