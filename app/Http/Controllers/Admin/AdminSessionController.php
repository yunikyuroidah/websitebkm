<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Session;

class AdminSessionController extends Controller
{
    public function index()
    {
        $sessions = Session::orderByDesc('tanggal')->orderByDesc('waktu')->paginate(15);
        return view('admin.riwayat-penggunaan.index', compact('sessions'));
    }
}
