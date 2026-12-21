{{-- resources/views/components/user-layout.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'DocuFit') }}</title>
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
    <div class="flex items-center gap-2">
        <span class="text-headline-md font-bold text-primary">DocuFit</span>
    </div>
    <div class="flex items-center gap-4 md:gap-6">
        <button type="button" class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors cursor-pointer">notifications</button>
        <div class="flex items-center gap-3">
            <span class="text-label-md text-on-surface-variant hidden md:block">{{ auth()->user()->name }}</span>
            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary text-xs font-semibold">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </div>
</header>

{{-- Sidebar --}}
<aside class="fixed left-0 top-16 h-[calc(100vh-64px)] w-64 bg-surface-container-lowest border-r border-outline-variant z-40 hidden md:block" id="sidebar">
    <nav class="p-4 flex flex-col gap-2">
        <a href="{{ route('user.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg text-label-md transition-all {{ request()->routeIs('user.dashboard') ? 'text-primary bg-primary-container/10' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" style="font-variation-settings: {{ request()->routeIs('user.dashboard') ? "'FILL' 1" : "'FILL' 0" }};">dashboard</span>
            <span>Dashboard</span>
        </a>
        @php
            $isAgendaActive = request()->routeIs('user.agenda.*') && !request()->routeIs('user.agenda.completed');
            $isDocumentsActive = request()->routeIs('user.submissions.*', 'user.documents.*') && !request()->routeIs('user.documents.select-type', 'user.documents.create.*');
            $isUploadActive = request()->routeIs('user.agenda.completed', 'user.documents.select-type', 'user.documents.create.*');
        @endphp
        <a href="{{ route('user.agenda.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg text-label-md transition-all {{ $isAgendaActive ? 'text-primary bg-primary-container/10 font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" style="font-variation-settings: {{ $isAgendaActive ? "'FILL' 1" : "'FILL' 0" }};">event_note</span>
            <span>Agenda</span>
        </a>
        <a href="{{ route('user.documents.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg text-label-md transition-all {{ $isDocumentsActive ? 'text-primary bg-primary-container/10 font-semibold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" style="font-variation-settings: {{ $isDocumentsActive ? "'FILL' 1" : "'FILL' 0" }};">description</span>
            <span>Pertanggungan</span>
        </a>
        <a href="{{ route('user.monitoring.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg text-label-md transition-all {{ request()->routeIs('user.monitoring.*') ? 'text-primary bg-primary-container/10' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" style="font-variation-settings: {{ request()->routeIs('user.monitoring.*') ? "'FILL' 1" : "'FILL' 0" }};">monitoring</span>
            <span>Monitoring Dokumen</span>
        </a>
        <a href="{{ route('user.templates') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg text-label-md transition-all {{ request()->routeIs('user.templates') ? 'text-primary bg-primary-container/10' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" style="font-variation-settings: {{ request()->routeIs('user.templates') ? "'FILL' 1" : "'FILL' 0" }};">account_balance_wallet</span>
            <span>Form/Template Keuangan</span>
        </a>
        <a href="{{ route('user.guidelines.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg text-label-md transition-all {{ request()->routeIs('user.guidelines.*') ? 'text-primary bg-primary-container/10' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" style="font-variation-settings: {{ request()->routeIs('user.guidelines.*') ? "'FILL' 1" : "'FILL' 0" }};">menu_book</span>
            <span>Pedoman Pertanggungan</span>
        </a>
        <a href="{{ route('user.stages.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg text-label-md transition-all {{ request()->routeIs('user.stages.*') ? 'text-primary bg-primary-container/10' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" style="font-variation-settings: {{ request()->routeIs('user.stages.*') ? "'FILL' 1" : "'FILL' 0" }};">account_tree</span>
            <span>Alur Tahapan</span>
        </a>

        {{-- Divider --}}
        <div class="my-1 border-t border-outline-variant/30"></div>

        {{-- Upload Form Card Button --}}
        <a href="{{ route('user.agenda.completed') }}"
           class="group relative flex items-center gap-3 px-4 py-3 rounded-xl border border-primary transition-all overflow-hidden shadow-xs
                  {{ $isUploadActive ? 'bg-primary text-white' : 'bg-white text-primary hover:bg-primary/5' }}">
            <div class="relative flex items-center gap-3 w-full">
                <div class="p-1.5 rounded-lg flex-shrink-0 transition-colors {{ $isUploadActive ? 'bg-white/20 text-white' : 'bg-primary/10 text-primary group-hover:bg-primary/20' }}">
                    <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">upload_file</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[13.5px] font-semibold leading-tight {{ $isUploadActive ? 'text-white' : 'text-primary' }}">Ajukan Pertanggungan</p>
                </div>
            </div>
        </a>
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

{{-- Footer --}}
<footer class="w-full py-6 px-margin-mobile md:px-margin-desktop flex flex-col md:flex-row justify-between items-center ml-0 md:ml-64 bg-surface border-t border-outline-variant/20">
    <p class="text-body-sm text-on-surface-variant">&copy; {{ date('Y') }} DocuFit. All rights reserved.</p>
    <div class="flex gap-6 mt-4 md:mt-0">
        <a href="#" class="text-body-sm text-on-surface-variant hover:text-primary transition-opacity">Privacy Policy</a>
        <a href="#" class="text-body-sm text-on-surface-variant hover:text-primary transition-opacity">Terms of Service</a>
        <a href="#" class="text-body-sm text-on-surface-variant hover:text-primary transition-opacity">Compliance</a>
    </div>
</footer>

@stack('scripts')
</body>
</html>
