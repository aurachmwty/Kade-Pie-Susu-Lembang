<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class CekMitra
{
    public function handle($request, Closure $next)
    {
    if (!Session::has('login_mitra')) {
        return redirect('/login-mitra')->with('error', 'Silakan login terlebih dahulu.');
    }
    return $next($request);
    }
}
