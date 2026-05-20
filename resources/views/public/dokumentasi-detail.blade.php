@extends('layouts.public')

@section('title', $dokumentasi->judul . ' - PT Berkah Karya Mansyur')

@section('content')

    @php
        $fallbackBackUrl = route('dokumentasi');
        $backUrl = request()->string('back')->toString();

        if (! str_starts_with($backUrl, url('/'))) {
            $backUrl = $fallbackBackUrl;
        }
    @endphp

    <section class="py-16 bg-gray-50/75">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <button type="button" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='{{ $backUrl }}'; }" class="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium mb-8">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Riwayat Perkerjaan
            </button>

            <div class="bg-white rounded-2xl shadow-xl border border-white overflow-hidden">
                <div class="h-72 bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center">
                    @if($dokumentasi->gambar)
                        <img src="{{ $dokumentasi->gambar }}" alt="{{ $dokumentasi->judul }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-24 h-24 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @endif
                </div>

                <div class="p-8 lg:p-12">
                    <span class="text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full {{ $dokumentasi->status === 'selesai' ? 'text-green-700 bg-green-50' : ($dokumentasi->status === 'dalam_pengerjaan' ? 'text-yellow-700 bg-yellow-50' : 'text-gray-700 bg-gray-100') }}">
                        {{ str_replace('_', ' ', ucfirst($dokumentasi->status)) }}
                    </span>

                    <h1 class="text-3xl font-extrabold text-gray-900 mt-4 mb-6">{{ $dokumentasi->judul }}</h1>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                        <div class="bg-primary-50 rounded-xl p-5">
                            <p class="text-sm text-primary-600 font-medium">Lokasi Proyek</p>
                            <p class="text-lg font-bold text-primary-800">{{ $dokumentasi->lokasi ?: '-' }}</p>
                        </div>
                        <div class="bg-primary-50 rounded-xl p-5">
                            <p class="text-sm text-primary-600 font-medium">Tanggal Proyek</p>
                            <p class="text-lg font-bold text-primary-800">{{ $dokumentasi->tanggal_proyek ? $dokumentasi->tanggal_proyek->format('d F Y') : '-' }}</p>
                        </div>
                    </div>

                    <div class="prose max-w-none text-gray-600 leading-relaxed mb-8">
                        <h3 class="text-lg font-bold text-gray-900">Deskripsi</h3>
                        <p>{{ $dokumentasi->deskripsi ?: 'Belum ada deskripsi untuk riwayat perkerjaan ini.' }}</p>
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <button type="button" onclick="window.location.href='{{ route('kontak') }}'" class="inline-flex items-center px-8 py-3.5 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition shadow-lg">
                            Konsultasi Proyek
                        </button>
                        <button type="button" onclick="window.location.href='{{ route('dokumentasi') }}'" class="inline-flex items-center px-8 py-3.5 border-2 border-primary-600 text-primary-600 font-bold rounded-xl hover:bg-primary-600 hover:text-white transition">
                            Lihat Riwayat Perkerjaan Lain
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
