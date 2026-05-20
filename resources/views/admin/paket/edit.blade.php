@extends('layouts.admin')
@section('page-title', 'Edit Paket')

@section('content')
<div class="max-w-3xl">
    <button type="button" onclick="window.location.href='{{ route('admin.paket.index') }}'" class="text-primary-600 hover:text-primary-700 text-sm font-medium mb-6 inline-block">← Kembali</button>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('admin.paket.update', $paket) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Paket / Nama Alat *</label>
                <input type="text" name="nama" value="{{ old('nama', $paket->nama) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                <select name="kategori" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                    <option value="kontraktor_cut_fill" {{ old('kategori', $paket->kategori) === 'kontraktor_cut_fill' ? 'selected' : '' }}>Kontraktor Cut &amp; Fill</option>
                    <option value="bangunan" {{ old('kategori', $paket->kategori) === 'bangunan' ? 'selected' : '' }}>Bangunan</option>
                    <option value="rental_alat" {{ old('kategori', $paket->kategori) === 'rental_alat' ? 'selected' : '' }}>Rental Alat</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                <textarea name="deskripsi" rows="4" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm resize-none">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Perkiraan Harga (Rp) *</label>
                <input type="number" name="harga" value="{{ old('harga', $paket->harga) }}" required min="0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
            </div>
            <div>
                @include('admin.partials.image-upload', ['id' => 'gambar_paket', 'name' => 'gambar', 'label' => 'Gambar', 'current' => $paket->gambar ?? null, 'required' => false])
            </div>
            <button type="submit" class="px-6 py-3 admin-gradient-btn font-semibold rounded-xl transition shadow text-sm">Perbarui</button>
        </form>
    </div>
</div>
@endsection