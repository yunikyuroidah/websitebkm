<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Diblokir</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=sora:400,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="admin-shell min-h-screen flex items-center justify-center font-sans p-4 relative overflow-hidden">

    <div class="absolute -top-12 -left-20 w-72 h-72 rounded-full bg-red-200/45 blur-3xl"></div>
    <div class="absolute top-20 -right-16 w-72 h-72 rounded-full bg-primary-300/20 blur-3xl"></div>

    <div class="text-center max-w-md bg-white/95 border border-white shadow-2xl rounded-3xl px-8 py-10 relative z-10">
        <div class="w-20 h-20 bg-red-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <h1 class="text-3xl font-bold text-red-600 mb-4">Akses Diblokir</h1>
        <p class="text-gray-600 mb-8">
            Anda telah melebihi batas percobaan login. Akses dari perangkat ini diblokir selama
            <strong>{{ $blockedLabel ?? (($blockedMinutes ?? 5) . ' menit') }}</strong>.
            @if(!empty($blockedUntil))
            <span class="block mt-2 text-sm text-gray-500">Coba lagi setelah {{ $blockedUntil->format('d M Y H:i') }}.</span>
            @endif
        </p>
        @if(($isLongBlock ?? false) === true)
            @php
                $ipValue = $ipAddress ?? '-';
                $unblockTemplate = "Pengajuan Buka Blokir Halaman Admin Website PT Berkah Karya Mansyur\nHarap Diisi!\nip addres: {$ipValue}\nNama:\nJabatan:\nAlasan buka blokir:";
                $resetTemplate = "Pengajuan Rese Password Admin Website PT Berkah Karya Mansyur\nHarap Diisi!\nNama:\nEmail:\nJabatan:\nAlasan reset password:\nPassword baru:";
            @endphp
            <div class="grid gap-3 mb-6">
                     <a href="{{ $dataCompany?->whatsappLink($unblockTemplate) ?? '#' }}" target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#25D366] text-white font-semibold shadow-lg hover:bg-[#1ebe57] transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M20.52 3.48A11.77 11.77 0 0012.04 0C5.4 0 .02 5.35 0 11.97c0 2.11.55 4.18 1.6 6.01L0 24l6.2-1.62a12.04 12.04 0 005.83 1.49h.01c6.63 0 12.01-5.35 12.03-11.97a11.84 11.84 0 00-3.55-8.42zM12.04 21.8h-.01a9.9 9.9 0 01-5.03-1.37l-.36-.21-3.68.96.98-3.58-.24-.37a9.78 9.78 0 01-1.53-5.26c.01-5.43 4.46-9.85 9.92-9.85a9.9 9.9 0 017 2.89 9.74 9.74 0 012.9 6.95c-.02 5.43-4.47 9.84-9.95 9.84zm5.44-7.43c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.66.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.24-.45-2.36-1.44-.87-.77-1.45-1.73-1.62-2.03-.17-.3-.02-.46.13-.61.14-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.08-.15-.66-1.6-.9-2.2-.24-.57-.48-.5-.66-.5h-.56c-.2 0-.52.07-.8.37s-1.05 1.03-1.05 2.5 1.07 2.9 1.22 3.1c.15.2 2.1 3.19 5.08 4.47.7.3 1.26.48 1.7.62.71.23 1.36.2 1.87.12.57-.08 1.75-.72 2-1.43.25-.71.25-1.32.17-1.43-.07-.11-.27-.18-.56-.33z"/>
                    </svg>
                    Pengaduan Buka Blokir
                </a>
                     <a href="{{ $dataCompany?->whatsappLink($resetTemplate) ?? '#' }}" target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#25D366] text-white font-semibold shadow-lg hover:bg-[#1ebe57] transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M20.52 3.48A11.77 11.77 0 0012.04 0C5.4 0 .02 5.35 0 11.97c0 2.11.55 4.18 1.6 6.01L0 24l6.2-1.62a12.04 12.04 0 005.83 1.49h.01c6.63 0 12.01-5.35 12.03-11.97a11.84 11.84 0 00-3.55-8.42zM12.04 21.8h-.01a9.9 9.9 0 01-5.03-1.37l-.36-.21-3.68.96.98-3.58-.24-.37a9.78 9.78 0 01-1.53-5.26c.01-5.43 4.46-9.85 9.92-9.85a9.9 9.9 0 017 2.89 9.74 9.74 0 012.9 6.95c-.02 5.43-4.47 9.84-9.95 9.84zm5.44-7.43c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.66.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.24-.45-2.36-1.44-.87-.77-1.45-1.73-1.62-2.03-.17-.3-.02-.46.13-.61.14-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.08-.15-.66-1.6-.9-2.2-.24-.57-.48-.5-.66-.5h-.56c-.2 0-.52.07-.8.37s-1.05 1.03-1.05 2.5 1.07 2.9 1.22 3.1c.15.2 2.1 3.19 5.08 4.47.7.3 1.26.48 1.7.62.71.23 1.36.2 1.87.12.57-.08 1.75-.72 2-1.43.25-.71.25-1.32.17-1.43-.07-.11-.27-.18-.56-.33z"/>
                    </svg>
                    Pengaduan Reset Password
                </a>
            </div>
        @endif
        <button type="button" onclick="window.location.href='https://ptberkahkaryamansyur.com'" class="inline-block px-6 py-3 admin-gradient-btn font-semibold rounded-xl transition shadow-lg">
            Kembali ke Website Public
        </button>
    </div>

</body>
</html>
