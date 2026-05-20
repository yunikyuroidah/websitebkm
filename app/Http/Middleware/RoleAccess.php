<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleAccess
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $roleName = session('admin_role');

        if (!$roleName) {
            return redirect()->route('admin.login');
        }

        if ($roles && !in_array($roleName, $roles, true)) {
            session()->forget(['admin_logged_in', 'admin_user', 'admin_role', 'admin_role_id', 'admin_login_time']);
            return redirect()->route('admin.login')
                ->withErrors(['login' => 'Akses tidak diizinkan untuk role ini.']);
        }

        return $next($request);
    }

    private function homeRouteForRole(string $roleName): string
    {
        return 'admin.dashboard';
    }
}
