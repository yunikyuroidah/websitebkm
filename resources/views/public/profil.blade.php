@extends('layouts.public')

@section('title', 'Profil Perusahaan - PT Berkah Karya Mansyur')

@section('content')

    {{-- HERO --}}
    <section class="hero-shell text-white py-20 overflow-hidden" style="background-image: linear-gradient(120deg, rgba(8, 35, 63, 0.4), rgba(13, 52, 95, 0.4)), url('{{ asset('img/profil.png') }}'); background-size: cover; background-position: center;">
        <div class="particles-container"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="inline-block px-4 py-1.5 bg-accent-yellow/20 text-accent-yellow rounded-full text-sm font-medium mb-4 animate-fade-in">Tentang Kami</span>
            <h1 class="text-4xl lg:text-5xl font-extrabold mt-2 mb-4 animate-fade-in-up">Profil PT Berkah Karya Mansyur</h1>
            <p class="text-primary-200 max-w-2xl mx-auto text-lg animate-fade-in-up animation-delay-200">Mengenal lebih dekat perusahaan konstruksi terpercaya di Indonesia</p>
        </div>
    </section>

    {{-- ABOUT --}}
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="scroll-animate">
                    <div class="rounded-3xl overflow-hidden h-[360px] shadow-lg border border-primary-100">
                        <img src="{{ asset('img/gambar_profil.png') }}" alt="Profil PT Berkah Karya Mansyur" class="w-full h-full object-cover">
                    </div>
                </div>
                <div class="scroll-animate">
                    <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Tentang Kami</span>
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 mt-2 mb-6">Berdiri dengan Komitmen Membangun Negeri</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        PT. Berkah Karya Mansyur adalah perusahaan yang bergerak di bidang jasa dan kontraktor. Dengan komitmen tinggi terhadap keunggulan dan inovasi, kami telah membangun reputasi yang kuat sebagai mitra terpercaya dalam berbagai proyek konstruksi dan manajemen proyek. Fokus utama kami adalah memberikan layanan terbaik yang memenuhi standar tertinggi dalam industri ini.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Sejak didirikan, PT. Berkah Karya Mansyur telah mengalami pertumbuhan yang signifikan. Berawal dari sebuah perusahaan kecil, kami kini telah berkembang menjadi salah satu pemain utama dalam industri konstruksi dan jasa. Keberhasilan kami dibangun di atas fondasi kuat berupa dedikasi, kerja keras, dan komitmen untuk selalu memberikan yang terbaik bagi klien kami.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- VISI MISI --}}
    <section class="py-20 bg-gray-50/75">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                {{-- Visi --}}
                <div class="bg-white rounded-2xl p-10 shadow-lg border border-gray-100 scroll-animate hover-lift">
                    <div class="w-16 h-16 bg-primary-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h3 class="text-2xl font-extrabold text-gray-900 mb-4">Visi</h3>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        Menjadi perusahaan terkemuka dalam bidang jasa dan kontraktor yang dikenal atas keunggulan, inovasi, dan kontribusi positif terhadap masyarakat dan lingkungan.
                    </p>
                </div>

                {{-- Misi --}}
                <div class="bg-white rounded-2xl p-10 shadow-lg border border-gray-100 scroll-animate hover-lift">
                    <div class="w-16 h-16 bg-accent-yellow/20 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-accent-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-2xl font-extrabold text-gray-900 mb-4">Misi</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mt-1 mr-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span class="text-gray-600">Memenuhi Ekspektasi dari Pemegang Saham, Karyawan, Pemangku Kebijakan, Mitra Supplier, dan Pemakai Jasa Kami</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mt-1 mr-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span class="text-gray-600">Menciptakan Lapangan Pekerjaan di Seluruh Proyek</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mt-1 mr-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span class="text-gray-600">Mengikuti Perkembangan Baik Secara SDM dan Teknologi</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mt-1 mr-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span class="text-gray-600">Mampu Bekerja Sama Memenuhi Standar Mutu Pekerjaan</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mt-1 mr-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span class="text-gray-600">Memenuhi Standar Sistem Manajemen Keselamatan Kesehatan Kerja dan Lingkungan</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- MOTTO 3K --}}
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14 scroll-animate">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Motto Perusahaan</span>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 mt-2">Motto 3K</h2>
                <p class="text-gray-600 mt-4 max-w-3xl mx-auto leading-relaxed">
                    Di PT. Berkah Karya Mansyur, kami percaya bahwa kesuksesan sejati dan keberlanjutan bisnis dicapai melalui penerapan nilai-nilai inti yang kami sebut sebagai Motto 3K: Komitmen, Konsisten, Kualitas. Motto ini mencerminkan filosofi kami dalam setiap aspek operasional dan interaksi kami dengan klien, mitra, dan masyarakat.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white border border-gray-100 rounded-2xl p-8 shadow-lg hover-lift scroll-animate">
                    <div class="w-14 h-14 rounded-2xl bg-primary-100 flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Komitmen</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Kami bertekad untuk memahami dan memenuhi kebutuhan serta harapan klien kami dengan menyediakan solusi yang terbaik dan paling tepat. Setiap proyek yang kami tangani adalah prioritas utama, dan kami bekerja keras untuk memastikan hasil yang memuaskan.
                    </p>
                </div>
                <div class="bg-white border border-gray-100 rounded-2xl p-8 shadow-lg hover-lift scroll-animate">
                    <div class="w-14 h-14 rounded-2xl bg-accent-yellow/20 flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-accent-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.166 3.584a1 1 0 00.95.69h3.767c.969 0 1.371 1.24.588 1.81l-3.046 2.212a1 1 0 00-.364 1.118l1.166 3.584c.3.921-.755 1.688-1.538 1.118l-3.046-2.212a1 1 0 00-1.176 0l-3.046 2.212c-.783.57-1.838-.197-1.538-1.118l1.166-3.584a1 1 0 00-.364-1.118L2.98 9.01c-.783-.57-.38-1.81.588-1.81h3.767a1 1 0 00.95-.69l1.166-3.584z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Konsisten</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Kami selalu memberikan hasil yang sama tinggi dan andal dalam setiap proyek yang kami kerjakan. Kami memastikan bahwa setiap proyek diselesaikan tepat waktu dan sesuai anggaran, tanpa mengorbankan kualitas.
                    </p>
                </div>
                <div class="bg-white border border-gray-100 rounded-2xl p-8 shadow-lg hover-lift scroll-animate">
                    <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m-6 6h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Kualitas</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Kualitas adalah hasil akhir yang selalu kami kejar. Kami menggunakan bahan-bahan terbaik dan teknologi terbaru untuk memastikan bahwa hasil akhir memenuhi standar tertinggi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- STRUKTUR ORGANISASI --}}
    <section class="py-20 bg-gray-50/75">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 scroll-animate">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Struktur Organisasi</span>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 mt-2">Struktur Organisasi PT Berkah Karya Mansyur</h2>
                <p class="text-gray-600 mt-4 max-w-3xl mx-auto leading-relaxed">Susunan tim yang memastikan operasional, teknis, dan layanan berjalan selaras serta profesional.</p>
            </div>

            <div class="flex flex-col items-center gap-6">
                <div class="bg-red-600 text-white rounded-2xl px-8 py-4 text-center shadow-lg w-full max-w-md">
                    <p class="text-lg font-semibold">Robin Harjanto Soegondo</p>
                    <p class="text-xs uppercase tracking-wider text-red-100 mt-1">Direktur</p>
                </div>
                <div class="w-px h-8 bg-red-300 hidden md:block"></div>
                <div class="bg-red-600 text-white rounded-2xl px-8 py-4 text-center shadow-lg w-full max-w-md">
                    <p class="text-lg font-semibold">Andreas</p>
                    <p class="text-xs uppercase tracking-wider text-red-100 mt-1">Direktur Operasional</p>
                </div>
                <div class="w-full max-w-3xl h-px bg-red-200 hidden md:block"></div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 w-full max-w-5xl">
                    <div class="flex flex-col items-center gap-4">
                        <div class="bg-red-500 text-white rounded-2xl px-7 py-4 text-center shadow-md w-full">
                            <p class="text-base font-semibold">Rinda Fajar S</p>
                            <p class="text-xs uppercase tracking-wider text-red-100 mt-1">Operasional</p>
                        </div>
                        <div class="w-px h-6 bg-red-200 hidden md:block"></div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 w-full">
                            <div class="bg-red-400 text-white rounded-xl px-4 py-3 text-center shadow-sm">
                                <p class="font-semibold text-sm">Eca</p>
                                <p class="text-xs text-red-50 mt-1">Administrasi Keuangan</p>
                            </div>
                            <div class="bg-red-400 text-white rounded-xl px-4 py-3 text-center shadow-sm">
                                <p class="font-semibold text-sm">Micbah</p>
                                <p class="text-xs text-red-50 mt-1">Sumber Daya Manusia</p>
                            </div>
                            <div class="bg-red-400 text-white rounded-xl px-4 py-3 text-center shadow-sm">
                                <p class="font-semibold text-sm">Kamat</p>
                                <p class="text-xs text-red-50 mt-1">Logistik</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col items-center gap-4">
                        <div class="bg-red-500 text-white rounded-2xl px-7 py-4 text-center shadow-md w-full">
                            <p class="text-base font-semibold">Budi Santosa</p>
                            <p class="text-xs uppercase tracking-wider text-red-100 mt-1">Teknik dan Pemasaran</p>
                        </div>
                        <div class="w-px h-6 bg-red-200 hidden md:block"></div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 w-full">
                            <div class="bg-red-400 text-white rounded-xl px-4 py-3 text-center shadow-sm">
                                <p class="font-semibold text-sm">Andika</p>
                                <p class="text-xs text-red-50 mt-1">Engineering</p>
                            </div>
                            <div class="bg-red-400 text-white rounded-xl px-4 py-3 text-center shadow-sm">
                                <p class="font-semibold text-sm">Yudi</p>
                                <p class="text-xs text-red-50 mt-1">Pelaksana</p>
                            </div>
                            <div class="bg-red-400 text-white rounded-xl px-4 py-3 text-center shadow-sm">
                                <p class="font-semibold text-sm">Qyie</p>
                                <p class="text-xs text-red-50 mt-1">Kualitas, Kesehatan, Keselamatan, dan Lingkungan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
