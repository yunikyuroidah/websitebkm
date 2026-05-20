@extends('layouts.admin')
@section('page-title', 'Pendataan Booking')

@section('content')
    <div class="flex flex-col xl:flex-row items-start xl:items-center justify-between mb-6 gap-4">
        <p class="text-sm text-gray-500">Total: {{ $bookings->total() }} booking</p>
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3 w-full xl:w-auto">
            <form action="{{ route('admin.booking.index') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pelanggan..." class="px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 w-full lg:w-64">
                <button type="submit" class="px-4 py-2 admin-gradient-btn text-sm font-semibold rounded-lg transition">Cari</button>
                @if(request('search'))
                    <button type="button" onclick="window.location.href='{{ route('admin.booking.index') }}'" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300 transition">Reset</button>
                @endif
            </form>

            <form action="{{ route('admin.booking.report') }}" method="GET" target="_blank" class="flex items-center gap-2">
                <select id="report-month" class="px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Pilih Bulan Cetak</option>
                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06">Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>
                <select id="report-year" class="px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Pilih Tahun</option>
                    @for($year = now()->year + 3; $year >= now()->year - 5; $year--)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endfor
                </select>
                <input type="hidden" name="bulan" id="report-bulan-hidden" value="">
                <button id="btn-cetak-laporan" type="submit" disabled class="px-4 py-2 bg-gray-300 text-gray-500 text-sm font-semibold rounded-lg cursor-not-allowed transition">Cetak Laporan Bulanan</button>
            </form>

            <button type="button" onclick="window.location.href='{{ route('admin.booking.create') }}'" class="px-5 py-2.5 admin-gradient-btn text-sm font-semibold rounded-lg transition shadow text-center">+ Tambah Booking</button>
        </div>
    </div>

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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Perusahaan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Produk/Jasa</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Durasi</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">WhatsApp</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-gray-50 transition align-top">
                        <td class="px-6 py-4"><input type="checkbox" class="row-check rounded border-gray-300" value="{{ $booking->id }}" data-name="{{ $booking->nama }}"></td>
                        <td class="px-6 py-4 text-gray-500">{{ ($bookings->currentPage() - 1) * $bookings->perPage() + $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900">{{ $booking->nama }}</p>
                            <p class="text-xs text-gray-500 mt-1 max-w-xs truncate" title="{{ $booking->alamat }}">{{ $booking->alamat }}</p>
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ $booking->perusahaan ?: '-' }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $booking->nama_produk_jasa }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $booking->tanggal_booking->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $booking->durasi }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $booking->formatted_harga }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-2">
                                <span class="text-xs font-mono text-gray-600">{{ $booking->nomer_whatsapp }}</span>
                                <a href="{{ $booking->whatsapp_link }}" target="_blank" rel="noopener" title="Chat WhatsApp {{ $booking->nomer_whatsapp }}" aria-label="Chat WhatsApp {{ $booking->nomer_whatsapp }}" class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-emerald-100 text-emerald-600 hover:bg-emerald-600 hover:text-white transition">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M20.52 3.48A11.77 11.77 0 0012.04 0C5.4 0 .02 5.35 0 11.97c0 2.11.55 4.18 1.6 6.01L0 24l6.2-1.62a12.04 12.04 0 005.83 1.49h.01c6.63 0 12.01-5.35 12.03-11.97a11.84 11.84 0 00-3.55-8.42zM12.04 21.8h-.01a9.9 9.9 0 01-5.03-1.37l-.36-.21-3.68.96.98-3.58-.24-.37a9.78 9.78 0 01-1.53-5.26c.01-5.43 4.46-9.85 9.92-9.85a9.9 9.9 0 017 2.89 9.74 9.74 0 012.9 6.95c-.02 5.43-4.47 9.84-9.95 9.84zm5.44-7.43c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.66.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.24-.45-2.36-1.44-.87-.77-1.45-1.73-1.62-2.03-.17-.3-.02-.46.13-.61.14-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.08-.15-.66-1.6-.9-2.2-.24-.57-.48-.5-.66-.5h-.56c-.2 0-.52.07-.8.37s-1.05 1.03-1.05 2.5 1.07 2.9 1.22 3.1c.15.2 2.1 3.19 5.08 4.47.7.3 1.26.48 1.7.62.71.23 1.36.2 1.87.12.57-.08 1.75-.72 2-1.43.25-.71.25-1.32.17-1.43-.07-.11-.27-.18-.56-.33z"/>
                                    </svg>
                                </a>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <button type="button" onclick="window.location.href='{{ route('admin.booking.edit', $booking) }}'" class="text-primary-600 hover:text-primary-800 text-xs font-medium">Edit</button>
                                <button type="button" onclick="confirmDelete('{{ route('admin.booking.destroy', $booking) }}', '{{ addslashes($booking->nama) }}')" class="text-red-600 hover:text-red-800 text-xs font-medium">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-6 py-12 text-center text-gray-400">
                            @if(request('search'))
                                Data tidak ditemukan
                            @else
                                Belum ada data booking
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $bookings->links() }}
        </div>
    </div>

    @include('admin.booking.delete')
@endsection

@push('scripts')
<script>
    const reportMonth = document.getElementById('report-month');
    const reportYear = document.getElementById('report-year');
    const reportHidden = document.getElementById('report-bulan-hidden');
    const reportButton = document.getElementById('btn-cetak-laporan');

    function syncReportButtonState() {
        const month = reportMonth?.value || '';
        const year = reportYear?.value || '';
        const hasSelection = month !== '' && year !== '';

        if (reportHidden) {
            reportHidden.value = hasSelection ? `${year}-${month}` : '';
        }

        if (!reportButton) {
            return;
        }

        reportButton.disabled = !hasSelection;
        reportButton.classList.toggle('bg-gray-300', !hasSelection);
        reportButton.classList.toggle('text-gray-500', !hasSelection);
        reportButton.classList.toggle('cursor-not-allowed', !hasSelection);
        reportButton.classList.toggle('admin-gradient-btn', hasSelection);
        reportButton.classList.toggle('text-white', hasSelection);
    }

    reportMonth?.addEventListener('change', syncReportButtonState);
    reportYear?.addEventListener('change', syncReportButtonState);

    syncReportButtonState();
</script>
@endpush
