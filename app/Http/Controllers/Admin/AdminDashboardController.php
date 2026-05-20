<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Dokumentasi;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_paket' => Paket::count(),
            'total_dokumentasi' => Dokumentasi::count(),
            'total_testimoni' => Testimonial::count(),
            'total_faq' => Faq::count(),
            'total_admin' => User::whereHas('role', function ($query) {
                $query->where('name', 'Admin');
            })->count(),
            'total_super_admin' => User::whereHas('role', function ($query) {
                $query->where('name', 'SuperAdmin');
            })->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
