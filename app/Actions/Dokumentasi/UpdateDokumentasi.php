<?php

namespace App\Actions\Dokumentasi;

use App\Models\Dokumentasi;
use App\Services\ImageService;
use Illuminate\Http\Request;

class UpdateDokumentasi
{
    public function handle(Request $request, Dokumentasi $dokumentasi): Dokumentasi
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
        } else {
            unset($validated['gambar']);
        }

        $dokumentasi->update($validated);

        return $dokumentasi;
    }
}
