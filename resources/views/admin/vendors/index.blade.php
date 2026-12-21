<x-admin-layout>

{{-- Header --}}
<header class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-on-surface">Katalog Vendor</h1>
        <p class="text-sm text-on-surface-variant mt-1">Kelola daftar vendor dan kerjasama perusahaan.</p>
    </div>
    <button
        id="btn-add-vendor"
        type="button"
        x-data
        @click="$dispatch('open-vendor-modal', { mode: 'create' })"
        class="flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary text-sm font-semibold rounded-xl shadow hover:bg-primary/90 transition-colors self-start sm:self-auto"
    >
        <span class="material-symbols-outlined text-base">add</span>
        Tambah Vendor
    </button>
</header>

{{-- Flash messages --}}
@if (session('success'))
    <div class="mb-5 flex items-center gap-3 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl">
        <span class="material-symbols-outlined text-base">check_circle</span>
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 px-4 py-3 bg-error/5 border border-error/20 rounded-xl text-sm text-error">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Search & Total Count Bar --}}
<form method="GET" action="{{ route('admin.vendors.index') }}" class="mb-6 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
    <div class="flex items-center gap-2 w-full sm:w-96">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama vendor, bank, atau no. rekening..."
                class="w-full pl-9 pr-4 py-2 bg-surface-container-lowest border border-outline-variant rounded-xl text-sm text-on-surface placeholder-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
            >
        </div>
        @if (request('search'))
            <a href="{{ route('admin.vendors.index') }}"
               class="px-3 py-2 text-xs font-medium text-on-surface-variant hover:text-error border border-outline-variant rounded-xl transition-colors">
                Reset
            </a>
        @endif
    </div>
</form>

{{-- Vendor Badge Cards Grid --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" x-data>
    @forelse ($vendors as $vendor)
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-4 shadow-sm hover:border-primary/40 hover:shadow-md transition-all flex flex-col justify-between gap-3">
            {{-- Top Row: Icon, Name, Actions --}}
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">storefront</span>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-on-surface truncate" title="{{ $vendor->name }}">{{ $vendor->name }}</h3>
                        <p class="text-[11px] text-on-surface-variant">Ditambahkan {{ $vendor->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-1 flex-shrink-0">
                    {{-- Edit --}}
                    <button
                        type="button"
                        title="Edit Vendor"
                        @click="$dispatch('open-vendor-modal', {
                            mode: 'edit',
                            id: {{ $vendor->id }},
                            name: {{ Js::from($vendor->name) }},
                            bank_name: {{ Js::from($vendor->bank_name) }},
                            account_number: {{ Js::from($vendor->account_number) }}
                        })"
                        class="w-8 h-8 flex items-center justify-center rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition"
                    >
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                    </button>

                    {{-- Delete --}}
                    <form method="POST" action="{{ route('admin.vendors.destroy', $vendor) }}"
                          onsubmit="return confirm('Hapus vendor {{ addslashes($vendor->name) }}?')">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            title="Hapus Vendor"
                            class="w-8 h-8 flex items-center justify-center rounded-lg text-on-surface-variant hover:bg-error/10 hover:text-error transition"
                        >
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Bottom Badges: Bank & Account Number --}}
            <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-outline-variant/30">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-primary/10 text-primary text-xs font-semibold">
                    <span class="material-symbols-outlined text-[14px]">account_balance</span>
                    {{ $vendor->bank_name }}
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-on-surface text-xs font-mono font-medium border border-outline-variant/50">
                    <span class="material-symbols-outlined text-[14px] text-on-surface-variant">credit_card</span>
                    {{ $vendor->account_number }}
                </span>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-surface-container-lowest border border-dashed border-outline-variant rounded-2xl py-16 px-6 text-center">
            <span class="material-symbols-outlined text-5xl text-on-surface-variant/30 mb-3 block">storefront</span>
            <p class="text-sm font-semibold text-on-surface mb-1">
                @if (request('search'))
                    Tidak ada vendor yang sesuai dengan pencarian "{{ request('search') }}"
                @else
                    Belum ada data vendor
                @endif
            </p>
            <p class="text-xs text-on-surface-variant mb-4">
                @if (request('search'))
                    Coba kata kunci lain atau reset pencarian.
                @else
                    Tambahkan vendor beserta informasi bank dan nomor rekeningnya.
                @endif
            </p>
            @if (!request('search'))
                <button
                    type="button"
                    @click="$dispatch('open-vendor-modal', { mode: 'create' })"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-primary/90 transition"
                >
                    <span class="material-symbols-outlined text-base">add</span>
                    Tambah Vendor Pertama
                </button>
            @endif
        </div>
    @endforelse
</div>

{{-- Modal Create / Edit Vendor --}}
<div
    x-data="{
        open: false,
        mode: 'create',
        vendorId: null,
        name: '',
        bank_name: '',
        account_number: '',
        openModal(detail) {
            this.mode = detail.mode || 'create';
            this.vendorId = detail.id || null;
            this.name = detail.name || '';
            this.bank_name = detail.bank_name || '';
            this.account_number = detail.account_number || '';
            this.open = true;
        },
        get formAction() {
            return this.mode === 'edit'
                ? '{{ url('/admin/vendors') }}/' + this.vendorId
                : '{{ route('admin.vendors.store') }}';
        }
    }"
    @open-vendor-modal.window="openModal($event.detail)"
    @keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs"
>
    <div
        @click.outside="open = false"
        class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-xl overflow-hidden"
    >
        <div class="px-6 py-4 border-b border-outline-variant/40 flex items-center justify-between">
            <h2 class="text-base font-bold text-on-surface" x-text="mode === 'edit' ? 'Edit Vendor' : 'Tambah Vendor Baru'"></h2>
            <button type="button" @click="open = false" class="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-xl">close</span>
            </button>
        </div>

        <form method="POST" :action="formAction" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" value="PUT" :disabled="mode !== 'edit'">

            <div>
                <label for="vendor_name" class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wide mb-1.5">
                    Nama Vendor <span class="text-error">*</span>
                </label>
                <input
                    id="vendor_name"
                    type="text"
                    name="name"
                    x-model="name"
                    required
                    placeholder="Contoh: PT Maju Jaya Sejahtera"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant bg-surface text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                >
            </div>

            <div>
                <label for="vendor_bank" class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wide mb-1.5">
                    Bank <span class="text-error">*</span>
                </label>
                <input
                    id="vendor_bank"
                    type="text"
                    name="bank_name"
                    x-model="bank_name"
                    required
                    placeholder="Contoh: Mandiri / BCA / BNI"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant bg-surface text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                >
            </div>

            <div>
                <label for="vendor_account" class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wide mb-1.5">
                    Nomor Rekening <span class="text-error">*</span>
                </label>
                <input
                    id="vendor_account"
                    type="text"
                    name="account_number"
                    x-model="account_number"
                    required
                    placeholder="Contoh: 1234567890"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant bg-surface text-sm font-mono text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                >
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button
                    type="button"
                    @click="open = false"
                    class="px-4 py-2 text-sm font-medium text-on-surface-variant border border-outline-variant rounded-xl hover:bg-surface-container-low transition"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-5 py-2 text-sm font-semibold bg-primary text-on-primary rounded-xl hover:bg-primary/90 transition shadow-sm"
                    x-text="mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Vendor'"
                ></button>
            </div>
        </form>
    </div>
</div>

</x-admin-layout>
