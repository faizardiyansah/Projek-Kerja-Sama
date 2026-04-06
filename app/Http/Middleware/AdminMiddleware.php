<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Bypass Login untuk Pengembangan (Auto-login Admin)
        if (!Auth::check()) {
            $admin = \App\Models\User::where('role', 'admin')->first();
            if ($admin) {
                Auth::login($admin);
            }
        }

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk administrator.');
        }

        return $next($request);
    }
}
