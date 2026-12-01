<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class CekPelanggan
{
    public function handle($request, Closure $next)
{
    // dd(Session::all()); ← hapus atau comment baris ini
    
    if (!Session::has('login_pelanggan')) {
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
    }
    return $next($request);
}
}
