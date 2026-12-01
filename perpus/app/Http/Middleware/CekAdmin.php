<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class CekAdmin
{
    public function handle($request, Closure $next)
    {
        if (!Session::has('login_admin')) {
            return redirect('/admin')->with('error', 'Silakan login terlebih dahulu.');
        }
        return $next($request);
    }
}
