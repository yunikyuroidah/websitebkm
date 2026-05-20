<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        // Expire session after 1 hour
        $loginTime = session('admin_login_time');
        if ($loginTime && now()->diffInMinutes($loginTime) >= 60) {
            session()->forget(['admin_logged_in', 'admin_user', 'admin_login_time']);
            return redirect()->route('admin.login')->withErrors(['login' => 'Sesi telah berakhir. Silakan login kembali.']);
        }

        return $next($request);
    }
}
