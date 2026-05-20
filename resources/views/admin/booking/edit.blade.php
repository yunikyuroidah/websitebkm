@extends('layouts.admin')
@section('page-title', 'Edit Booking')

@section('content')
<div class="max-w-3xl">
    <button type="button" onclick="window.location.href='{{ route('admin.booking.index') }}'" class="text-primary-600 hover:text-primary-700 text-sm font-medium mb-6 inline-block">← Kembali</button>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('admin.booking.update', $booking) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama *</label>
                <input type="text" name="nama" value="{{ old('nama', $booking->nama) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Perusahaan</label>
                <input type="text" name="perusahaan" value="{{ old('perusahaan', $booking->perusahaan) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat *</label>
                <textarea name="alamat" rows="3" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm resize-none">{{ old('alamat', $booking->alamat) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Booking *</label>
                    <input type="date" name="tanggal_booking" value="{{ old('tanggal_booking', $booking->tanggal_booking?->format('Y-m-d')) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Durasi *</label>
                    <input type="text" name="durasi" value="{{ old('durasi', $booking->durasi) }}" placeholder="Contoh: 3 hari" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk/Jasa *</label>
                <input type="text" name="nama_produk_jasa" value="{{ old('nama_produk_jasa', $booking->nama_produk_jasa) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp) *</label>
                    <input type="number" name="harga" value="{{ old('harga', (int) $booking->harga) }}" min="0" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor WhatsApp *</label>
                    <input id="nomer_whatsapp" type="text" name="nomer_whatsapp" value="{{ old('nomer_whatsapp', $booking->nomer_whatsapp) }}" inputmode="numeric" autocomplete="off" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm" placeholder="+6281234567890">
                    <p class="text-xs text-gray-500 mt-1">Harus diawali +62 dan diikuti angka.</p>
                </div>
            </div>

            <button type="submit" class="px-6 py-3 admin-gradient-btn font-semibold rounded-xl transition shadow text-sm">Perbarui</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const waInput = document.getElementById('nomer_whatsapp');

    function normalizeWaInput() {
        if (!waInput) return;

        const onlyAllowed = waInput.value.replace(/[^\d+]/g, '');
        const withoutPlus = onlyAllowed.replace(/\+/g, '');
        const normalizedDigits = withoutPlus.startsWith('62') ? withoutPlus.slice(2) : withoutPlus.replace(/^0+/, '');

        waInput.value = '+62' + normalizedDigits;
    }

    waInput?.addEventListener('input', normalizeWaInput);
    waInput?.addEventListener('focus', normalizeWaInput);
    normalizeWaInput();
</script>
@endpush
