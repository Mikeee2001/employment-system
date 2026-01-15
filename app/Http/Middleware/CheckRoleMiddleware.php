<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check())
            {
                return redirect('/signin');
            }

            $user = Auth::user();

            if (!in_array($user->role_as, $roles))
                {
                   return redirect('/signin')->with('error', "You don't have access to this page.");
                }

            return $next($request);
    }
}
