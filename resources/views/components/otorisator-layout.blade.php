{{-- resources/views/components/otorisator-layout.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ auth()->user()->positionTitle() }} — {{ config('app.name', 'DocuFit') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
    @stack('styles')
</head>
<body class="bg-background text-on-background overflow-x-hidden min-h-screen">

{{-- Top App Bar --}}
<header class="fixed top-0 left-0 w-full z-50 flex justify-between items-center h-16 px-4 md:px-margin-desktop backdrop-blur-xl bg-surface/80 shadow-sm border-b border-outline-variant/30">
    <div class="flex items-center gap-3">
        <span class="text-headline-md font-bold text-primary">DocuFit</span>
        <span class="text-xs bg-primary/10 text-primary px-2.5 py-0.5 rounded-full font-semibold tracking-wide border border-primary/20">Otorisator</span>
    </div>
    <div class="flex items-center gap-3">
        <div class="hidden md:block text-right">
            <p class="text-label-md font-semibold text-on-surface leading-tight">{{ auth()->user()->name }}</p>
        </div>
        <div class="w-9 h-9 rounded-full bg-primary/10 border border-primary/20 flex items-center justify-center text-primary text-sm font-bold">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
    </div>
</header>

{{-- Sidebar --}}
<aside class="fixed left-0 top-16 h-[calc(100vh-64px)] w-64 bg-surface-container-lowest border-r border-outline-variant z-40 hidden md:block">
    <nav class="p-4 flex flex-col gap-1.5">

        {{-- Dashboard --}}
        <a href="{{ route('otorisator.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-label-md transition-all {{ request()->routeIs('otorisator.dashboard') ? 'text-primary bg-primary-container/10 font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" style="font-variation-settings: {{ request()->routeIs('otorisator.dashboard') ? "'FILL' 1" : "'FILL' 0" }};">dashboard</span>
            <span>Dashboard</span>
        </a>

        {{-- Pengajuan Dokumen (hanya untuk kaur & wadek2) --}}
        @unless (auth()->user()->isKaprodiD3si())
        <a href="{{ route('otorisator.submissions.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-label-md transition-all {{ request()->routeIs('otorisator.submissions.*') ? 'text-primary bg-primary-container/10 font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" style="font-variation-settings: {{ request()->routeIs('otorisator.submissions.*') ? "'FILL' 1" : "'FILL' 0" }};">folder_managed</span>
            <span>Pengajuan Dokumen</span>
        </a>
        @endunless

        {{-- Agenda Kegiatan (hanya untuk kaprodi_d3si) --}}
        @if (auth()->user()->isKaprodiD3si())
        <a href="{{ route('otorisator.agenda.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-label-md transition-all {{ request()->routeIs('otorisator.agenda.*') ? 'text-primary bg-primary-container/10 font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" style="font-variation-settings: {{ request()->routeIs('otorisator.agenda.*') ? "'FILL' 1" : "'FILL' 0" }};">event_note</span>
            <span>Agenda Kegiatan</span>
        </a>
        @endif

        {{-- Riwayat (hanya untuk kaur & wadek2) --}}
        @unless (auth()->user()->isKaprodiD3si())
        <a href="{{ route('otorisator.history') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-label-md transition-all {{ request()->routeIs('otorisator.history') ? 'text-primary bg-primary-container/10 font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" style="font-variation-settings: {{ request()->routeIs('otorisator.history') ? "'FILL' 1" : "'FILL' 0" }};">history</span>
            <span>Riwayat</span>
        </a>
        @endunless

    </nav>

    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-outline-variant/30">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-xs text-on-surface-variant hover:text-error hover:bg-error-container/30 rounded-lg transition">
                <span class="material-symbols-outlined text-base">logout</span>
                Keluar
            </button>
        </form>
    </div>
</aside>

{{-- Main Content --}}
<main class="pt-24 pb-16 px-margin-mobile md:px-margin-desktop md:ml-64 min-h-screen">
    <div class="max-w-container-max mx-auto">
        {{ $slot }}
    </div>
</main>

{{-- Toast --}}
<div id="toast" class="hidden fixed bottom-6 right-6 z-50 bg-on-surface text-surface text-sm px-4 py-3 rounded-xl shadow-lg"></div>

{{-- Footer --}}
<footer class="w-full py-5 px-margin-mobile md:px-margin-desktop flex justify-between items-center md:ml-64 bg-surface border-t border-outline-variant/20">
    <p class="text-body-sm text-on-surface-variant">&copy; {{ date('Y') }} DocuFit — {{ auth()->user()->positionTitle() }}</p>
</footer>

@stack('scripts')
</body>
</html>
