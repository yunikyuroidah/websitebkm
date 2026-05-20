@extends('layouts.admin')
@section('page-title', 'Kelola Paket Layanan')

@section('content')
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between mb-6 gap-4">
        <p class="text-sm text-gray-500">Total: {{ $pakets->total() }} paket</p>
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3 w-full lg:w-auto">
            <form action="{{ route('admin.paket.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama paket..." class="w-full sm:w-56 px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                <select name="kategori" onchange="this.form.submit()" class="w-full sm:w-52 px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                    <option value="" {{ !request('kategori') ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="kontraktor_cut_fill" {{ request('kategori') === 'kontraktor_cut_fill' ? 'selected' : '' }}>Kontraktor Cut &amp; Fill</option>
                    <option value="bangunan" {{ request('kategori') === 'bangunan' ? 'selected' : '' }}>Bangunan</option>
                    <option value="rental_alat" {{ request('kategori') === 'rental_alat' ? 'selected' : '' }}>Rental Alat</option>
                </select>
                <button type="submit" class="w-full sm:w-auto px-4 py-2 admin-gradient-btn text-sm font-semibold rounded-lg transition">Cari</button>
                @if(request('search') || request('kategori'))
                    <button type="button" onclick="window.location.href='{{ route('admin.paket.index') }}'" class="w-full sm:w-auto px-4 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300 transition">Reset</button>
                @endif
            </form>
            <button type="button" onclick="window.location.href='{{ route('admin.paket.create') }}'" class="w-full sm:w-auto px-5 py-2.5 admin-gradient-btn text-sm font-semibold rounded-lg transition shadow">+ Tambah Paket</button>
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
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Deskripsi</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Harga</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pakets as $paket)
                    @php
                        $kategoriBadgeClass = [
                            'kontraktor_cut_fill' => 'bg-primary-100 text-primary-700',
                            'bangunan' => 'bg-blue-100 text-blue-700',
                            'rental_alat' => 'bg-amber-100 text-amber-700',
                        ][$paket->kategori] ?? 'bg-gray-100 text-gray-700';
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 sm:px-6 py-4"><input type="checkbox" class="row-check rounded border-gray-300" value="{{ $paket->id }}" data-name="{{ $paket->nama }}"></td>
                        <td class="px-4 sm:px-6 py-4 text-gray-500">{{ ($pakets->currentPage() - 1) * $pakets->perPage() + $loop->iteration }}</td>
                        <td class="px-4 sm:px-6 py-4">
                            @if($paket->gambar)
                                <img src="{{ $paket->gambar }}" alt="" class="w-12 h-12 rounded-lg object-cover">
                            @else
                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                            @endif
                        </td>
                        <td class="px-4 sm:px-6 py-4 font-medium text-gray-900 max-w-xs truncate">{{ $paket->nama }}</td>
                        <td class="px-4 sm:px-6 py-4 text-gray-600 max-w-sm line-clamp-3">{{ $paket->deskripsi }}</td>
                        <td class="px-4 sm:px-6 py-4"><span class="px-2 py-1 text-xs rounded-full {{ $kategoriBadgeClass }}">{{ $paket->kategori_label }}</span></td>
                        <td class="px-4 sm:px-6 py-4 text-gray-700">{{ $paket->formatted_harga }}</td>
                        <td class="px-4 sm:px-6 py-4 flex items-center">
                            <button type="button"
                                onclick="toggleActive(this, '{{ route('admin.paket.toggleActive', $paket) }}', 'toggle-label-{{ $paket->id }}')"
                                class="relative inline-flex h-6 w-12 items-center rounded-full transition-colors focus:outline-none {{ $paket->is_active ? 'bg-green-600' : 'bg-gray-200' }}"
                                aria-pressed="{{ $paket->is_active ? 'true' : 'false' }}"
                                title="{{ $paket->is_active ? 'Aktif — klik untuk nonaktifkan' : 'Nonaktif — klik untuk aktifkan' }}">
                                <span class="absolute left-1 h-4 w-4 transform rounded-full bg-white shadow transition-transform {{ $paket->is_active ? 'translate-x-1' : 'translate-x-5' }} flex items-center justify-center">
                                    <svg class="toggle-icon-on w-3 h-3 text-green-600 {{ $paket->is_active ? '' : 'hidden' }}" viewBox="0 0 24 24" fill="none" stroke="none" xmlns="http://www.w3.org/2000/svg"><path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <svg class="toggle-icon-off w-3 h-3 text-gray-300 {{ $paket->is_active ? 'hidden' : '' }}" viewBox="0 0 24 24" fill="none" stroke="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                            </button>
                            <span id="toggle-label-{{ $paket->id }}" class="ml-4 text-sm font-semibold {{ $paket->is_active ? 'text-green-700' : 'text-gray-400' }}">{{ $paket->is_active ? 'ON' : 'OFF' }}</span>
                        </td>
                        <td class="px-4 sm:px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <button type="button" onclick="window.location.href='{{ route('admin.paket.edit', $paket) }}'" class="text-primary-600 hover:text-primary-800 text-xs font-medium">Edit</button>
                                <button type="button" onclick="confirmDelete('{{ route('admin.paket.destroy', $paket) }}', '{{ addslashes($paket->nama) }}')" class="text-red-600 hover:text-red-800 text-xs font-medium">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="px-4 sm:px-6 py-12 text-center text-gray-400">
                            @if(request('search') || request('kategori'))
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
            {{ $pakets->links() }}
        </div>
    </div>

    @include('admin.paket.delete')
@endsection
