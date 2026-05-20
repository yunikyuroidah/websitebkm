@extends('layouts.public')

@section('title', 'Testimoni - PT Berkah Karya Mansyur')

@section('content')

    {{-- HERO --}}
    <section class="hero-shell text-white py-20 overflow-hidden" style="background-image: linear-gradient(120deg, rgba(8, 35, 63, 0.4), rgba(13, 52, 95, 0.4)), url('{{ asset('img/testimoni.png') }}'); background-size: cover; background-position: center;">
        <div class="particles-container"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="inline-block px-4 py-1.5 bg-accent-yellow/20 text-accent-yellow rounded-full text-sm font-medium mb-4 animate-fade-in">Testimoni</span>
            <h1 class="text-4xl lg:text-5xl font-extrabold mt-2 mb-4 animate-fade-in-up">Apa Kata Klien Kami</h1>
            <p class="text-primary-200 max-w-2xl mx-auto text-lg animate-fade-in-up animation-delay-200">Kepercayaan klien adalah aset terbesar kami</p>
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    <section class="py-16 bg-gray-50/75">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($testimonials->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($testimonials as $testi)
                    <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100 hover-lift scroll-animate">
                        <div class="flex items-center mb-4">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= $testi->rating ? 'text-accent-yellow' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>

                        <p class="text-gray-600 italic leading-relaxed mb-6">"{{ $testi->pesan }}"</p>

                        <div class="flex items-center border-t border-gray-100 pt-4">
                            <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center text-primary-600 font-bold text-lg mr-4 shrink-0">
                                @if($testi->gambar)
                                    <img src="{{ $testi->gambar }}" alt="{{ $testi->nama_client }}" class="w-12 h-12 rounded-full object-cover">
                                @else
                                    {{ strtoupper(substr($testi->nama_client, 0, 1)) }}
                                @endif
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">{{ $testi->nama_client }}</h4>
                                <p class="text-xs text-gray-500">{{ $testi->jabatan }} {{ $testi->perusahaan ? '- ' . $testi->perusahaan : '' }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $testimonials->links() }}
                </div>
            @else
                <div class="text-center py-20">
                    <h3 class="text-xl font-bold text-gray-500">Belum ada testimoni</h3>
                </div>
            @endif
        </div>
    </section>

@endsection
