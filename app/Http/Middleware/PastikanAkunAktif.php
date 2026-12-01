<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PastikanAkunAktif
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && ! Auth::user()->isAktif()) {
            Auth::logout();
            $request->session()->invalidate();

            return redirect('/masuk')->withErrors(['login' => 'Akun Anda tidak aktif.']);
        }

        return $next($request);
    }
}
