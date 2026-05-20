<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - PT Berkah Karya Mansyur')</title>
    <link rel="icon" href="{{ asset('img/logo_pt_bkm.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=sora:300,400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="admin-shell font-sans min-h-screen">

    <div class="fixed inset-0 bg-black/50 z-40 hidden" id="admin-sidebar-overlay" onclick="toggleAdminSidebar(false)"></div>

    <div class="flex min-h-screen">
        @php
            $roleName = session('admin_role');
            $isAdmin = in_array($roleName, ['Admin', 'SuperAdmin'], true);
            $isSuperAdmin = $roleName === 'SuperAdmin';
        @endphp
        {{-- Sidebar --}}
        <aside id="admin-sidebar" class="admin-sidebar fixed lg:sticky top-0 left-0 h-screen w-72 lg:w-64 text-white flex flex-col shrink-0 z-50 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out">
            <div class="p-6 border-b border-primary-700">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/10 border border-white/20 rounded-xl p-2">
                        <img src="{{ asset('img/logo_pt_bkm.png') }}" alt="Logo" class="h-10 w-10 object-contain brightness-200">
                    </div>
                    <div>
                        <h2 class="font-bold text-sm tracking-wide">PT Berkah Karya Mansyur Admin</h2>
                        <p class="text-primary-200 text-xs">Control Room</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 py-4 overflow-y-auto">
                @if($isAdmin)
                <button type="button" onclick="window.location.href='{{ route('admin.dashboard') }}'" class="admin-sidebar-link flex items-center px-4 py-3 text-sm transition {{ request()->routeIs('admin.dashboard') ? 'admin-sidebar-link-active' : 'text-primary-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </button>
                <button type="button" onclick="window.location.href='{{ route('admin.data-company.edit') }}'" class="admin-sidebar-link flex items-center px-4 py-3 text-sm transition {{ request()->routeIs('admin.data-company.*') ? 'admin-sidebar-link-active' : 'text-primary-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16M9 7h1M9 11h1M9 15h1M14 7h1M14 11h1M14 15h1" />
                    </svg>
                    Data Company
                </button>
                <button type="button" onclick="window.location.href='{{ route('admin.paket.index') }}'" class="admin-sidebar-link flex items-center px-4 py-3 text-sm transition {{ request()->routeIs('admin.paket.*') ? 'admin-sidebar-link-active' : 'text-primary-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Paket Layanan
                </button>
                @endif

                @if($isAdmin)
                <button type="button" onclick="window.location.href='{{ route('admin.dokumentasi.index') }}'" class="admin-sidebar-link flex items-center px-4 py-3 text-sm transition {{ request()->routeIs('admin.dokumentasi.*') ? 'admin-sidebar-link-active' : 'text-primary-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Riwayat Perkerjaan
                </button>
                @endif

                @if($isAdmin)
                <button type="button" onclick="window.location.href='{{ route('admin.testimoni.index') }}'" class="admin-sidebar-link flex items-center px-4 py-3 text-sm transition {{ request()->routeIs('admin.testimoni.*') ? 'admin-sidebar-link-active' : 'text-primary-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    Testimoni
                </button>
                @endif

                @if($isAdmin)
                <button type="button" onclick="window.location.href='{{ route('admin.faq.index') }}'" class="admin-sidebar-link flex items-center px-4 py-3 text-sm transition {{ request()->routeIs('admin.faq.*') ? 'admin-sidebar-link-active' : 'text-primary-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    FAQ
                </button>
                <button type="button" onclick="window.location.href='{{ route('admin.booking.index') }}'" class="admin-sidebar-link flex items-center px-4 py-3 text-sm transition {{ request()->routeIs('admin.booking.*') ? 'admin-sidebar-link-active' : 'text-primary-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v11a2 2 0 002 2z" />
                    </svg>
                    Pendataan Booking
                </button>
                @endif

                @if($isAdmin)
                <button type="button" onclick="window.location.href='{{ route('admin.riwayat-penggunaan.index') }}'" class="admin-sidebar-link flex items-center px-4 py-3 text-sm transition {{ request()->routeIs('admin.riwayat-penggunaan.*') ? 'admin-sidebar-link-active' : 'text-primary-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Riwayat Penggunaan
                </button>
                @endif

                @if($isAdmin)
                <button type="button" onclick="window.location.href='{{ route('admin.activity-logs.index') }}'" class="admin-sidebar-link flex items-center px-4 py-3 text-sm transition {{ request()->routeIs('admin.activity-logs.*') ? 'admin-sidebar-link-active' : 'text-primary-100 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Log Aktivitas
                </button>
                @endif
                
            </nav>

            <div class="p-4 border-t border-white/15 bg-white/5">
                <div class="flex items-center justify-between">
                    <a href="https://ptberkahkaryamansyur.com" 
                        target="_blank" 
                        onclick="return confirm('Apakah Anda yakin ingin membuka halaman website publik?');" 
                        class="text-primary-100 hover:text-white text-xs transition">
                        ← Ke Website
                    </a>
        
                    <form action="{{ route('admin.logout') }}" method="POST" onsubmit="return confirmLogout(event)">
                        @csrf
                        <button type="submit" class="text-red-200 hover:text-white text-xs transition">Logout</button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0 lg:pl-0">
            {{-- Top Bar --}}
            <header class="admin-topbar px-4 md:px-8 py-4 sticky top-0 z-30">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <button type="button" class="lg:hidden p-2 rounded-xl border border-primary-100 bg-white text-primary-700" onclick="toggleAdminSidebar(true)">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-primary-500 font-semibold">Admin Workspace</p>
                            <h1 class="text-lg md:text-xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                        </div>
                    </div>
                    <span class="text-xs md:text-sm text-gray-600 bg-white border border-primary-100 px-3 py-1.5 rounded-full shadow-sm">{{ optional(session('admin_user'))->name ?? 'Admin' }}</span>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="admin-content flex-1 overflow-y-auto p-4 md:p-8">
                {{-- Flash Messages --}}
                @if(session('success'))
                <div class="mb-6 bg-green-50/95 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm shadow-sm">
                    {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="mb-6 bg-red-50/95 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm shadow-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <div id="action-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-2xl p-0 max-w-md w-full mx-4 overflow-hidden">
            <div class="bg-blue-100 px-6 py-4 flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-200 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-blue-800" id="action-confirm-title">Konfirmasi</h3>
            </div>
            <div class="px-6 py-5">
                <p id="action-confirm-message" class="text-gray-600"></p>
            </div>
            <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3">
                <button type="button" onclick="closeActionConfirmModal()" class="px-5 py-2.5 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300 transition">Batal</button>
                <button type="button" id="action-confirm-ok" class="px-5 py-2.5 bg-primary-600 text-white text-sm font-semibold rounded-lg hover:bg-primary-700 transition shadow">Lanjut</button>
            </div>
        </div>
    </div>

    <script>
        let actionConfirmCallback = null;

        function toggleAdminSidebar(forceOpen) {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');
            if (!sidebar || !overlay) return;

            const shouldOpen = typeof forceOpen === 'boolean'
                ? forceOpen
                : sidebar.classList.contains('-translate-x-full');

            sidebar.classList.toggle('-translate-x-full', !shouldOpen);
            overlay.classList.toggle('hidden', !shouldOpen);
        }

        function openActionConfirmModal(title, message, callback) {
            document.getElementById('action-confirm-title').textContent = title;
            document.getElementById('action-confirm-message').textContent = message;
            actionConfirmCallback = callback;
            document.getElementById('action-confirm-modal').classList.remove('hidden');
        }

        function closeActionConfirmModal() {
            document.getElementById('action-confirm-modal').classList.add('hidden');
            actionConfirmCallback = null;
        }

        document.getElementById('action-confirm-ok')?.addEventListener('click', function() {
            const callback = actionConfirmCallback;
            closeActionConfirmModal();
            if (callback) {
                callback();
            }
        });

        function confirmGoWebsite(event) {
            const destination = event.currentTarget.getAttribute('data-href');
            openActionConfirmModal(
                'Konfirmasi Pindah Halaman',
                'Yakin ingin pergi ke website public?',
                function() { window.location.href = destination; }
            );
            return false;
        }

        function confirmLogout(event) {
            event.preventDefault();
            const form = event.currentTarget;
            openActionConfirmModal(
                'Konfirmasi Logout',
                'Yakin ingin logout dari halaman admin?',
                function() { form.submit(); }
            );
            return false;
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                toggleAdminSidebar(false);
            }
        });
    </script>

    @stack('scripts')
</body>

</html>