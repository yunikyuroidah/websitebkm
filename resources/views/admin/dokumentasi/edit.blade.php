@extends('layouts.admin')
@section('page-title', 'Edit Riwayat Perkerjaan')

@section('content')
<div class="max-w-3xl">
    <button type="button" onclick="window.location.href='{{ route('admin.dokumentasi.index') }}'" class="text-primary-600 hover:text-primary-700 text-sm font-medium mb-6 inline-block">← Kembali</button>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('admin.dokumentasi.update', $dokumentasi) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul *</label>
                <input type="text" name="judul" value="{{ old('judul', $dokumentasi->judul) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                <textarea name="deskripsi" rows="4" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm resize-none">{{ old('deskripsi', $dokumentasi->deskripsi) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi *</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $dokumentasi->lokasi) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Proyek *</label>
                    <input type="date" name="tanggal_proyek" value="{{ old('tanggal_proyek', $dokumentasi->tanggal_proyek->format('Y-m-d')) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                <select name="status" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                    <option value="perencanaan" {{ old('status', $dokumentasi->status) === 'perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                    <option value="dalam_pengerjaan" {{ old('status', $dokumentasi->status) === 'dalam_pengerjaan' ? 'selected' : '' }}>Dalam Pengerjaan</option>
                    <option value="selesai" {{ old('status', $dokumentasi->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div>
                @include('admin.partials.image-upload', ['id' => 'gambar_dokumentasi', 'name' => 'gambar', 'label' => 'Gambar', 'current' => $dokumentasi->gambar ?? null, 'required' => false])
            </div>
            <button type="submit" class="px-6 py-3 admin-gradient-btn font-semibold rounded-xl transition shadow text-sm">Perbarui</button>
        </form>
    </div>
</div>
@endsection