@extends('layouts.admin')
@section('page-title', 'Log Aktivitas')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <p class="text-sm text-gray-500">Total: {{ $logs->total() }} aktivitas</p>
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.activity-logs.index') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, halaman, aksi..." class="px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                <button type="submit" class="px-4 py-2 admin-gradient-btn text-sm font-semibold rounded-lg transition">Cari</button>
                @if(request('search'))
                    <button type="button" onclick="window.location.href='{{ route('admin.activity-logs.index') }}'" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300 transition">Reset</button>
                @endif
            </form>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Halaman</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Data</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $index => $log)
                        @php
                            $dataText = $log->data ? json_encode($log->data, JSON_UNESCAPED_SLASHES) : '-';
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-500">{{ $logs->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $log->nama ?? (optional($log->user)->name ?? '-') }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $log->halaman }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $log->aksi }}</td>
                            <td class="px-6 py-4 text-gray-500 max-w-[320px] truncate" title="{{ $dataText }}">{{ Str::limit($dataText, 60) }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $log->created_at?->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                @if(request('search'))
                                    Data tidak ditemukan
                                @else
                                    Belum ada aktivitas
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $logs->links() }}
        </div>
    </div>
@endsection
