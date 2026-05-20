@extends('layouts.admin')

@section('page-title', 'Riwayat Penggunaan')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="px-4 sm:px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <h2 class="font-bold text-gray-900">Riwayat Penggunaan (Sessions)</h2>
        <span class="text-sm text-gray-500">Total: {{ $sessions->total() }}</span>
    </div>

    @if($sessions->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[720px]">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 sm:px-6 py-3 text-left font-semibold text-gray-600">No</th>
                    <th class="px-4 sm:px-6 py-3 text-left font-semibold text-gray-600">Session ID</th>
                    <th class="px-4 sm:px-6 py-3 text-left font-semibold text-gray-600">IP Address</th>
                    <th class="px-4 sm:px-6 py-3 text-left font-semibold text-gray-600">Tanggal</th>
                    <th class="px-4 sm:px-6 py-3 text-left font-semibold text-gray-600">Waktu</th>
                    <th class="px-4 sm:px-6 py-3 text-left font-semibold text-gray-600">Browser / Agent</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($sessions as $index => $session)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 sm:px-6 py-4 text-gray-500">{{ $sessions->firstItem() + $index }}</td>
                    <td class="px-4 sm:px-6 py-4 font-mono text-xs text-gray-600 max-w-[120px] truncate" title="{{ $session->id }}">{{ Str::limit($session->id, 16) }}</td>
                    <td class="px-4 sm:px-6 py-4 font-mono text-gray-900">{{ $session->ip_address ?? '-' }}</td>
                    <td class="px-4 sm:px-6 py-4 text-gray-700">{{ $session->tanggal ? $session->tanggal->format('d M Y') : '-' }}</td>
                    <td class="px-4 sm:px-6 py-4 text-gray-700">{{ $session->waktu ?? '-' }}</td>
                    <td class="px-4 sm:px-6 py-4 text-gray-500 max-w-[200px] truncate" title="{{ $session->user_agent }}">
                        @php
                            $ua = $session->user_agent ?? '-';
                            if (str_contains($ua, 'Chrome')) $browser = 'Chrome';
                            elseif (str_contains($ua, 'Firefox')) $browser = 'Firefox';
                            elseif (str_contains($ua, 'Safari')) $browser = 'Safari';
                            elseif (str_contains($ua, 'Edge')) $browser = 'Edge';
                            else $browser = Str::limit($ua, 30);
                        @endphp
                        {{ $browser }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
        {{ $sessions->links() }}
    </div>
    @else
    <div class="px-6 py-12 text-center text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p>Belum ada data riwayat penggunaan.</p>
    </div>
    @endif
</div>
@endsection
