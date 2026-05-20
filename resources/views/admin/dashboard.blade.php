@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')

    <div class="mb-7 rounded-3xl p-6 md:p-8 text-white bg-gradient-to-r from-primary-900 via-primary-800 to-primary-700 shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -top-14 w-48 h-48 rounded-full bg-accent-yellow/20 blur-2xl"></div>
        <div class="absolute -left-14 -bottom-20 w-56 h-56 rounded-full bg-white/10 blur-2xl"></div>
        <div class="relative">
            <p class="text-primary-100 text-sm uppercase tracking-widest font-semibold">Ringkasan Sistem</p>
            <h2 class="text-2xl md:text-3xl font-extrabold mt-2">Dashboard Operasional PT Berkah Karya Mansyur</h2>
            <p class="text-primary-100 mt-2 max-w-2xl">Pantau performa konten, aktivitas login, dan data layanan dalam satu tampilan yang rapi.</p>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Paket</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_paket'] }}</p>
                </div>
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
            <button type="button" onclick="window.location.href='{{ route('admin.paket.index') }}'" class="text-primary-600 text-xs font-medium mt-3 inline-block hover:underline">Kelola →</button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Riwayat Perkerjaan</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_dokumentasi'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <button type="button" onclick="window.location.href='{{ route('admin.dokumentasi.index') }}'" class="text-primary-600 text-xs font-medium mt-3 inline-block hover:underline">Kelola →</button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Testimoni</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_testimoni'] }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
            </div>
            <button type="button" onclick="window.location.href='{{ route('admin.testimoni.index') }}'" class="text-primary-600 text-xs font-medium mt-3 inline-block hover:underline">Kelola →</button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">FAQ</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_faq'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <button type="button" onclick="window.location.href='{{ route('admin.faq.index') }}'" class="text-primary-600 text-xs font-medium mt-3 inline-block hover:underline">Kelola →</button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Admin</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_admin'] }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Super Admin</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_super_admin'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A11.953 11.953 0 0112 15c2.5 0 4.823.765 6.746 2.074M15 11a3 3 0 11-6 0 3 3 0 016 0zm6 1a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    @php
        $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp

    {{-- Visitors Chart --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 hover-lift">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <div>
                <p id="visitorsSubtitle" class="text-sm text-gray-500">Pengunjung Website (Bulan Ini)</p>
                <p class="text-lg font-semibold text-gray-900 mt-1">Grafik Pengunjung</p>
            </div>
            <div class="flex items-center gap-2">
                <label for="visitorsMonth" class="text-xs text-gray-500">Bulan</label>
                <select id="visitorsMonth" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    @foreach($monthNames as $index => $monthName)
                        <option value="{{ $index + 1 }}" @selected(($index + 1) === now()->month)>{{ $monthName }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="h-64">
            <canvas id="visitorsChart"></canvas>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function(){
            const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const defaultMonth = {{ now()->month }};
            const monthSelect = document.getElementById('visitorsMonth');
            const subtitle = document.getElementById('visitorsSubtitle');
            const canvas = document.getElementById('visitorsChart');

            if (!canvas) {
                return;
            }

            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 220);
            gradient.addColorStop(0, 'rgba(37, 99, 235, 0.35)');
            gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

            let chart = null;
            let tickDays = new Set();

            const tickCallback = function(value) {
                const label = this.getLabelForValue(value);
                const day = parseInt(label, 10);
                return tickDays.has(day) ? label : '';
            };

            function updateSubtitle(month, year) {
                const monthLabel = monthNames[month - 1] || 'Bulan';
                if (subtitle) {
                    subtitle.textContent = `Pengunjung Website (${monthLabel} ${year})`;
                }
            }

            async function fetchData(month){
                const res = await fetch(`{{ route('admin.api.visitors.by-month') }}?month=${month}`, {headers: {'X-Requested-With': 'XMLHttpRequest'}});
                return res.json();
            }

            function updateChart(payload){
                tickDays = new Set([1, 15, payload.daysInMonth]);
                updateSubtitle(payload.month, payload.year);

                if (!chart) {
                    chart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: payload.labels,
                            datasets: [{
                                label: 'Pengunjung',
                                data: payload.data,
                                borderColor: '#2563eb',
                                backgroundColor: gradient,
                                fill: true,
                                tension: 0.45,
                                cubicInterpolationMode: 'monotone',
                                pointRadius: 0,
                                pointHoverRadius: 0,
                                pointHitRadius: 10,
                                borderWidth: 3,
                                borderCapStyle: 'round',
                                borderJoinStyle: 'round'
                            }]
                        },
                        options: {
                            maintainAspectRatio: false,
                            scales: {
                                x: {
                                    grid: { display: false },
                                    title: { display: true, text: 'Tanggal', color: '#64748b', font: { size: 12 } },
                                    ticks: {
                                        autoSkip: false,
                                        color: '#94a3b8',
                                        font: { size: 11 },
                                        maxRotation: 0,
                                        minRotation: 0,
                                        callback: tickCallback
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    title: { display: true, text: 'Jumlah Pengunjung', color: '#64748b', font: { size: 12 } },
                                    grid: { color: 'rgba(148, 163, 184, 0.2)' },
                                    ticks: { maxTicksLimit: 5, color: '#94a3b8', font: { size: 11 } }
                                }
                            },
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: '#0f172a',
                                    titleColor: '#f8fafc',
                                    bodyColor: '#e2e8f0',
                                    padding: 10,
                                    displayColors: false
                                }
                            }
                        }
                    });
                } else {
                    chart.data.labels = payload.labels;
                    chart.data.datasets[0].data = payload.data;
                    chart.options.scales.x.ticks.callback = tickCallback;
                    chart.update();
                }
            }

            async function load(month){
                const payload = await fetchData(month);
                if (payload && payload.labels) {
                    updateChart(payload);
                }
            }

            if (monthSelect) {
                monthSelect.value = String(defaultMonth);
                monthSelect.addEventListener('change', () => {
                    const selected = parseInt(monthSelect.value, 10) || defaultMonth;
                    load(selected).catch(() => {});
                });
            }

            load(defaultMonth).catch(() => {});
        })();
    </script>
    @endpush

@endsection
