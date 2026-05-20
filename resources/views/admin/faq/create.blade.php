@extends('layouts.admin')
@section('page-title', 'Tambah FAQ')

@section('content')
    <div class="max-w-3xl">
        <button type="button" onclick="window.location.href='{{ route('admin.faq.index') }}'" class="text-primary-600 hover:text-primary-700 text-sm font-medium mb-6 inline-block">← Kembali</button>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <form action="{{ route('admin.faq.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pertanyaan *</label>
                    <input type="text" name="pertanyaan" value="{{ old('pertanyaan') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                    @error('pertanyaan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jawaban *</label>
                    <textarea name="jawaban" rows="5" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm resize-none">{{ old('jawaban') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Urutan *</label>
                    <input type="number" name="urutan" value="{{ old('urutan', 0) }}" required min="0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                    <p class="text-xs text-gray-400 mt-1">Semakin kecil angka, semakin atas posisi FAQ.</p>
                    @error('urutan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="px-6 py-3 admin-gradient-btn font-semibold rounded-xl transition shadow text-sm">Simpan</button>
            </form>
        </div>
    </div>
@endsection
