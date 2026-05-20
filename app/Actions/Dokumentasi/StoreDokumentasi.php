<?php

namespace App\Actions\Dokumentasi;

use App\Models\Dokumentasi;
use App\Services\ImageService;
use Illuminate\Http\Request;

class StoreDokumentasi
{
    public function handle(Request $request): Dokumentasi
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'lokasi' => 'nullable|string|max:255',
            'tanggal_proyek' => 'nullable|date',
            'status' => 'required|in:selesai,dalam_pengerjaan,perencanaan',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = ImageService::toDataUri($request->file('gambar'));
        }

        $validated['user_id'] = session('admin_user')->id;

        return Dokumentasi::create($validated);
    }
}
