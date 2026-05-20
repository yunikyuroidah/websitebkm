@extends('layouts.public')

@section('title', 'PT Berkah Karya Mansyur - Kontraktor, Bangunan, & Rental Alat')

@section('content')

{{-- HERO SECTION --}}
<section class="hero-shell text-white" style="background-image: linear-gradient(120deg, rgba(8, 35, 63, 0.84), rgba(13, 52, 95, 0.72)), url('{{ asset('img/hero.png') }}'); background-size: cover; background-position: center;">
    <div class="floating-ring w-40 h-40 -top-8 left-[7%]"></div>
    <div class="floating-ring w-72 h-72 -bottom-20 right-[12%]" style="animation-delay: 1.2s"></div>
    <div class="particles-container"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-36 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="animate-fade-in">
                <span class="inline-block px-4 py-1.5 bg-accent-yellow/20 text-accent-yellow rounded-full text-sm font-medium mb-6 animate-shimmer">Solusi Konstruksi Terintegrasi</span>
                <h1 class="text-4xl lg:text-6xl font-extrabold leading-tight mb-6">
                    Membangun <span class="gradient-text">Infrastruktur</span> Berkualitas Tinggi
                </h1>
                <p class="text-primary-100 text-lg leading-relaxed mb-8 max-w-lg">
                    PT Berkah Karya Mansyur adalah mitra terpercaya untuk kontraktor cut &amp; fill, bangunan, dan rental alat. Kami mengutamakan kualitas, ketepatan waktu, dan keamanan dalam setiap proyek.
                </p>
                <div class="flex flex-wrap gap-4">
                    <button type="button" onclick="window.location.href='{{ route('paket') }}'" class="px-8 py-3.5 bg-accent-yellow text-primary-900 font-bold rounded-xl hover:bg-yellow-300 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5 btn-ripple">
                        Lihat Layanan
                    </button>
                    <a href="{{ $dataCompany?->whatsappLink('Halo PT Berkah Karya Mansyur, saya ingin konsultasi tentang proyek') ?? '#' }}" target="_blank"
                        class="px-8 py-3.5 border-2 border-white text-white font-bold rounded-xl hover:bg-white hover:text-primary-800 transition-all duration-300 btn-ripple">
                        Booking Sekarang
                    </a>
                </div>
            </div>
            <div class="hidden lg:flex justify-center animate-slide-right">
                <div class="relative">
                    <div class="relative rounded-3xl w-[320px] h-[320px] bg-white/20 backdrop-blur-md border border-white/30 animate-float-slow overflow-hidden">
                        <img src="{{ asset('img/gambar.png') }}" alt="PT Berkah Karya Mansyur Hero" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-white/40"></div>
                    </div>
                    <div class="absolute -bottom-4 -right-4 bg-accent-yellow text-primary-900 px-6 py-3 rounded-xl font-bold shadow-lg animate-bounce-in">
                        100+ Proyek Selesai
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS SECTION --}}
<section class="py-12 -mt-8 relative z-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white/95 rounded-3xl shadow-xl border border-white grid grid-cols-2 lg:grid-cols-4 gap-0 divide-x divide-gray-100 backdrop-blur-sm">
            <div class="p-8 text-center scroll-animate">
                <div class="text-3xl lg:text-4xl font-extrabold text-primary-600 mb-1 count-up" data-count="100">100+</div>
                <div class="text-sm text-gray-500">Proyek Selesai</div>
            </div>
            <div class="p-8 text-center scroll-animate">
                <div class="text-3xl lg:text-4xl font-extrabold text-primary-600 mb-1 count-up" data-count="50">50+</div>
                <div class="text-sm text-gray-500">Rental Alat</div>
            </div>
            <div class="p-8 text-center scroll-animate">
                <div class="text-3xl lg:text-4xl font-extrabold text-primary-600 mb-1 count-up" data-count="15">15+</div>
                <div class="text-sm text-gray-500">Tahun Pengalaman</div>
            </div>
            <div class="p-8 text-center scroll-animate">
                <div class="text-3xl lg:text-4xl font-extrabold text-primary-600 mb-1 count-up" data-count="200">200+</div>
                <div class="text-sm text-gray-500">Klien Puas</div>
            </div>
        </div>
    </div>
</section>

{{-- SERVICES OVERVIEW --}}
<section class="py-20 bg-gray-50/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Layanan Kami</span>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 mt-2 mb-4">Solusi Konstruksi Terpadu</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Kami menyediakan layanan kontraktor cut &amp; fill, bangunan, dan rental alat untuk mendukung proyek Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {{-- Kontraktor Cut & Fill --}}
            <div class="bg-white rounded-2xl p-8 shadow-lg border border-white interactive-card scroll-animate">
                <div class="w-16 h-16 bg-primary-100 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13h18M5 13l2 8h10l2-8M8 13V7a4 4 0 118 0v6" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Kontraktor Cut &amp; Fill</h3>
                <p class="text-gray-500 mb-6 leading-relaxed">Pekerjaan galian, timbunan, land clearing, dan perataan lahan dengan alat berat dan tim berpengalaman.</p>
                <button type="button" onclick="window.location.href='{{ route('paket') }}?kategori=kontraktor_cut_fill'" class="inline-flex items-center text-primary-600 font-semibold hover:text-primary-700 transition">
                    Lihat Paket <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            {{-- Bangunan --}}
            <div class="bg-white rounded-2xl p-8 shadow-lg border border-white interactive-card scroll-animate">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Bangunan</h3>
                <p class="text-gray-500 mb-6 leading-relaxed">Pembangunan jembatan, jalan, gedung, dan infrastruktur lainnya dengan standar kualitas tinggi.</p>
                <button type="button" onclick="window.location.href='{{ route('paket') }}?kategori=bangunan'" class="inline-flex items-center text-primary-600 font-semibold hover:text-primary-700 transition">
                    Lihat Paket <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            {{-- Rental Alat --}}
            <div class="bg-white rounded-2xl p-8 shadow-lg border border-white interactive-card scroll-animate">
                <div class="w-16 h-16 bg-accent-yellow/20 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-accent-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Rental Alat</h3>
                <p class="text-gray-500 mb-6 leading-relaxed">Sewa eskavator, bulldozer, crane, dan berbagai alat lainnya dengan kondisi prima dan operator berpengalaman.</p>
                <button type="button" onclick="window.location.href='{{ route('paket') }}?kategori=rental_alat'" class="inline-flex items-center text-primary-600 font-semibold hover:text-primary-700 transition">
                    Lihat Paket <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- FEATURED PACKAGES --}}
@if($pakets->count() > 0)
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Paket Unggulan</span>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 mt-2 mb-4">Layanan Terbaik Kami</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($pakets as $paket)
            @php
                $kategoriBadgeClass = [
                    'kontraktor_cut_fill' => 'text-primary-600 bg-primary-50',
                    'bangunan' => 'text-blue-700 bg-blue-50',
                    'rental_alat' => 'text-amber-700 bg-amber-50',
                ][$paket->kategori] ?? 'text-gray-600 bg-gray-100';
            @endphp
            <div class="bg-white rounded-2xl shadow-lg border border-white overflow-hidden interactive-card scroll-animate group tilt-card">
                <div class="h-48 bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center overflow-hidden">
                    @if($paket->gambar)
                    <img src="{{ $paket->gambar }}" alt="{{ $paket->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                    <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    @endif
                </div>
                <div class="p-6">
                    <span class="text-xs font-semibold uppercase tracking-wider {{ $kategoriBadgeClass }} px-3 py-1 rounded-full">
                        {{ $paket->kategori_label }}
                    </span>
                    <h3 class="text-lg font-bold text-gray-900 mt-3 mb-2">{{ $paket->nama }}</h3>
                    <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ $paket->deskripsi }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-primary-700 font-bold text-lg">{{ $paket->formatted_harga }}</span>
                        <a href="{{ $dataCompany?->whatsappLink(sprintf('Halo, saya tertarik dengan paket %s', $paket->nama)) ?? '#' }}" target="_blank"
                            class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition font-medium">
                            Booking
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <button type="button" onclick="window.location.href='{{ route('paket') }}'" class="inline-flex items-center px-8 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition-all duration-300 shadow-lg">
                Lihat Semua Layanan <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </div>
</section>
@endif

{{-- WHY CHOOSE US --}}
<section class="py-20 bg-primary-800 text-white animate-mesh">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate">
            <span class="text-accent-yellow font-semibold text-sm uppercase tracking-wider animate-shimmer">Mengapa Kami?</span>
            <h2 class="text-3xl lg:text-4xl font-extrabold mt-2">Keunggulan PT Berkah Karya Mansyur</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center scroll-animate">
                <div class="w-16 h-16 bg-accent-yellow/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-accent-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2">Jaminan Kualitas</h3>
                <p class="text-primary-200 text-sm">Standar konstruksi tinggi dengan material berkualitas premium</p>
            </div>
            <div class="text-center scroll-animate">
                <div class="w-16 h-16 bg-accent-yellow/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-accent-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2">Tepat Waktu</h3>
                <p class="text-primary-200 text-sm">Komitmen penyelesaian proyek sesuai timeline yang disepakati</p>
            </div>
            <div class="text-center scroll-animate">
                <div class="w-16 h-16 bg-accent-yellow/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-accent-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2">Tim Profesional</h3>
                <p class="text-primary-200 text-sm">Tenaga ahli berpengalaman dan tersertifikasi</p>
            </div>
            <div class="text-center scroll-animate">
                <div class="w-16 h-16 bg-accent-yellow/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-accent-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2">Harga Kompetitif</h3>
                <p class="text-primary-200 text-sm">Penawaran terbaik dengan kualitas yang tidak diragukan</p>
            </div>
        </div>
    </div>
</section>

{{-- DOCUMENTATION GALLERY --}}
@if($dokumentasis->count() > 0)
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Portofolio</span>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 mt-2 mb-4">Riwayat Perkerjaan</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Galeri proyek infrastruktur yang telah kami kerjakan dengan standar tinggi</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($dokumentasis as $doc)
            <div class="group relative rounded-2xl overflow-hidden shadow-lg scroll-animate">
                <div class="h-64 bg-gradient-to-br from-primary-100 to-primary-200">
                    @if($doc->gambar)
                    <img src="{{ $doc->gambar }}" alt="{{ $doc->judul }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    @endif
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex items-end">
                    <div class="p-6 text-white">
                        <h3 class="font-bold text-lg">{{ $doc->judul }}</h3>
                        @if($doc->lokasi)<p class="text-gray-300 text-sm mt-1">📍 {{ $doc->lokasi }}</p>@endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <button type="button" onclick="window.location.href='{{ route('dokumentasi') }}'" class="inline-flex items-center px-8 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition shadow-lg">
                Lihat Semua Riwayat Perkerjaan <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </div>
</section>
@endif

{{-- TESTIMONIALS --}}
@if($testimonials->count() > 0)
<section class="py-20 bg-gray-50/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Testimoni</span>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 mt-2">Apa Kata Mereka?</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($testimonials as $testi)
            <div class="bg-white rounded-2xl p-8 shadow-lg border border-white hover-lift scroll-animate">
                <div class="flex items-center mb-4">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= $testi->rating ? 'text-accent-yellow' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        @endfor
                </div>
                <p class="text-gray-600 italic mb-6 leading-relaxed">"{{ $testi->pesan }}"</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center text-primary-600 font-bold text-lg mr-4">
                        @if($testi->gambar)
                        <img src="{{ $testi->gambar }}" alt="{{ $testi->nama_client }}" class="w-12 h-12 rounded-full object-cover">
                        @else
                        {{ strtoupper(substr($testi->nama_client, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">{{ $testi->nama_client }}</h4>
                        <p class="text-sm text-gray-500">{{ $testi->jabatan }} {{ $testi->perusahaan ? '- ' . $testi->perusahaan : '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection