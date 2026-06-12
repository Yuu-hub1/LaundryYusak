<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class CekLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('id_user')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = User::find(session('id_user'));
        if (!$user) {
            session()->flush();
            return redirect()->route('login')->with('error', 'Akun tidak ditemukan!');
        }

        if ($request->is('users*') && session('hakAkses') === 'kasir') {
            return redirect()->route('dashboard')->with('error', 'Kasir dilarang mengakses halaman kelola user!');
        }
        
        return $next($request);
    }
}