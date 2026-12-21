<x-user-layout>

{{-- Header --}}
<header class="mb-6">
    <h1 class="text-xl font-bold text-on-surface">Form / Template Keuangan</h1>
    <p class="text-sm text-on-surface-variant mt-1">
        Kumpulan form dan template keuangan resmi Fakultas Ilmu Terapan.
    </p>
</header>

{{-- Search & count toolbar --}}
<div
    x-data="{
        search: '',
        get filtered() {
            const q = this.search.toLowerCase().trim();
            if (!q) return [];
            return [];
        }
    }"
    class="mb-6"
>
    <div class="flex items-center gap-4 flex-wrap">
        {{-- Search input --}}
        <div class="relative flex-1 min-w-[240px] max-w-xl">
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-xl pointer-events-none">search</span>
            <input
                id="template-search"
                type="text"
                x-model="search"
                @input="filterTemplates()"
                placeholder="Cari form, template, atau jenis file..."
                class="w-full h-11 rounded-xl border border-outline-variant bg-surface-container-lowest pl-11 pr-4 text-sm text-on-surface placeholder-on-surface-variant/50 focus:border-primary focus:ring-2 focus:ring-primary/15 outline-none transition"
            >
        </div>
        {{-- Count badge --}}
        <span id="result-count"
              class="text-sm text-on-surface-variant bg-surface-container-low px-3 py-1.5 rounded-full font-medium flex-shrink-0">
            {{ $templates->count() }} template
        </span>
    </div>
</div>

{{-- Template grid --}}
@if ($templates->isNotEmpty())
    <div id="template-grid" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach ($templates as $template)
            <div class="template-card bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all"
                 data-search="{{ strtolower($template->name) }} {{ strtolower($template->file_type_label) }}">
                <div class="flex items-center gap-4 px-5 py-4">
                    {{-- File type icon --}}
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0
                        @switch($template->file_type)
                            @case('word')  bg-blue-50  @break
                            @case('excel') bg-emerald-50 @break
                            @case('pdf')   bg-red-50   @break
                            @case('image') bg-violet-50 @break
                            @default bg-surface-container-low
                        @endswitch
                    ">
                        <span class="material-symbols-outlined text-3xl {{ $template->icon_color }}"
                              style="font-variation-settings: 'FILL' 1;">
                            {{ $template->icon }}
                        </span>
                    </div>

                    {{-- Name --}}
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-on-surface truncate">{{ $template->name }}</p>
                        <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded-full text-xs font-medium
                            @switch($template->file_type)
                                @case('word')  bg-blue-50 text-blue-700   @break
                                @case('excel') bg-emerald-50 text-emerald-700 @break
                                @case('pdf')   bg-red-50 text-red-600     @break
                                @case('image') bg-violet-50 text-violet-600 @break
                                @default bg-surface-container-low text-on-surface-variant
                            @endswitch
                        ">
                            {{ $template->file_type_label }}
                        </span>
                    </div>

                    {{-- Download button --}}
                    <a href="{{ route('user.templates.download', $template) }}"
                       title="Download {{ $template->name }}"
                       class="w-10 h-10 flex items-center justify-center rounded-xl text-on-surface-variant bg-surface-container-low hover:bg-primary/10 hover:text-primary transition-all flex-shrink-0">
                        <span class="material-symbols-outlined text-xl">download</span>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="flex flex-col items-center justify-center py-24 text-center">
        <span class="material-symbols-outlined text-5xl text-on-surface-variant opacity-30 mb-4">folder_open</span>
        <p class="text-sm text-on-surface-variant">Belum ada template yang tersedia.</p>
        <p class="text-xs text-on-surface-variant opacity-60 mt-1">Template akan ditambahkan oleh administrator.</p>
    </div>
@endif

{{-- Empty search state (hidden by default) --}}
<div id="no-results" class="hidden flex flex-col items-center justify-center py-20 text-center">
    <span class="material-symbols-outlined text-5xl text-on-surface-variant opacity-30 mb-4">search_off</span>
    <p class="text-sm text-on-surface-variant">Tidak ada template yang cocok.</p>
    <p class="text-xs text-on-surface-variant opacity-60 mt-1">Coba kata kunci yang berbeda.</p>
</div>

@push('scripts')
<script>
    (function () {
        const searchInput  = document.getElementById('template-search');
        const resultCount  = document.getElementById('result-count');
        const grid         = document.getElementById('template-grid');
        const noResults    = document.getElementById('no-results');
        const cards        = grid ? Array.from(grid.querySelectorAll('.template-card')) : [];
        const total        = cards.length;

        function filterTemplates() {
            const q = (searchInput?.value ?? '').trim().toLowerCase();
            let visible = 0;

            cards.forEach(function (card) {
                const haystack = card.dataset.search ?? '';
                const match    = !q || haystack.includes(q);
                card.classList.toggle('hidden', !match);
                if (match) { visible += 1; }
            });

            if (resultCount) {
                resultCount.textContent = visible + ' template';
            }
            if (noResults) {
                noResults.classList.toggle('hidden', visible > 0 || !q);
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterTemplates);
        }
    })();
</script>
@endpush

</x-user-layout>
