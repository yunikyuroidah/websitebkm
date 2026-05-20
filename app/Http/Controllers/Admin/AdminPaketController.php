<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Paket\BulkDestroyPaket;
use App\Actions\Paket\DestroyPaket;
use App\Actions\Paket\StorePaket;
use App\Actions\Paket\UpdatePaket;
use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AdminPaketController extends Controller
{
    public function index(Request $request)
    {
        $query = Paket::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($builder) use ($search) {
                $builder->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('kategori') && array_key_exists($request->kategori, Paket::KATEGORI_LABELS)) {
            $query->where('kategori', $request->kategori);
        }

        $pakets = $query->paginate(10)->appends($request->query());
        return view('admin.paket.index', compact('pakets'));
    }

    public function bulkDestroy(Request $request, BulkDestroyPaket $action)
    {
        $count = $action->handle($request);
        ActivityLogService::log('Paket Layanan', 'hapus data', [
            'ids' => $request->input('ids', []),
            'count' => $count,
        ]);
        return redirect('/admin/paket')->with('success', $count . ' paket berhasil dihapus.');
    }

    public function create()
    {
        return view('admin.paket.create');
    }

    public function store(Request $request, StorePaket $action)
    {
        try {
            $paket = $action->handle($request);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        ActivityLogService::log('Paket Layanan', 'tambahkan data', [
            'id' => $paket->id,
            'nama' => $paket->nama,
            'kategori' => $paket->kategori,
            'harga' => $paket->harga,
        ]);

        return redirect('/admin/paket')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Paket $paket)
    {
        return view('admin.paket.edit', compact('paket'));
    }

    public function update(Request $request, Paket $paket, UpdatePaket $action)
    {
        try {
            $paket = $action->handle($request, $paket);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        ActivityLogService::log('Paket Layanan', 'update data', [
            'id' => $paket->id,
            'nama' => $paket->nama,
            'kategori' => $paket->kategori,
            'harga' => $paket->harga,
            'is_active' => (bool) $paket->is_active,
        ]);

        return redirect('/admin/paket')->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Paket $paket, DestroyPaket $action)
    {
        $payload = [
            'id' => $paket->id,
            'nama' => $paket->nama,
            'kategori' => $paket->kategori,
        ];
        $action->handle($paket);
        ActivityLogService::log('Paket Layanan', 'hapus data', $payload);
        return redirect('/admin/paket')->with('success', 'Paket berhasil dihapus.');
    }

    public function toggleActive(Paket $paket)
    {
        $paket->update(['is_active' => !$paket->is_active]);
        ActivityLogService::log('Paket Layanan', 'update data', [
            'id' => $paket->id,
            'nama' => $paket->nama,
            'is_active' => (bool) $paket->is_active,
        ]);
        return response()->json(['success' => true, 'is_active' => (bool) $paket->is_active]);
    }
}
