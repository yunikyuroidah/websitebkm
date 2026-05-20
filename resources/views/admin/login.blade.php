<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - PT Berkah Karya Mansyur</title>
    <link rel="icon" href="{{ asset('img/logo_pt_bkm.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=sora:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="admin-shell min-h-screen flex items-center justify-center font-sans p-4 relative overflow-hidden">

    <div class="absolute -top-12 -left-20 w-72 h-72 rounded-full bg-accent-yellow/20 blur-3xl"></div>
    <div class="absolute top-10 -right-16 w-80 h-80 rounded-full bg-primary-400/20 blur-3xl"></div>
    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[40rem] h-40 bg-primary-900/10 blur-3xl"></div>

    <div class="w-full max-w-md relative z-10">
        <div class="bg-white/95 rounded-3xl shadow-2xl p-10 border border-white backdrop-blur-sm">
            <div class="text-center mb-8">
                <div class="inline-flex p-3 rounded-2xl bg-primary-50 border border-primary-100 mb-4">
                    <img src="{{ asset('img/logo_pt_bkm.png') }}" alt="Logo" class="h-14 w-auto mx-auto">
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Admin Panel</h1>
                <p class="text-gray-500 text-sm mt-1">PT Berkah Karya Mansyur</p>
            </div>

            @if($errors->has('login'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    {{ $errors->first('login') }}
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="role_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Role</label>
                    <select id="role_id" name="role_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm bg-white">
                    <option value="" disabled selected>-- Pilih Role --</option>
                            @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                    </select>
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm">
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                            <svg id="eye-open" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg id="eye-closed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="w-full px-6 py-3.5 admin-gradient-btn font-semibold rounded-xl transition shadow-lg text-sm">
                    Masuk
                </button>
            </form>
        </div>

        <div class="text-center mt-6">
            <button type="button" onclick="window.location.href='{{ rtrim(config('app.url'), '/') }}'" class="text-primary-700 hover:text-primary-900 text-sm transition font-medium">← Kembali ke Website</button>
        </div>
    </div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const eyeOpen = document.getElementById('eye-open');
    const eyeClosed = document.getElementById('eye-closed');
    if (input.type === 'password') {
        input.type = 'text';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    } else {
        input.type = 'password';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    }
}
</script>
</body>
</html>
