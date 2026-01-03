<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    // Beschermt routes die enkel door admins mogen worden gebruikt
    public function handle(Request $request, Closure $next)
    {

        // Nakijken of user wel admin is
        if (!auth()->user()?->is_admin) {
            abort(403); // Error doorgeven
        }



        return $next($request);

    }

}
