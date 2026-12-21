<x-user-layout>

<header class="mb-6">
    <h1 class="text-xl font-bold text-on-surface">Alur Tahapan Pertanggungan</h1>
    <p class="text-sm text-on-surface-variant mt-1">
        Deskripsi alur tahapan proses pertanggungan dokumen keuangan dari tahapan verifikasi hingga pencairan selesai.
    </p>
</header>

<div class="max-w-7xl mx-auto pb-6">

    {{-- Responsive Vertical Timeline (Left-Right Alternating on Desktop) --}}
    <div class="relative px-2 md:px-0 my-6">

        <div class="space-y-8 md:space-y-12 relative">

            {{-- Tahap 1 (Desktop: Left) --}}
            <div class="relative flex flex-col md:flex-row items-start md:items-center group">
                {{-- Connecting Line to Next Stage --}}
                <div class="absolute left-6 md:left-1/2 top-6 md:top-1/2 h-[calc(100%+2rem)] md:h-[calc(100%+3rem)] w-1 -translate-x-1/2 bg-gradient-to-b from-emerald-600 to-emerald-500 z-0 pointer-events-none"></div>

                {{-- Icon Node --}}
                <div class="absolute left-0 md:left-1/2 top-0 md:top-1/2 -translate-y-0 md:-translate-y-1/2 md:-translate-x-1/2 flex items-center justify-center w-12 h-12 rounded-full bg-emerald-700 text-white border-4 border-white shadow-md z-20 transition-all duration-300 group-hover:scale-110 group-hover:bg-emerald-800">
                    <span class="material-symbols-outlined text-xl">description</span>
                </div>

                {{-- Left Side Content --}}
                <div class="ml-16 md:ml-0 md:w-[45%] md:mr-auto">
                    <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-2xl p-5 md:p-6 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 relative group-hover:border-emerald-300">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100/80 text-emerald-800 border border-emerald-200">
                                Tahap 01
                            </span>
                            <span class="text-xs text-on-surface-variant/70 font-medium">Langkah Awal</span>
                        </div>
                        <h3 class="text-lg font-bold text-on-surface mb-2">Verifikasi Berkas</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Pengecekan kelengkapan berkas dokumen pertanggungan dan scan seluruh dokumen serta input dokumen pertanggungan ke aplikasi keuangan pusat Tel-U.
                        </p>
                    </div>
                </div>

                {{-- Right Empty Spacer for Desktop --}}
                <div class="hidden md:block md:w-[45%]"></div>
            </div>

            {{-- Tahap 2 (Desktop: Right) --}}
            <div class="relative flex flex-col md:flex-row items-start md:items-center group">
                {{-- Connecting Line to Next Stage --}}
                <div class="absolute left-6 md:left-1/2 top-6 md:top-1/2 h-[calc(100%+2rem)] md:h-[calc(100%+3rem)] w-1 -translate-x-1/2 bg-gradient-to-b from-emerald-500 to-emerald-400 z-0 pointer-events-none"></div>

                {{-- Icon Node --}}
                <div class="absolute left-0 md:left-1/2 top-0 md:top-1/2 -translate-y-0 md:-translate-y-1/2 md:-translate-x-1/2 flex items-center justify-center w-12 h-12 rounded-full bg-emerald-700 text-white border-4 border-white shadow-md z-20 transition-all duration-300 group-hover:scale-110 group-hover:bg-emerald-800">
                    <span class="material-symbols-outlined text-xl">draw</span>
                </div>

                {{-- Left Empty Spacer for Desktop --}}
                <div class="hidden md:block md:w-[45%]"></div>

                {{-- Right Side Content --}}
                <div class="ml-16 md:ml-0 md:w-[45%] md:ml-auto">
                    <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-2xl p-5 md:p-6 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 relative group-hover:border-emerald-300">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100/80 text-emerald-800 border border-emerald-200">
                                Tahap 02
                            </span>
                            <span class="text-xs text-on-surface-variant/70 font-medium">Persetujuan</span>
                        </div>
                        <h3 class="text-lg font-bold text-on-surface mb-2">Pengesahan Tanda Tangan</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Pengesahan tanda tangan dokumen pertanggungan ke KaUr Keuangan &amp; SDM FIT dan Wakil Dekan II.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tahap 3 (Desktop: Left) --}}
            <div class="relative flex flex-col md:flex-row items-start md:items-center group">
                {{-- Connecting Line to Next Stage --}}
                <div class="absolute left-6 md:left-1/2 top-6 md:top-1/2 h-[calc(100%+2rem)] md:h-[calc(100%+3rem)] w-1 -translate-x-1/2 bg-gradient-to-b from-emerald-400 to-teal-500 z-0 pointer-events-none"></div>

                {{-- Icon Node --}}
                <div class="absolute left-0 md:left-1/2 top-0 md:top-1/2 -translate-y-0 md:-translate-y-1/2 md:-translate-x-1/2 flex items-center justify-center w-12 h-12 rounded-full bg-emerald-700 text-white border-4 border-white shadow-md z-20 transition-all duration-300 group-hover:scale-110 group-hover:bg-emerald-800">
                    <span class="material-symbols-outlined text-xl">send</span>
                </div>

                {{-- Left Side Content --}}
                <div class="ml-16 md:ml-0 md:w-[45%] md:mr-auto">
                    <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-2xl p-5 md:p-6 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 relative group-hover:border-emerald-300">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100/80 text-emerald-800 border border-emerald-200">
                                Tahap 03
                            </span>
                            <span class="text-xs text-on-surface-variant/70 font-medium">Pengiriman</span>
                        </div>
                        <h3 class="text-lg font-bold text-on-surface mb-2">Posisi Keuangan Tel-U</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Dokumen pertanggungan yang telah lengkap dikirimkan ke bagian Keuangan Pusat.
                        </p>
                    </div>
                </div>

                {{-- Right Empty Spacer for Desktop --}}
                <div class="hidden md:block md:w-[45%]"></div>
            </div>

            {{-- Tahap 4 (Desktop: Right) --}}
            <div class="relative flex flex-col md:flex-row items-start md:items-center group">
                {{-- Connecting Line to Next Stage --}}
                <div class="absolute left-6 md:left-1/2 top-6 md:top-1/2 h-[calc(100%+2rem)] md:h-[calc(100%+3rem)] w-1 -translate-x-1/2 bg-gradient-to-b from-teal-500 to-teal-600 z-0 pointer-events-none"></div>

                {{-- Icon Node --}}
                <div class="absolute left-0 md:left-1/2 top-0 md:top-1/2 -translate-y-0 md:-translate-y-1/2 md:-translate-x-1/2 flex items-center justify-center w-12 h-12 rounded-full bg-emerald-700 text-white border-4 border-white shadow-md z-20 transition-all duration-300 group-hover:scale-110 group-hover:bg-emerald-800">
                    <span class="material-symbols-outlined text-xl">account_balance</span>
                </div>

                {{-- Left Empty Spacer for Desktop --}}
                <div class="hidden md:block md:w-[45%]"></div>

                {{-- Right Side Content --}}
                <div class="ml-16 md:ml-0 md:w-[45%] md:ml-auto">
                    <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-2xl p-5 md:p-6 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 relative group-hover:border-emerald-300">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100/80 text-emerald-800 border border-emerald-200">
                                Tahap 04
                            </span>
                            <span class="text-xs text-on-surface-variant/70 font-medium">Pemeriksaan Pusat</span>
                        </div>
                        <h3 class="text-lg font-bold text-on-surface mb-2">Verifikasi Keuangan Pusat</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Keuangan Pusat melakukan verifikasi terhadap dokumen pertanggungan. Apabila dokumen telah sesuai, proses pencairan dana akan dilakukan ke nomor rekening yang tercantum pada dokumen pertanggungan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tahap 5 (Desktop: Left - Selesai) --}}
            <div class="relative flex flex-col md:flex-row items-start md:items-center group">
                {{-- Icon Node --}}
                <div class="absolute left-0 md:left-1/2 top-0 md:top-1/2 -translate-y-0 md:-translate-y-1/2 md:-translate-x-1/2 flex items-center justify-center w-12 h-12 rounded-full bg-teal-600 text-white border-4 border-white shadow-lg ring-2 ring-teal-400/50 z-20 transition-all duration-300 group-hover:scale-110 group-hover:bg-teal-700">
                    <span class="material-symbols-outlined text-xl">task_alt</span>
                </div>

                {{-- Left Side Content --}}
                <div class="ml-16 md:ml-0 md:w-[45%] md:mr-auto">
                    <div class="bg-surface-container-lowest border border-teal-200 rounded-2xl p-5 md:p-6 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 relative group-hover:border-teal-400 bg-gradient-to-br from-teal-50/30 to-surface-container-lowest">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-100 text-teal-800 border border-teal-300">
                                Tahap 05 • Final
                            </span>
                            <span class="text-xs text-teal-700 font-semibold flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">verified</span> Selesai
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-teal-950 mb-2">Selesai &amp; Pencairan</h3>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Dana pertanggungan telah ditransfer ke rekening penerima, dan setiap dokumen pertanggungan akan memperoleh nomor agenda sebagai bukti proses administrasi telah selesai.
                        </p>
                    </div>
                </div>

                {{-- Right Empty Spacer for Desktop --}}
                <div class="hidden md:block md:w-[45%]"></div>
            </div>

        </div>

    </div>

    {{-- Bottom Information Cards Section --}}
    <div class="mt-14 grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Estimasi Waktu Card --}}
        <div class="bg-surface-container-lowest border border-amber-200/90 rounded-2xl p-6 shadow-sm flex items-start gap-4 relative overflow-hidden hover:shadow-md transition-shadow">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-amber-500"></div>
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                <span class="material-symbols-outlined text-2xl">schedule</span>
            </div>
            <div class="space-y-1 flex-1">
                <div class="flex items-center justify-between">
                    <h4 class="text-base font-bold text-on-surface">Estimasi Waktu</h4>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">SLA 3–5 Hari</span>
                </div>
                <p class="text-sm text-on-surface-variant leading-relaxed pt-1">
                    Rata-rata pemrosesan pertanggungan memakan waktu 3 sampai 5 hari kerja, tergantung pada kelengkapan dan keabsahan berkas yang diajukan.
                </p>
            </div>
        </div>

        {{-- Bantuan & Kontak Card --}}
        <div class="bg-surface-container-lowest border border-emerald-200/90 rounded-2xl p-6 shadow-sm flex items-start gap-4 relative overflow-hidden hover:shadow-md transition-shadow">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-600"></div>
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                <span class="material-symbols-outlined text-2xl">support_agent</span>
            </div>
            <div class="space-y-2 flex-1">
                <h4 class="text-base font-bold text-on-surface">Bantuan &amp; Layanan SDM FIT</h4>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Jika mengalami kendala atau pertanyaan seputar berkas pertanggungan, Anda dapat mengunjungi layanan kami:
                </p>
                <div class="flex flex-wrap gap-2 pt-1">
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200/70">
                        <span class="material-symbols-outlined text-sm">location_on</span>
                        Gedung Selaru Tel-U, Lt. 3
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200/70">
                        <span class="material-symbols-outlined text-sm">access_time</span>
                        Senin – Jumat, 08.00 – 16.30
                    </span>
                </div>
            </div>
        </div>

    </div>

</div>

</x-user-layout>
