<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Dokumentasi\BulkDestroyDokumentasi;
use App\Actions\Dokumentasi\DestroyDokumentasi;
use App\Actions\Dokumentasi\StoreDokumentasi;
use App\Actions\Dokumentasi\UpdateDokumentasi;
use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AdminDokumentasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Dokumentasi::latest();

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status') && in_array($request->status, ['selesai', 'dalam_pengerjaan', 'perencanaan'])) {
            $query->where('status', $request->status);
        }

        $dokumentasis = $query->paginate(10)->appends($request->query());
        return view('admin.dokumentasi.index', compact('dokumentasis'));
    }

    public function bulkDestroy(Request $request, BulkDestroyDokumentasi $action)
    {
        $count = $action->handle($request);
        ActivityLogService::log('Dokumentasi', 'hapus data', [
            'ids' => $request->input('ids', []),
            'count' => $count,
        ]);
        return redirect('/admin/dokumentasi')->with('success', $count . ' dokumentasi berhasil dihapus.');
    }

    public function create()
    {
        return view('admin.dokumentasi.create');
    }

    public function store(Request $request, StoreDokumentasi $action)
    {
        try {
            $dokumentasi = $action->handle($request);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        ActivityLogService::log('Dokumentasi', 'tambahkan data', [
            'id' => $dokumentasi->id,
            'judul' => $dokumentasi->judul,
            'lokasi' => $dokumentasi->lokasi,
            'status' => $dokumentasi->status,
        ]);

        return redirect('/admin/dokumentasi')->with('success', 'Dokumentasi berhasil ditambahkan.');
    }

    public function edit(Dokumentasi $dokumentasi)
    {
        return view('admin.dokumentasi.edit', compact('dokumentasi'));
    }

    public function update(Request $request, Dokumentasi $dokumentasi, UpdateDokumentasi $action)
    {
        try {
            $dokumentasi = $action->handle($request, $dokumentasi);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        ActivityLogService::log('Dokumentasi', 'update data', [
            'id' => $dokumentasi->id,
            'judul' => $dokumentasi->judul,
            'lokasi' => $dokumentasi->lokasi,
            'status' => $dokumentasi->status,
        ]);

        return redirect('/admin/dokumentasi')->with('success', 'Dokumentasi berhasil diperbarui.');
    }

    public function destroy(Dokumentasi $dokumentasi, DestroyDokumentasi $action)
    {
        $payload = [
            'id' => $dokumentasi->id,
            'judul' => $dokumentasi->judul,
            'lokasi' => $dokumentasi->lokasi,
            'status' => $dokumentasi->status,
        ];
        $action->handle($dokumentasi);
        ActivityLogService::log('Dokumentasi', 'hapus data', $payload);
        return redirect('/admin/dokumentasi')->with('success', 'Dokumentasi berhasil dihapus.');
    }
}
