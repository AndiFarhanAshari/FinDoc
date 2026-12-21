<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — DocuFIT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: radial-gradient(circle at top right, #ecfdf5 0%, #f9fafb 40%, #f3f4f6 100%);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8">

<div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

    {{-- Kolom Kiri: Brand Identity --}}
    <section class="space-y-8">

        {{-- Logo FIT Telkom University --}}
        <div>
            <img
                src="{{ asset('images/logo_fit.png') }}"
                alt="Fakultas Ilmu Terapan — Telkom University"
                class="h-16 w-auto object-contain"
                onerror="this.style.display='none'"
            >
        </div>

        {{-- Teks Utama --}}
        <div class="space-y-4">
            <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-slate-900 leading-tight">
                Selamat Datang di <br>
                <span class="text-emerald-600">DocuFIT</span>
            </h1>
            <h2 class="text-xl font-medium text-slate-500 mt-4">
                Verifikasi Dokumen Keuangan Secara Realtime
            </h2>
            <p class="text-base text-slate-600 max-w-md leading-relaxed mt-4">
                Platform pengecekan dokumen keuangan yang dikelola langsung oleh layanan SDM dan Keuangan FIT Telkom University.
            </p>
        </div>

        {{-- Bagian Dari --}}
        <div class="flex items-center gap-3 text-sm font-medium text-slate-500">
            <span>Bagian Dari :</span>
            <img
                src="{{ asset('images/telu-logo.png') }}"
                alt="Telkom University"
                class="h-8 w-auto object-contain"
                onerror="this.style.display='none'"
            >
        </div>
    </section>

    {{-- Kolom Kanan: Login Card --}}
    <section class="flex justify-center lg:justify-end">
        <div class="bg-white p-10 md:p-12 rounded-2xl shadow-2xl shadow-slate-200/80 border border-slate-100 w-full max-w-md">

            <div class="mb-8 text-center">
                <h3 class="text-2xl font-bold text-slate-800">Masuk ke Akun</h3>
                <p class="text-slate-500 mt-2 text-sm">Masukkan kredensial Anda untuk mengakses portal</p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                    <div class="relative">
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="unit@user.com"
                            class="w-full px-4 py-3 pr-10 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 hover:border-emerald-400 transition-all @error('email') border-red-400 focus:ring-red-500/20 focus:border-red-500 @enderror"
                        >
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    @error('email')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                    </div>
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full px-4 py-3 pr-10 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 hover:border-emerald-400 transition-all @error('password') border-red-400 focus:ring-red-500/20 focus:border-red-500 @enderror"
                        >
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-300 hover:text-slate-500 transition-colors">
                            <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        class="h-4 w-4 rounded accent-emerald-600 border-slate-300"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <label for="remember" class="ml-2 text-sm text-slate-600">
                        Ingat saya selama 30 hari
                    </label>
                </div>

                {{-- Tombol Masuk --}}
                <button
                    type="submit"
                    class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-semibold text-sm rounded-lg shadow-lg shadow-emerald-600/30 transition-all duration-200 flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk Sekarang
                </button>
            </form>
        </div>
    </section>

</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>