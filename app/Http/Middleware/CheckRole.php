<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user() || $request->user()->role !== $role) {
            if ($role === 'hr') {
                return redirect('/')->with('error', 'Akses ditolak. Halaman ini hanya untuk HRD.');
            }
            return redirect('/hr/dashboard')->with('error', 'Akses ditolak. Halaman ini hanya untuk Pelamar.');
        }

        return $next($request);
    }
}
