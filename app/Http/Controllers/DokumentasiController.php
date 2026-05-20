<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use Illuminate\Http\Request;

class DokumentasiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $query = Dokumentasi::latest();

        if ($status && in_array($status, ['selesai', 'dalam_pengerjaan', 'perencanaan'])) {
            $query->where('status', $status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('lokasi', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $dokumentasis = $query->paginate(12)->appends($request->query());
        return view('public.dokumentasi', compact('dokumentasis', 'status'));
    }

    public function show(Dokumentasi $dokumentasi)
    {
        return view('public.dokumentasi-detail', compact('dokumentasi'));
    }
}
