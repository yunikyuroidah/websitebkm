@extends('layouts.admin')
@section('page-title', 'Kelola FAQ')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <p class="text-sm text-gray-500">Total: {{ $faqs->total() }} FAQ</p>
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.faq.index') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pertanyaan..." class="px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                <button type="submit" class="px-4 py-2 admin-gradient-btn text-sm font-semibold rounded-lg transition">Cari</button>
                @if(request('search'))
                    <button type="button" onclick="window.location.href='{{ route('admin.faq.index') }}'" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300 transition">Reset</button>
                @endif
            </form>
            <button type="button" onclick="window.location.href='{{ route('admin.faq.create') }}'" class="px-5 py-2.5 admin-gradient-btn text-sm font-semibold rounded-lg transition shadow">+ Tambah FAQ</button>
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Urutan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pertanyaan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($faqs as $faq)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4"><input type="checkbox" class="row-check rounded border-gray-300" value="{{ $faq->id }}" data-name="{{ Str::limit($faq->pertanyaan, 40) }}"></td>
                        <td class="px-6 py-4 text-gray-500 font-mono">{{ $faq->urutan }}</td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900">{{ $faq->pertanyaan }}</p>
                            <p class="text-gray-400 text-xs mt-1 max-w-lg truncate">{{ $faq->jawaban }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <button type="button" onclick="window.location.href='{{ route('admin.faq.edit', $faq) }}'" class="text-primary-600 hover:text-primary-800 text-xs font-medium">Edit</button>
                                <button type="button" onclick="confirmDelete('{{ route('admin.faq.destroy', $faq) }}', '{{ addslashes($faq->pertanyaan) }}')" class="text-red-600 hover:text-red-800 text-xs font-medium">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-400">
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
            {{ $faqs->links() }}
        </div>
    </div>

    @include('admin.faq.delete')
@endsection
