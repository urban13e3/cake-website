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
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // if(!Auth::check() || !Auth::user()->is_admin){
        //     return redirect('/')->with('error', 'Unauthorized access.');
        //     }
        //     return $next($request);


        if(!auth()->check()|| !auth()->user()->is_admin){
            return redirect('/')->with('error', 'Unauthorized access.');
        }
        return $next($request);

        // if (auth()->check() && auth()->user()->is_admin) {
        //     return $next($request); // Pass through
        // }

        // // Otherwise block or redirect
        // abort(403, 'Unauthorized access.');
    }
}
