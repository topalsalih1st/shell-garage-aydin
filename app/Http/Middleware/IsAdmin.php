<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Kullanıcı oturum açmış ve admin ise geçişe izin ver
        if (Auth::check() && Auth::user()->is_admin == 1) {
            return $next($request);
        }

        // 2. Hiç giriş yapmamışsa giriş sayfasına yönlendir
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Lütfen önce yönetici girişi yapınız.');
        }

        // 3. Giriş yapmış ama admin değilse (normal müşteri) ana sayfaya yönlendir
        return redirect('/')->with('error', 'Bu alana erişim yetkiniz bulunmamaktadır.');
    }
}