<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginAttempt;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    private const ALLOWED_ROLES = [
        'Admin',
        'SuperAdmin',
    ];

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route($this->homeRouteForRole(session('admin_role')));
        }

        $roles = Role::whereIn('name', self::ALLOWED_ROLES)->get();
        return view('admin.login', compact('roles'));
    }

    public function login(Request $request)
    {
        $ip = $request->ip();
        $userAgent = $request->userAgent();
        $deviceKey = LoginAttempt::deviceKey($ip, $userAgent);

        // 1. Cek apakah device sedang diblokir
        $blocked = LoginAttempt::activeBlock($deviceKey);
        if ($blocked) {
            return view('admin.blocked', $this->blockedViewData($blocked, $ip));
        }

        // 2. Validasi Input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role_id' => 'required'
        ]);

        // 3. Ambil Role
        $role = Role::find($request->role_id);
        $roleName = $role ? $role->name : null;
        if (!$roleName || !in_array($roleName, self::ALLOWED_ROLES, true)) {
            return redirect()->back()
                ->withInput($request->only('email', 'role_id'))
                ->withErrors(['login' => 'Role tidak diizinkan.']);
        }

        // 4. Cari User berdasarkan email dan role
        $user = User::with('role')
            ->where('email', $request->email)
            ->where('role_id', $request->role_id)
            ->whereHas('role', function ($query) {
                $query->whereIn('name', self::ALLOWED_ROLES);
            })
            ->first();

        // 5. Cek Password menggunakan SHA1
        $sha1Password = sha1($request->password);
        $isValidSha1 = $user && hash_equals($user->password, $sha1Password);

        // 6. Jika Berhasil Login
        if ($isValidSha1) {
            session([
                'admin_logged_in' => true,
                'admin_user' => $user,
                'admin_role' => $user->role?->name,
                'admin_role_id' => $user->role_id,
                'admin_login_time' => now(),
            ]);

            LoginAttempt::resetAttempts($deviceKey);

            return redirect()->route($this->homeRouteForRole($user->role?->name));
        }

        // 7. Jika Gagal Login
        $attemptRecord = LoginAttempt::recordFailedAttempt($deviceKey, $ip, $userAgent);
        if ($attemptRecord->blocked_until && $attemptRecord->blocked_until->isFuture()) {
            return view('admin.blocked', $this->blockedViewData($attemptRecord, $ip));
        }

        $remaining = max(0, LoginAttempt::SHORT_BLOCK_THRESHOLD - $attemptRecord->attempts);

        return redirect()->back()
            ->withInput($request->only('email', 'role_id'))
            ->withErrors(['login' => "Kredensial salah. Sisa percobaan: {$remaining}"]);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user', 'admin_role', 'admin_role_id', 'admin_login_time']);
        return redirect()->route('admin.login');
    }

    private function homeRouteForRole(?string $roleName): string
    {
        return 'admin.dashboard';
    }
    private function blockedViewData(LoginAttempt $blocked, string $ip): array
    {
        return [
            'blockedLabel' => $blocked->blockDurationLabel(),
            'blockedMinutes' => $blocked->remainingBlockMinutes(),
            'blockedUntil' => $blocked->blocked_until,
            'isLongBlock' => $blocked->isLongBlock(),
            'ipAddress' => $ip,
        ];
    }
}