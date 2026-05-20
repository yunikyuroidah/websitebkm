@extends('layouts.public')

@section('title', 'Riwayat Perkerjaan - PT Berkah Karya Mansyur')

@section('content')

    {{-- HERO --}}
    <section class="hero-shell text-white py-20 overflow-hidden" style="background-image: linear-gradient(120deg, rgba(8, 35, 63, 0.4), rgba(13, 52, 95, 0.4)), url('{{ asset('img/dokumentasi.png') }}'); background-size: cover; background-position: center;">
        <div class="particles-container"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="inline-block px-4 py-1.5 bg-accent-yellow/20 text-accent-yellow rounded-full text-sm font-medium mb-4 animate-fade-in">Portofolio</span>
            <h1 class="text-4xl lg:text-5xl font-extrabold mt-2 mb-4 animate-fade-in-up">Riwayat Perkerjaan</h1>
            <p class="text-primary-200 max-w-2xl mx-auto text-lg animate-fade-in-up animation-delay-200">Galeri proyek infrastruktur yang telah kami kerjakan dengan standar kualitas tinggi</p>
        </div>
    </section>

    {{-- FILTER --}}
    <section class="bg-white/90 border-b border-white sticky top-20 z-40 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-start lg:items-center gap-4 py-4">
                <div class="flex items-center gap-3 overflow-x-auto w-full lg:w-auto pb-2 lg:pb-0">
                          <button type="button" onclick="window.location.href='{{ route('dokumentasi', array_filter(['search' => request('search')])) }}'"
                              class="px-6 py-2.5 rounded-full text-sm font-medium transition-all whitespace-nowrap {{ !$status ? 'bg-primary-600 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Semua
                          </button>
                          <button type="button" onclick="window.location.href='{{ route('dokumentasi', array_filter(['status' => 'selesai', 'search' => request('search')])) }}'"
                              class="px-6 py-2.5 rounded-full text-sm font-medium transition-all whitespace-nowrap {{ $status === 'selesai' ? 'bg-green-600 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Selesai
                          </button>
                          <button type="button" onclick="window.location.href='{{ route('dokumentasi', array_filter(['status' => 'dalam_pengerjaan', 'search' => request('search')])) }}'"
                              class="px-6 py-2.5 rounded-full text-sm font-medium transition-all whitespace-nowrap {{ $status === 'dalam_pengerjaan' ? 'bg-yellow-500 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Dalam Pengerjaan
                          </button>
                          <button type="button" onclick="window.location.href='{{ route('dokumentasi', array_filter(['status' => 'perencanaan', 'search' => request('search')])) }}'"
                              class="px-6 py-2.5 rounded-full text-sm font-medium transition-all whitespace-nowrap {{ $status === 'perencanaan' ? 'bg-gray-500 text-white shadow-lg' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Perencanaan
                          </button>
                </div>

                <form action="{{ route('dokumentasi') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto lg:ml-auto">
                    @if($status)
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari riwayat perkerjaan..." class="w-full sm:w-64 px-4 py-2 text-sm border border-gray-300 rounded-full focus:ring-primary-500 focus:border-primary-500">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2 bg-primary-600 text-white text-sm font-medium rounded-full hover:bg-primary-700 transition">Cari</button>
                    @if(request('search'))
                        <button type="button" onclick="window.location.href='{{ route('dokumentasi', array_filter(['status' => $status])) }}'" class="w-full sm:w-auto px-5 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-full hover:bg-gray-300 transition">Reset</button>
                    @endif
                </form>
            </div>
        </div>
    </section>

    {{-- GALLERY --}}
    <section class="py-16 bg-gray-50/75">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($dokumentasis->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                    @foreach($dokumentasis as $doc)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden interactive-card scroll-animate group">
                        <div class="h-56 bg-gradient-to-br from-primary-100 to-primary-200 overflow-hidden relative">
                            @if($doc->gambar)
                                <img src="{{ $doc->gambar }}" alt="{{ $doc->judul }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                            <span class="absolute top-4 left-4 text-xs font-semibold uppercase px-3 py-1 rounded-full shadow
                                {{ $doc->status === 'selesai' ? 'bg-green-500 text-white' : ($doc->status === 'dalam_pengerjaan' ? 'bg-yellow-500 text-white' : 'bg-gray-500 text-white') }}">
                                {{ str_replace('_', ' ', ucfirst($doc->status)) }}
                            </span>
                        </div>
                        <div class="p-5 sm:p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $doc->judul }}</h3>
                            @if($doc->lokasi)
                                <p class="text-sm text-primary-600 mb-2">📍 {{ $doc->lokasi }}</p>
                            @endif
                            @if($doc->tanggal_proyek)
                                <p class="text-xs text-gray-400 mb-3">{{ $doc->tanggal_proyek->format('d F Y') }}</p>
                            @endif
                            @if($doc->deskripsi)
                                <p class="text-gray-500 text-sm line-clamp-3">{{ $doc->deskripsi }}</p>
                            @endif

                            <div class="border-t border-gray-100 pt-4 mt-4 flex items-center justify-end">
                                <button type="button" onclick="window.location.href='{{ route('dokumentasi.detail', ['dokumentasi' => $doc, 'back' => url()->full()]) }}'"
                                   class="w-full sm:w-auto px-4 py-2.5 bg-primary-600 text-white text-sm rounded-xl hover:bg-primary-700 transition font-semibold shadow-md hover:shadow-lg">
                                    Detail
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $dokumentasis->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-20">
                    @if(request('search'))
                        <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <h3 class="text-xl font-bold text-gray-500">Data tidak ditemukan</h3>
                        <p class="text-gray-400 mt-2">Coba gunakan kata kunci lain</p>
                    @else
                        <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <h3 class="text-xl font-bold text-gray-500">Belum ada riwayat perkerjaan</h3>
                    @endif
                </div>
            @endif
        </div>
    </section>

@endsection
