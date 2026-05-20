@extends('layouts.public')

@section('title', 'FAQ - PT Berkah Karya Mansyur')

@section('content')

    {{-- HERO --}}
    <section class="hero-shell text-white py-20 overflow-hidden" style="background-image: linear-gradient(120deg, rgba(8, 35, 63, 0.4), rgba(13, 52, 95, 0.4)), url('{{ asset('img/faq.png') }}'); background-size: cover; background-position: center;">
        <div class="particles-container"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="inline-block px-4 py-1.5 bg-accent-yellow/20 text-accent-yellow rounded-full text-sm font-medium mb-4 animate-fade-in">FAQ</span>
            <h1 class="text-4xl lg:text-5xl font-extrabold mt-2 mb-4 animate-fade-in-up">Pertanyaan yang Sering Diajukan</h1>
            <p class="text-primary-200 max-w-2xl mx-auto text-lg animate-fade-in-up animation-delay-200">Temukan jawaban atas pertanyaan umum tentang layanan kami</p>
        </div>
    </section>

    {{-- FAQ LIST --}}
    <section class="py-16 bg-gray-50/75">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($faqs->count() > 0)
                <div class="space-y-4">
                    @foreach($faqs as $faq)
                    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden scroll-animate">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-gray-50 transition">
                            <h3 class="text-lg font-semibold text-gray-900 pr-4">{{ $faq->pertanyaan }}</h3>
                            <svg class="faq-icon w-5 h-5 text-primary-600 shrink-0 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="overflow-hidden transition-all duration-300" style="max-height: 0px;">
                            <div class="px-8 pb-6">
                                <p class="text-gray-600 leading-relaxed">{{ $faq->jawaban }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20">
                    <h3 class="text-xl font-bold text-gray-500">Belum ada FAQ</h3>
                </div>
            @endif

            {{-- CTA --}}
            <div class="mt-16 text-center bg-white rounded-2xl p-10 shadow-lg border border-white scroll-animate">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Masih Punya Pertanyaan?</h3>
                <p class="text-gray-500 mb-6">Jangan ragu untuk menghubungi kami, tim kami siap membantu Anda</p>
                <div class="flex flex-wrap justify-center gap-4">
                                  <a href="{{ $dataCompany?->whatsappLink('Halo PT Berkah Karya Mansyur, saya ingin bertanya') ?? '#' }}" target="_blank"
                       class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp
                    </a>
                    <button type="button" onclick="window.location.href='{{ route('kontak') }}'" class="inline-flex items-center px-6 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition shadow-lg btn-ripple">
                        Hubungi Kami
                    </button>
                </div>
            </div>
        </div>
    </section>

@endsection
