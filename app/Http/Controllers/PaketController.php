<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->get('kategori', 'semua');

        $query = Paket::active();

        if (array_key_exists($kategori, Paket::KATEGORI_LABELS)) {
            $query->where('kategori', $kategori);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($builder) use ($search) {
                $builder->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $pakets = $query->latest()->paginate(12)->appends($request->query());

        return view('public.paket', compact('pakets', 'kategori'));
    }

    public function show(Paket $paket)
    {
        return view('public.paket-detail', compact('paket'));
    }
}
