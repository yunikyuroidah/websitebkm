@extends('layouts.public')

@section('title', 'Hubungi Kami - PT Berkah Karya Mansyur')

@section('content')

    {{-- HERO --}}
    <section class="hero-shell text-white py-20 overflow-hidden" style="background-image: linear-gradient(120deg, rgba(8, 35, 63, 0.4), rgba(13, 52, 95, 0.4)), url('{{ asset('img/kontak.png') }}'); background-size: cover; background-position: center;">
        <div class="particles-container"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="inline-block px-4 py-1.5 bg-accent-yellow/20 text-accent-yellow rounded-full text-sm font-medium mb-4 animate-fade-in">Kontak</span>
            <h1 class="text-4xl lg:text-5xl font-extrabold mt-2 mb-4 animate-fade-in-up">Hubungi Kami</h1>
            <p class="text-primary-200 max-w-2xl mx-auto text-lg animate-fade-in-up animation-delay-200">Kami siap membantu Anda. Hubungi kami langsung melalui WhatsApp untuk respons tercepat</p>
        </div>
    </section>

    <section class="py-16 bg-gray-50/75">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Contact Cards --}}
            <div class="flex justify-center mb-16">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-start">
                    <div class="bg-white rounded-2xl p-5 shadow-lg border border-gray-100 hover-lift scroll-animate">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900">Alamat</h3>
                                <div class="mt-2 grid gap-2 text-xs text-gray-500 leading-snug">
                                    <div>
                                        <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">Head Office</span>
                                        <span class="block">Jl. Raya Darmo Permai III No.38, Tanjungsari, Kec. Sukomanunggal, Surabaya, Jawa Timur 60187</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">Workshop</span>
                                        <span class="block">Jl. Raya Panglima Sudirman, Karang Anyar, Curahsawo, Kec. Gending, Kabupaten Probolinggo, Jawa Timur 67272</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <div class="bg-white rounded-2xl p-5 shadow-lg border border-gray-100 hover-lift scroll-animate">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Telepon / WhatsApp</h3>
                                    <div class="mt-1 text-sm text-gray-500 space-y-1">
                                        @if(!empty($dataCompany?->whatsapp_utama))
                                            <span class="block">{{ $dataCompany->whatsapp_utama }}</span>
                                        @else
                                            <span class="block text-gray-400">Belum tersedia</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl p-5 shadow-lg border border-gray-100 hover-lift scroll-animate">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900">Jam Operasional</h3>
                                    <p class="mt-1 text-sm text-gray-500">Senin - Sabtu: 07:00 - 16:00 WIB</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 shadow-lg border border-gray-100 hover-lift scroll-animate">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900">Email</h3>
                                <p class="mt-1 text-sm text-gray-500 break-all">ptberkahkaryamansyur@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main CTA Section --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                {{-- Left: WhatsApp CTA --}}
                <div class="scroll-animate">
                    <h2 class="text-3xl font-extrabold text-gray-900 mb-4">Hubungi Kami Langsung via WhatsApp</h2>
                    <p class="text-gray-500 leading-relaxed mb-6">Untuk konsultasi proyek, penawaran harga, atau pertanyaan lainnya, silakan hubungi kami langsung melalui WhatsApp. Tim kami akan merespons dengan cepat di jam operasional.</p>

                    <div class="space-y-4 mb-8">
                        <div class="flex items-center space-x-3 text-gray-600">
                            <svg class="w-5 h-5 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Respons cepat dalam hitungan menit</span>
                        </div>
                        <div class="flex items-center space-x-3 text-gray-600">
                            <svg class="w-5 h-5 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Konsultasi gratis untuk proyek Anda</span>
                        </div>
                        <div class="flex items-center space-x-3 text-gray-600">
                            <svg class="w-5 h-5 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Penawaran harga langsung dari tim sales</span>
                        </div>
                    </div>

                </div>

                {{-- Right: Empty Navy Google Maps Panel --}}
                <div class="scroll-animate space-y-6">
                    <div class="space-y-2">
                        <p class="text-sm font-semibold text-primary-700">Google Maps Head Office</p>
                        <div class="relative rounded-2xl shadow-xl overflow-hidden border border-primary-800/30">
                            <iframe
                                src="https://www.google.com/maps?q=Jl.%20Raya%20Darmo%20Permai%20III%20No.38%2C%20Tanjungsari%2C%20Kec.%20Sukomanunggal%2C%20Surabaya%2C%20Jawa%20Timur%2060187&z=17&output=embed"
                                title="Lokasi Head Office di Google Maps"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                class="w-full h-[320px] border-0 pointer-events-none"></iframe>

                            <a href="https://www.google.com/maps/place/PT.+Berkah+Karya+Mansyur/@-7.2768207,112.686882,17z/data=!3m1!4b1!4m6!3m5!1s0x2dd7fb293b409de1:0xcf0cee3ca472ca47!8m2!3d-7.276826!4d112.6894569!16s%2Fg%2F11s3y2csgs?entry=ttu&g_ep=EgoyMDI2MDUwNi4wIKXMDSoASAFQAw%3D%3D"
                               target="_blank"
                               rel="noopener noreferrer"
                               title="Buka lokasi Head Office di Google Maps"
                               aria-label="Buka lokasi Head Office di Google Maps"
                               class="absolute inset-0 z-10">
                                <span class="sr-only">Buka lokasi Head Office di Google Maps</span>
                            </a>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <p class="text-sm font-semibold text-primary-700">Google Maps Workshop</p>
                        <div class="relative rounded-2xl shadow-xl overflow-hidden border border-primary-800/30">
                            <iframe
                                src="https://www.google.com/maps?q=Jl.%20Raya%20Panglima%20Sudirman%2C%20Karang%20Anyar%2C%20Curahsawo%2C%20Kec.%20Gending%2C%20Kabupaten%20Probolinggo%2C%20Jawa%20Timur%2067272&z=16&output=embed"
                                title="Lokasi Workshop di Google Maps"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                class="w-full h-[320px] border-0 pointer-events-none"></iframe>

                            <a href="https://maps.app.goo.gl/oHvHDQwMnHdtEEUE8"
                               target="_blank"
                               rel="noopener noreferrer"
                               title="Buka lokasi Workshop di Google Maps"
                               aria-label="Buka lokasi Workshop di Google Maps"
                               class="absolute inset-0 z-10">
                                <span class="sr-only">Buka lokasi Workshop di Google Maps</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
