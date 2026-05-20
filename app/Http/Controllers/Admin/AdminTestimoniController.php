<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Testimoni\BulkDestroyTestimoni;
use App\Actions\Testimoni\DestroyTestimoni;
use App\Actions\Testimoni\StoreTestimoni;
use App\Actions\Testimoni\UpdateTestimoni;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AdminTestimoniController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::latest();

        if ($request->filled('search')) {
            $query->where('nama_client', 'like', '%' . $request->search . '%');
        }

        $testimonials = $query->paginate(10)->appends($request->query());
        return view('admin.testimoni.index', compact('testimonials'));
    }

    public function bulkDestroy(Request $request, BulkDestroyTestimoni $action)
    {
        $count = $action->handle($request);
        ActivityLogService::log('Testimoni', 'hapus data', [
            'ids' => $request->input('ids', []),
            'count' => $count,
        ]);
        return redirect('/admin/testimoni')->with('success', $count . ' testimoni berhasil dihapus.');
    }

    public function create()
    {
        return view('admin.testimoni.create');
    }

    public function store(Request $request, StoreTestimoni $action)
    {
        try {
            $testimonial = $action->handle($request);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        ActivityLogService::log('Testimoni', 'tambahkan data', [
            'id' => $testimonial->id,
            'nama_client' => $testimonial->nama_client,
            'perusahaan' => $testimonial->perusahaan,
            'rating' => $testimonial->rating,
        ]);

        return redirect('/admin/testimoni')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimoni.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial, UpdateTestimoni $action)
    {
        try {
            $testimonial = $action->handle($request, $testimonial);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        ActivityLogService::log('Testimoni', 'update data', [
            'id' => $testimonial->id,
            'nama_client' => $testimonial->nama_client,
            'perusahaan' => $testimonial->perusahaan,
            'rating' => $testimonial->rating,
        ]);

        return redirect('/admin/testimoni')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial, DestroyTestimoni $action)
    {
        $payload = [
            'id' => $testimonial->id,
            'nama_client' => $testimonial->nama_client,
            'perusahaan' => $testimonial->perusahaan,
            'rating' => $testimonial->rating,
        ];
        $action->handle($testimonial);
        ActivityLogService::log('Testimoni', 'hapus data', $payload);
        return redirect('/admin/testimoni')->with('success', 'Testimoni berhasil dihapus.');
    }
}
