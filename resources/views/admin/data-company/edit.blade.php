@extends('layouts.admin')

@section('page-title', 'Data Company')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('admin.data-company.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Dokumen Perizinan (PDF)</label>
                <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500 mb-3">
                    @if(filled($dataCompany->perizinan))
                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-green-100 text-green-700">Dokumen tersedia</span>
                        <a href="{{ route('perizinan.file') }}" target="_blank" rel="noopener" class="text-primary-600 hover:text-primary-800 font-semibold">Lihat dokumen</a>
                    @else
                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-gray-100 text-gray-600">Belum ada dokumen</span>
                    @endif
                </div>
                <input type="file" name="perizinan" accept="application/pdf" class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm bg-white">
                <p class="mt-2 text-xs text-gray-500">Format PDF, maksimal 10 MB.</p>
                @error('perizinan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">WhatsApp Utama *</label>
                <input type="text" name="whatsapp_utama" value="{{ old('whatsapp_utama', $dataCompany->whatsapp_utama) }}" required inputmode="numeric" autocomplete="off" placeholder="08123456789" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                <p class="mt-2 text-xs text-gray-500">Gunakan angka saja (8-15 digit).</p>
                @error('whatsapp_utama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">WhatsApp Booking Paket *</label>
                <input type="text" name="whatsapp_booking_paket" value="{{ old('whatsapp_booking_paket', $dataCompany->whatsapp_booking_paket) }}" required inputmode="numeric" autocomplete="off" placeholder="08123456789" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                <p class="mt-2 text-xs text-gray-500">Gunakan angka saja (8-15 digit).</p>
                @error('whatsapp_booking_paket') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="px-6 py-3 admin-gradient-btn font-semibold rounded-xl transition shadow text-sm">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
