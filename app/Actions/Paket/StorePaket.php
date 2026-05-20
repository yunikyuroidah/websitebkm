<?php

namespace App\Actions\Paket;

use App\Models\Paket;
use App\Services\ImageService;
use Illuminate\Http\Request;

class StorePaket
{
    public function handle(Request $request): Paket
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|in:kontraktor_cut_fill,bangunan,rental_alat',
            'gambar' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = ImageService::toDataUri($request->file('gambar'));
        }

        $validated['is_active'] = 1;
        $validated['user_id'] = session('admin_user')->id;

        return Paket::create($validated);
    }
}
