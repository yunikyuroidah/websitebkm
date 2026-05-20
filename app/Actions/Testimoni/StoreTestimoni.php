<?php

namespace App\Actions\Testimoni;

use App\Models\Testimonial;
use App\Services\ImageService;
use Illuminate\Http\Request;

class StoreTestimoni
{
    public function handle(Request $request): Testimonial
    {
        $rules = Testimonial::validationRules();
        unset($rules['gambar']);
        $request->validate($rules, Testimonial::validationMessages());

        $validated = $request->only([
            'nama_client',
            'jabatan',
            'perusahaan',
            'pesan',
            'rating',
        ]);

        $request->validate([
            'gambar' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ], [
            'gambar.file' => 'File gambar tidak valid.',
            'gambar.mimes' => 'Format gambar harus jpeg, png, jpg, gif, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 5MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = ImageService::toDataUri($request->file('gambar'));
        }

        $validated['user_id'] = session('admin_user')->id;

        return Testimonial::create($validated);
    }
}
