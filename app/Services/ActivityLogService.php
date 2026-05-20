<?php

namespace App\Services;

use App\Models\ActivityLog;

class ActivityLogService
{
    public static function log(string $page, string $action, array|string|null $data = null): void
    {
        $user = session('admin_user');
        if (!$user || !isset($user->id)) {
            return;
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'nama' => $user->name ?? 'Admin',
            'halaman' => $page,
            'aksi' => $action,
            'data' => $data,
        ]);

        ActivityLog::cleanupOld();
    }
}
