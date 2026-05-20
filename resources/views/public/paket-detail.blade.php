@extends('layouts.public')

@section('title', $paket->nama . ' - PT Berkah Karya Mansyur')

@section('content')

    @php
        $fallbackBackUrl = route('paket');
        $backUrl = request()->string('back')->toString();

        if (! str_starts_with($backUrl, url('/'))) {
            $backUrl = $fallbackBackUrl;
        }
    @endphp

    <section class="py-16 bg-gray-50/75">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <button type="button" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='{{ $backUrl }}'; }" class="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium mb-8">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Layanan
            </button>

            <div class="bg-white rounded-2xl shadow-xl border border-white overflow-hidden">
                <div class="h-72 bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center">
                    @if($paket->gambar)
                        <img src="{{ $paket->gambar }}" alt="{{ $paket->nama }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-24 h-24 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @endif
                </div>

                @php
                    $kategoriBadgeClass = [
                        'kontraktor_cut_fill' => 'text-primary-600 bg-primary-50',
                        'bangunan' => 'text-blue-700 bg-blue-50',
                        'rental_alat' => 'text-amber-700 bg-amber-50',
                    ][$paket->kategori] ?? 'text-gray-600 bg-gray-100';
                @endphp
                <div class="p-8 lg:p-12">
                    <span class="text-xs font-semibold uppercase tracking-wider {{ $kategoriBadgeClass }} px-3 py-1 rounded-full">
                        {{ $paket->kategori_label }}
                    </span>

                    <h1 class="text-3xl font-extrabold text-gray-900 mt-4 mb-4">{{ $paket->nama }}</h1>

                    <div class="bg-primary-50 rounded-xl p-6 mb-8">
                        <p class="text-sm text-primary-600 font-medium">Perkiraan Harga</p>
                        <p class="text-3xl font-extrabold text-primary-800">{{ $paket->formatted_harga }}</p>
                    </div>

                    <div class="prose max-w-none text-gray-600 leading-relaxed mb-8">
                        <h3 class="text-lg font-bold text-gray-900">Deskripsi</h3>
                        <p>{{ $paket->deskripsi }}</p>

                        @if($paket->kategori === 'rental_alat')
                            <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-700 not-prose">
                                Deposit awal minimal 100 jam.
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-4">
                                  <a href="{{ $dataCompany?->whatsappBookingLink(sprintf('Halo PT Berkah Karya Mansyur, saya tertarik dengan paket %s (%s)', $paket->nama, $paket->formatted_harga)) ?? '#' }}" target="_blank"
                           class="inline-flex items-center px-8 py-3.5 bg-green-600 text-white font-bold rounded-xl hover:bg-green-700 transition shadow-lg text-lg">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Booking Sekarang
                        </a>
                        <button type="button" onclick="window.location.href='{{ route('kontak') }}'" class="inline-flex items-center px-8 py-3.5 border-2 border-primary-600 text-primary-600 font-bold rounded-xl hover:bg-primary-600 hover:text-white transition">
                            Hubungi Kami
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
