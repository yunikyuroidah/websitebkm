@extends('layouts.public')

@section('title', 'Layanan & Paket - PT Berkah Karya Mansyur')

@section('content')

    {{-- HERO --}}
    <section class="hero-shell text-white py-20 overflow-hidden" style="background-image: linear-gradient(120deg, rgba(8, 35, 63, 0.4), rgba(13, 52, 95, 0.4)), url('{{ asset('img/layanan.png') }}'); background-size: cover; background-position: center;">
        <div class="particles-container"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="inline-block px-4 py-1.5 bg-accent-yellow/20 text-accent-yellow rounded-full text-sm font-medium mb-4 animate-fade-in">Layanan Kami</span>
            <h1 class="text-4xl lg:text-5xl font-extrabold mt-2 mb-4 animate-fade-in-up">Paket Layanan</h1>
            <p class="text-primary-200 max-w-2xl mx-auto text-lg animate-fade-in-up animation-delay-200">Kontraktor cut &amp; fill, bangunan, dan rental alat dengan harga kompetitif</p>
        </div>
    </section>

    {{-- FILTER --}}
    <section class="bg-white/90 border-b border-white sticky top-20 z-40 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-start lg:items-center gap-4 py-4">
                <div class="flex items-center gap-3 overflow-x-auto w-full lg:w-auto pb-2 lg:pb-0">
                    <button type="button" onclick="window.location.href='{{ route('paket', array_filter(['search' => request('search')])) }}'" class="px-6 py-2.5 rounded-full text-sm font-medium transition-all whitespace-nowrap {{ $kategori === 'semua' ? 'bg-primary-600 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Semua Layanan
                    </button>
                    <button type="button" onclick="window.location.href='{{ route('paket', array_filter(['kategori' => 'kontraktor_cut_fill', 'search' => request('search')])) }}'" class="px-6 py-2.5 rounded-full text-sm font-medium transition-all whitespace-nowrap {{ $kategori === 'kontraktor_cut_fill' ? 'bg-primary-600 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        ⛏️ Kontraktor Cut &amp; Fill
                    </button>
                    <button type="button" onclick="window.location.href='{{ route('paket', array_filter(['kategori' => 'bangunan', 'search' => request('search')])) }}'" class="px-6 py-2.5 rounded-full text-sm font-medium transition-all whitespace-nowrap {{ $kategori === 'bangunan' ? 'bg-primary-600 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        🏗️ Bangunan
                    </button>
                    <button type="button" onclick="window.location.href='{{ route('paket', array_filter(['kategori' => 'rental_alat', 'search' => request('search')])) }}'" class="px-6 py-2.5 rounded-full text-sm font-medium transition-all whitespace-nowrap {{ $kategori === 'rental_alat' ? 'bg-primary-600 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        🚜 Rental Alat
                    </button>
                </div>
                <form action="{{ route('paket') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto lg:ml-auto">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama paket..." class="w-full sm:w-64 px-4 py-2 text-sm border border-gray-300 rounded-full focus:ring-primary-500 focus:border-primary-500">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2 bg-primary-600 text-white text-sm font-medium rounded-full hover:bg-primary-700 transition">Cari</button>
                    @if(request('search'))
                        <button type="button" onclick="window.location.href='{{ route('paket', array_filter(['kategori' => request('kategori')])) }}'" class="w-full sm:w-auto px-5 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-full hover:bg-gray-300 transition">Reset</button>
                    @endif
                </form>
            </div>
        </div>
    </section>

    {{-- PACKAGES --}}
    <section class="py-16 bg-gray-50/75">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($kategori === 'rental_alat')
                <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-amber-700 text-sm font-semibold">
                    Deposit awal minimal 100 jam untuk kategori rental alat.
                </div>
            @endif
            @if($pakets->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($pakets as $paket)
                    @php
                        $kategoriBadgeClass = [
                            'kontraktor_cut_fill' => 'bg-primary-600 text-white',
                            'bangunan' => 'bg-blue-600 text-white',
                            'rental_alat' => 'bg-accent-yellow text-primary-900',
                        ][$paket->kategori] ?? 'bg-gray-200 text-gray-700';
                    @endphp
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden interactive-card scroll-animate group tilt-card">
                        <div class="h-52 bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center overflow-hidden relative">
                            @if(filled($paket->gambar))
                                <img src="{{ $paket->gambar }}" alt="{{ $paket->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.style.display='none'; var fallback = this.nextElementSibling; if (fallback) { fallback.classList.remove('hidden'); }">
                                <div class="hidden w-full h-full flex items-center justify-center">
                                    <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @else
                                <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            @endif
                            <span class="absolute top-4 left-4 text-xs font-semibold uppercase tracking-wider {{ $kategoriBadgeClass }} px-3 py-1 rounded-full shadow">
                                {{ $paket->kategori_label }}
                            </span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $paket->nama }}</h3>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-3">{{ $paket->deskripsi }}</p>
                            <div class="border-t border-gray-100 pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs text-gray-400">Mulai dari</p>
                                    <p class="text-xl font-bold text-primary-700">{{ $paket->formatted_harga }}</p>
                                </div>
                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                                    <button type="button" onclick="window.location.href='{{ route('paket.detail', ['paket' => $paket, 'back' => url()->full()]) }}'"
                                            class="w-full sm:w-auto px-4 py-2.5 bg-primary-600 text-white text-sm rounded-xl hover:bg-primary-700 transition font-semibold shadow-md hover:shadow-lg">
                                        Detail
                                    </button>
                                    <a href="{{ $dataCompany?->whatsappBookingLink(sprintf('Halo PT Berkah Karya Mansyur, saya tertarik dengan paket %s (%s)', $paket->nama, $paket->formatted_harga)) ?? '#' }}" target="_blank"
                                       class="w-full sm:w-auto px-5 py-2.5 bg-green-600 text-white text-sm rounded-xl hover:bg-green-700 transition font-semibold shadow-md hover:shadow-lg text-center">
                                        Booking
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $pakets->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-20">
                    @if(request('search'))
                        <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <h3 class="text-xl font-bold text-gray-500">Data tidak ditemukan</h3>
                        <p class="text-gray-400 mt-2">Coba gunakan kata kunci lain</p>
                    @else
                        <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <h3 class="text-xl font-bold text-gray-500">Belum ada paket tersedia</h3>
                        <p class="text-gray-400 mt-2">Silakan hubungi kami untuk informasi lebih lanjut</p>
                    @endif
                </div>
            @endif
        </div>
    </section>

@endsection
