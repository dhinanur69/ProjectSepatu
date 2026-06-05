<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        // cek login manual pakai session
        if (!session()->has('user')) {
            return redirect('/login');
        }

        return $next($request);
    }
}