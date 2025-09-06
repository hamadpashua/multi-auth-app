<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //check if user is authenticated
        if (Auth::check()) {
            //check if user is admin
            if (Auth::user()->role == '1') {
                return $next($request);
            }
            return to_route('user.dashboard');
        }
        return $next($request);
    }
}
