@extends('layouts.admin')
@section('page-title', 'Kelola Riwayat Perkerjaan')

@section('content')
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between mb-6 gap-4">
        <p class="text-sm text-gray-500">Total: {{ $dokumentasis->total() }} riwayat perkerjaan</p>
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3 w-full lg:w-auto">
            <form action="{{ route('admin.dokumentasi.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul riwayat perkerjaan..." class="w-full sm:w-64 px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                <select name="status" onchange="this.form.submit()" class="w-full sm:w-52 px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                    <option value="" {{ !request('status') ? 'selected' : '' }}>Semua Status</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dalam_pengerjaan" {{ request('status') === 'dalam_pengerjaan' ? 'selected' : '' }}>Dalam Pengerjaan</option>
                    <option value="perencanaan" {{ request('status') === 'perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                </select>
                <button type="submit" class="w-full sm:w-auto px-4 py-2 admin-gradient-btn text-sm font-semibold rounded-lg transition">Cari</button>
                @if(request('search') || request('status'))
                    <button type="button" onclick="window.location.href='{{ route('admin.dokumentasi.index') }}'" class="w-full sm:w-auto px-4 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300 transition">Reset</button>
                @endif
            </form>
            <button type="button" onclick="window.location.href='{{ route('admin.dokumentasi.create') }}'" class="w-full sm:w-auto px-5 py-2.5 admin-gradient-btn text-sm font-semibold rounded-lg transition shadow">+ Tambah Riwayat Perkerjaan</button>
        </div>
    </div>

    {{-- Bulk delete bar --}}
    <div id="bulk-bar" class="hidden mb-4 p-3 bg-pink-200 border border-pink-300 rounded-lg flex items-center justify-between">
        <span class="text-sm text-pink-700 font-medium"><span id="bulk-count">0</span> data dipilih</span>
        <button type="button" onclick="confirmBulkDelete()" class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition shadow">Hapus Terpilih</button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[900px]">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 text-left"><input type="checkbox" id="check-all" class="rounded border-gray-300"></th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Gambar</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Judul</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Lokasi</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($dokumentasis as $dok)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 sm:px-6 py-4"><input type="checkbox" class="row-check rounded border-gray-300" value="{{ $dok->id }}" data-name="{{ $dok->judul }}"></td>
                        <td class="px-4 sm:px-6 py-4 text-gray-500">{{ ($dokumentasis->currentPage() - 1) * $dokumentasis->perPage() + $loop->iteration }}</td>
                        <td class="px-4 sm:px-6 py-4">
                            @if($dok->gambar)
                                <img src="{{ $dok->gambar }}" alt="" class="w-12 h-12 rounded-lg object-cover">
                            @else
                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                            @endif
                        </td>
                        <td class="px-4 sm:px-6 py-4 font-medium text-gray-900 max-w-xs truncate">{{ $dok->judul }}</td>
                        <td class="px-4 sm:px-6 py-4 text-gray-600">{{ $dok->lokasi }}</td>
                        <td class="px-4 sm:px-6 py-4 text-gray-600">{{ $dok->tanggal_proyek ? $dok->tanggal_proyek->format('d M Y') : '-' }}</td>
                        <td class="px-4 sm:px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $dok->status === 'selesai' ? 'bg-green-100 text-green-700' : ($dok->status === 'dalam_pengerjaan' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ ucwords(str_replace('_', ' ', $dok->status)) }}
                            </span>
                        </td>
                        <td class="px-4 sm:px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <button type="button" onclick="window.location.href='{{ route('admin.dokumentasi.edit', $dok) }}'" class="text-primary-600 hover:text-primary-800 text-xs font-medium">Edit</button>
                                <button type="button" onclick="confirmDelete('{{ route('admin.dokumentasi.destroy', $dok) }}', '{{ addslashes($dok->judul) }}')" class="text-red-600 hover:text-red-800 text-xs font-medium">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 sm:px-6 py-12 text-center text-gray-400">
                            @if(request('search') || request('status'))
                                Data tidak ditemukan
                            @else
                                Belum ada data
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
            {{ $dokumentasis->links() }}
        </div>
    </div>

    @include('admin.dokumentasi.delete')
@endsection
