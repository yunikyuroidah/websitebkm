<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <meta name="description" content="PT. Berkah Karya Mansyur adalah perusahaan yang bergerak di bidang jasa dan kontraktor. Dengan komitmen tinggi terhadap keunggulan dan inovasi, kami telah membangun reputasi yang kuat sebagai mitra terpercaya dalam berbagai proyek konstruksi dan manajemen proyek. Fokus utama kami adalah memberikan layanan terbaik yang memenuhi standar tertinggi dalam industri ini.">
    <meta name="keywords" content="pt berkah karya mansyur, pt bkm, bkm, konstruksi, kontraktor, manajemen proyek, rental alat, alat rental, construction">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PT Berkah Karya Mansyur - Konstruksi & Rental Alat')</title>
    
    <link rel="icon" href="{{ asset('img/logo_pt_bkm.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=sora:300,400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-gray-800 font-sans min-h-screen overflow-x-hidden">

    <div class="fixed inset-0 pointer-events-none -z-10">
        <div class="absolute -top-24 -left-16 w-80 h-80 rounded-full bg-accent-yellow/20 blur-3xl"></div>
        <div class="absolute top-24 -right-20 w-[24rem] h-[24rem] rounded-full bg-primary-400/20 blur-3xl"></div>
    </div>

    {{-- NAVBAR --}}
    <nav id="public-navbar" class="bg-white/75 sticky top-0 z-50 border-b border-white/50 transition-all duration-300 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                {{-- Logo --}}
                <button type="button" onclick="window.location.href='{{ route('home') }}'" class="flex items-center space-x-3 text-left group">
                    <div class="p-2 rounded-xl bg-white shadow-md border border-primary-100 group-hover:-translate-y-0.5 transition-transform">
                        <img src="{{ asset('img/logo_pt_bkm.png') }}" alt="Logo PT Berkah Karya Mansyur" class="h-10 w-auto">
                    </div>
                    <div class="hidden sm:block">
                        <h1 class="text-lg font-bold text-primary-900 leading-tight">PT Berkah Karya Mansyur</h1>
                        <p class="text-xs text-primary-600 tracking-wide">Infrastruktur dan Rental Alat</p>
                    </div>
                </button>

                {{-- Desktop Menu --}}
                <div class="hidden lg:flex items-center space-x-1 bg-white/70 border border-primary-100 rounded-2xl p-1.5 shadow-sm">
                    <button type="button" onclick="window.location.href='{{ route('home') }}'" class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('home') ? 'bg-primary-800 text-white shadow' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' }}">Beranda</button>
                    <button type="button" onclick="window.location.href='{{ route('profil') }}'" class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('profil') ? 'bg-primary-800 text-white shadow' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' }}">Profil</button>
                    <button type="button" onclick="window.location.href='{{ route('perizinan') }}'" class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('perizinan') ? 'bg-primary-800 text-white shadow' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' }}">Perizinan</button>
                    <button type="button" onclick="window.location.href='{{ route('paket') }}'" class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('paket*') ? 'bg-primary-800 text-white shadow' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' }}">Layanan</button>
                    <button type="button" onclick="window.location.href='{{ route('dokumentasi') }}'" class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dokumentasi') ? 'bg-primary-800 text-white shadow' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' }}">Riwayat Perkerjaan</button>
                    <button type="button" onclick="window.location.href='{{ route('testimoni') }}'" class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('testimoni') ? 'bg-primary-800 text-white shadow' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' }}">Testimoni</button>
                    <button type="button" onclick="window.location.href='{{ route('faq') }}'" class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('faq') ? 'bg-primary-800 text-white shadow' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' }}">FAQ</button>
                    <button type="button" onclick="window.location.href='{{ route('kontak') }}'" class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('kontak') ? 'bg-primary-800 text-white shadow' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' }}">Kontak</button>
                </div>

                {{-- Mobile Menu Button --}}
                <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-xl text-gray-600 hover:bg-primary-50 border border-primary-100 bg-white/80">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu --}}
            <div id="mobile-menu" class="hidden lg:hidden pb-4">
                <div class="flex flex-col space-y-1 rounded-2xl border border-primary-100 bg-white p-2 shadow-lg">
                    <button type="button" onclick="window.location.href='{{ route('home') }}'" class="px-4 py-2 rounded-lg text-sm font-medium text-left {{ request()->routeIs('home') ? 'bg-primary-500 text-white' : 'text-gray-700 hover:bg-primary-50' }}">Beranda</button>
                    <button type="button" onclick="window.location.href='{{ route('profil') }}'" class="px-4 py-2 rounded-lg text-sm font-medium text-left {{ request()->routeIs('profil') ? 'bg-primary-500 text-white' : 'text-gray-700 hover:bg-primary-50' }}">Profil</button>
                    <button type="button" onclick="window.location.href='{{ route('perizinan') }}'" class="px-4 py-2 rounded-lg text-sm font-medium text-left {{ request()->routeIs('perizinan') ? 'bg-primary-500 text-white' : 'text-gray-700 hover:bg-primary-50' }}">Perizinan</button>
                    <button type="button" onclick="window.location.href='{{ route('paket') }}'" class="px-4 py-2 rounded-lg text-sm font-medium text-left {{ request()->routeIs('paket*') ? 'bg-primary-500 text-white' : 'text-gray-700 hover:bg-primary-50' }}">Layanan</button>
                    <button type="button" onclick="window.location.href='{{ route('dokumentasi') }}'" class="px-4 py-2 rounded-lg text-sm font-medium text-left {{ request()->routeIs('dokumentasi') ? 'bg-primary-500 text-white' : 'text-gray-700 hover:bg-primary-50' }}">Riwayat Perkerjaan</button>
                    <button type="button" onclick="window.location.href='{{ route('testimoni') }}'" class="px-4 py-2 rounded-lg text-sm font-medium text-left {{ request()->routeIs('testimoni') ? 'bg-primary-500 text-white' : 'text-gray-700 hover:bg-primary-50' }}">Testimoni</button>
                    <button type="button" onclick="window.location.href='{{ route('faq') }}'" class="px-4 py-2 rounded-lg text-sm font-medium text-left {{ request()->routeIs('faq') ? 'bg-primary-500 text-white' : 'text-gray-700 hover:bg-primary-50' }}">FAQ</button>
                    <button type="button" onclick="window.location.href='{{ route('kontak') }}'" class="px-4 py-2 rounded-lg text-sm font-medium text-left {{ request()->routeIs('kontak') ? 'bg-primary-500 text-white' : 'text-gray-700 hover:bg-primary-50' }}">Kontak</button>
                </div>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="section-wrap">
        @yield('content')
    </main>

    {{-- FLOATING WHATSAPP BUTTON --}}
    <a href="{{ $dataCompany?->whatsappLink('Halo PT Berkah Karya Mansyur, saya ingin konsultasi') ?? '#' }}" target="_blank"
         class="wa-fab fixed bottom-6 right-6 z-50 bg-gradient-to-br from-green-500 to-green-600 text-white p-4 rounded-full shadow-2xl hover:from-green-600 hover:to-green-700 transition-all duration-300 hover:scale-110 animate-pulse-glow group">
        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        <span class="absolute right-full mr-3 top-1/2 -translate-y-1/2 bg-gray-900 text-white text-xs px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">Chat WhatsApp</span>
    </a>

    {{-- FOOTER --}}
    <footer class="site-footer text-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="mb-12 rounded-3xl border border-white/15 bg-white/5 backdrop-blur-sm p-6 lg:p-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                <div>
                    <p class="text-accent-yellow text-sm font-semibold uppercase tracking-wider">Konsultasi Proyek</p>
                    <h3 class="text-2xl font-bold mt-1">Bangun proyek Anda dengan partner yang tepat.</h3>
                </div>
                <a href="{{ $dataCompany?->whatsappLink('Halo PT Berkah Karya Mansyur, saya ingin mulai konsultasi proyek') ?? '#' }}" target="_blank" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-accent-yellow text-primary-900 font-bold hover:bg-yellow-300 transition-all shadow-lg">
                    Mulai Konsultasi Sekarang
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                {{-- Company Info --}}
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="{{ asset('img/logo_pt_bkm.png') }}" alt="Logo" class="h-10 w-auto brightness-200">
                        <h3 class="text-xl font-bold">PT Berkah Karya Mansyur</h3>
                    </div>
                    <p class="text-primary-200 text-sm leading-relaxed">
                        Perusahaan konstruksi terpercaya yang bergerak di bidang jasa, kontraktor, dan rental alat dengan komitmen pada kualitas dan inovasi.
                    </p>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-accent-yellow">Menu</h4>
                    <ul class="space-y-2">
                        <li><button type="button" onclick="window.location.href='{{ route('home') }}'" class="text-primary-200 hover:text-white transition text-sm">Beranda</button></li>
                        <li><button type="button" onclick="window.location.href='{{ route('profil') }}'" class="text-primary-200 hover:text-white transition text-sm">Profil Perusahaan</button></li>
                        <li><button type="button" onclick="window.location.href='{{ route('perizinan') }}'" class="text-primary-200 hover:text-white transition text-sm">Perizinan</button></li>
                        <li><button type="button" onclick="window.location.href='{{ route('paket') }}'" class="text-primary-200 hover:text-white transition text-sm">Layanan & Paket</button></li>
                        <li><button type="button" onclick="window.location.href='{{ route('dokumentasi') }}'" class="text-primary-200 hover:text-white transition text-sm">Riwayat Perkerjaan</button></li>
                        <li><button type="button" onclick="window.location.href='{{ route('testimoni') }}'" class="text-primary-200 hover:text-white transition text-sm">Testimoni</button></li>
                        <li><button type="button" onclick="window.location.href='{{ route('faq') }}'" class="text-primary-200 hover:text-white transition text-sm">FAQ</button></li>
                        <li><button type="button" onclick="window.location.href='{{ route('kontak') }}'" class="text-primary-200 hover:text-white transition text-sm">Kontak</button></li>
                    </ul>
                </div>

                {{-- Services --}}
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-accent-yellow">Layanan</h4>
                    <ul class="space-y-2">
                        <li><button type="button" onclick="window.location.href='{{ route('paket') }}?kategori=kontraktor_cut_fill'" class="text-primary-200 hover:text-white transition text-sm">Kontraktor Cut &amp; Fill</button></li>
                        <li><button type="button" onclick="window.location.href='{{ route('paket') }}?kategori=bangunan'" class="text-primary-200 hover:text-white transition text-sm">Bangunan</button></li>
                        <li><button type="button" onclick="window.location.href='{{ route('paket') }}?kategori=rental_alat'" class="text-primary-200 hover:text-white transition text-sm">Rental Alat</button></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-accent-yellow">Hubungi Kami</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start space-x-2">
                            <svg class="w-5 h-5 text-primary-300 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <div class="text-primary-200 text-sm leading-relaxed">
                                <p class="font-semibold text-primary-100">Head Office</p>
                                <p>Jl. Raya Darmo Permai III No.38, Tanjungsari, Kec. Sukomanunggal</p>
                                <p class="mt-2 font-semibold text-primary-100">Workshop</p>
                                <p>Jl. Raya Panglima Sudirman, Karang Anyar, Curahsawo, Kec. Gending</p>
                            </div>
                        </li>
                        <li class="flex items-start space-x-2">
                            <svg class="w-5 h-5 text-primary-300 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span class="text-primary-200 text-sm">
                                @if(!empty($dataCompany?->whatsapp_utama))
                                    <span class="block">{{ $dataCompany->whatsapp_utama }}</span>
                                @else
                                    <span class="block text-primary-300">Belum tersedia</span>
                                @endif
                            </span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <svg class="w-5 h-5 text-primary-300 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span class="text-primary-200 text-sm break-all">ptberkahkaryamansyur@gmail.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/15 mt-16 pt-10 text-center">
                <p class="text-primary-300 text-sm">&copy; {{ date('Y') }} PT Berkah Karya Mansyur. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
