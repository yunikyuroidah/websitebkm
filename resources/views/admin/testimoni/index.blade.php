@extends('layouts.admin')
@section('page-title', 'Kelola Testimoni')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <p class="text-sm text-gray-500">Total: {{ $testimonials->total() }} testimoni</p>
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.testimoni.index') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama client..." class="px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                <button type="submit" class="px-4 py-2 admin-gradient-btn text-sm font-semibold rounded-lg transition">Cari</button>
                @if(request('search'))
                    <button type="button" onclick="window.location.href='{{ route('admin.testimoni.index') }}'" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300 transition">Reset</button>
                @endif
            </form>
            <button type="button" onclick="window.location.href='{{ route('admin.testimoni.create') }}'" class="px-5 py-2.5 admin-gradient-btn text-sm font-semibold rounded-lg transition shadow">+ Tambah Testimoni</button>
        </div>
    </div>

    {{-- Bulk delete bar --}}
    <div id="bulk-bar" class="hidden mb-4 p-3 bg-pink-200 border border-pink-300 rounded-lg flex items-center justify-between">
        <span class="text-sm text-pink-700 font-medium"><span id="bulk-count">0</span> data dipilih</span>
        <button type="button" onclick="confirmBulkDelete()" class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition shadow">Hapus Terpilih</button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left"><input type="checkbox" id="check-all" class="rounded border-gray-300"></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Foto</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Client</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Perusahaan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Rating</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($testimonials as $testi)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4"><input type="checkbox" class="row-check rounded border-gray-300" value="{{ $testi->id }}" data-name="{{ $testi->nama_client }}"></td>
                        <td class="px-6 py-4 text-gray-500">{{ ($testimonials->currentPage() - 1) * $testimonials->perPage() + $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            @if($testi->gambar)
                                <img src="{{ $testi->gambar }}" alt="" class="w-10 h-10 rounded-full object-cover">
                            @else
                                <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center text-primary-700 font-bold text-xs">{{ strtoupper(substr($testi->nama_client, 0, 2)) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $testi->nama_client }}<br><span class="text-xs text-gray-400">{{ $testi->jabatan }}</span></td>
                        <td class="px-6 py-4 text-gray-600">{{ $testi->perusahaan }}</td>
                        <td class="px-6 py-4">
                            <div class="flex text-amber-400">
                                @for($i = 0; $i < $testi->rating; $i++) ★ @endfor
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <button type="button" onclick="window.location.href='{{ route('admin.testimoni.edit', $testi) }}'" class="text-primary-600 hover:text-primary-800 text-xs font-medium">Edit</button>
                                <button type="button" onclick="confirmDelete('{{ route('admin.testimoni.destroy', $testi) }}', '{{ addslashes($testi->nama_client) }}')" class="text-red-600 hover:text-red-800 text-xs font-medium">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                            @if(request('search'))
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
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $testimonials->links() }}
        </div>
    </div>

    @include('admin.testimoni.delete')
@endsection
