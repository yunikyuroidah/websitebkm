<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($inner) use ($search) {
                $inner->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('halaman', 'like', '%' . $search . '%')
                    ->orWhere('aksi', 'like', '%' . $search . '%')
                    ->orWhere('data', 'like', '%' . $search . '%');
            });
        }

        $logs = $query->paginate(15)->appends($request->query());

        return view('admin.activity-logs.index', compact('logs'));
    }
}
