@extends('layouts.admin')
@section('page-title', 'Edit Testimoni')

@section('content')
<div class="max-w-3xl">
    <button type="button" onclick="window.location.href='{{ route('admin.testimoni.index') }}'" class="text-primary-600 hover:text-primary-700 text-sm font-medium mb-6 inline-block">← Kembali</button>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('admin.testimoni.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="space-y-6" novalidate>
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Client *</label>
                    <input type="text" name="nama_client" value="{{ old('nama_client', $testimonial->nama_client) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $testimonial->jabatan) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Perusahaan</label>
                <input type="text" name="perusahaan" value="{{ old('perusahaan', $testimonial->perusahaan) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pesan / Testimoni *</label>
                <textarea name="pesan" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm resize-none">{{ old('pesan', $testimonial->pesan) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Rating *</label>
                <select name="rating" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                    @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}>{{ $i }} ★</option>
                    @endfor
                </select>
            </div>
            <div>
                @include('admin.partials.image-upload', ['id' => 'gambar_testimoni', 'name' => 'gambar', 'label' => 'Foto Client', 'current' => $testimonial->gambar ?? null, 'required' => false, 'shape' => 'circle'])
            </div>
            <button type="submit" class="px-6 py-3 admin-gradient-btn font-semibold rounded-xl transition shadow text-sm">Perbarui</button>
        </form>
    </div>
</div>
@endsection