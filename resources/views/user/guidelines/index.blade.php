<x-user-layout>

{{-- Header Section --}}
<header class="mb-6">
    <h1 class="text-xl font-semibold text-on-surface mb-1">Pedoman Pertanggungan Kuitansi</h1>
    <p class="text-sm text-on-surface-variant">Panduan dan syarat kelengkapan pertanggungan kuitansi keuangan.</p>
</header>

<div class="w-full pb-8">

    {{-- Syarat Umum --}}
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden mb-8 shadow-sm">
        <div class="h-1.5 bg-gradient-to-r from-emerald-500 to-emerald-600"></div>
        <div class="p-6">
            <div class="flex items-center gap-3.5 mb-4">
                <div class="w-11 h-11 rounded-xl bg-emerald-100/80 flex items-center justify-center flex-shrink-0 text-emerald-600">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                </div>
                <span class="text-lg md:text-lg font-bold text-on-surface">Syarat Umum Pertanggungan Kuitansi</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4">
                <div class="bg-emerald-50/60 border border-emerald-200/80 rounded-xl p-3.5 flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                    <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </span>
                    <span>Kuitansi ditandatangani penjual, dibubuhi stempel toko/perusahaan dan nama penjual. Jika tidak ada stempel, lampirkan fotokopi KTP penjual.</span>
                </div>
                <div class="bg-emerald-50/60 border border-emerald-200/80 rounded-xl p-3.5 flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                    <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </span>
                    <span>Kuitansi dilampiri struk/nota/bon pembayaran.</span>
                </div>
                <div class="bg-emerald-50/60 border border-emerald-200/80 rounded-xl p-3.5 flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                    <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </span>
                    <span>Kuitansi diketik dan ditulis dengan rapi dan jelas.</span>
                </div>
                <div class="bg-emerald-50/60 border border-emerald-200/80 rounded-xl p-3.5 flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                    <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </span>
                    <span>Nilai nominal huruf dan angka harus sama dan benar, tidak boleh di-tipex, dicoret maupun ditindas ulang.</span>
                </div>
            </div>

            <div class="bg-amber-50 border border-amber-200/90 rounded-xl p-3.5 flex items-center gap-2.5 mt-4 text-amber-900 font-semibold text-sm">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <p>Kuitansi Bermaterai untuk Nominal Transaksi &ge; Rp 5.000.000,-</p>
            </div>
        </div>
    </div>

    {{-- Judul Section --}}
    <div class="mb-4 mt-8 flex items-center gap-2">
        <h2 class="text-lg font-semibold text-on-surface">Pertanggungan Kuitansi</h2>
        <div class="h-5 w-0.5 bg-emerald-500 rounded-full"></div>
    </div>

    {{-- Grid 2 Kolom --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        {{-- Honor Dosen LB --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col h-full">
            <div class="h-1.5 bg-blue-500"></div>
            <div class="p-5 flex-1 flex flex-col">
                <div class="flex items-center gap-3 pb-3 border-b border-surface-variant mb-4">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0 text-blue-600">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                        </svg>
                    </div>
                    <span class="text-base font-bold text-on-surface">Honor Dosen LB</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Honor Pengajaran dosen LB yang absah dan digenerate langsung dari Igracias (dikenakan PPh 21) Per Prodi</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Hadir Pengajaran (Dari Igracias)</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Transfer Per Bank</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Honor Koreksi Dosen LB --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col h-full">
            <div class="h-1.5 bg-purple-500"></div>
            <div class="p-5 flex-1 flex flex-col">
                <div class="flex items-center gap-3 pb-3 border-b border-surface-variant mb-4">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center flex-shrink-0 text-purple-600">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                    </div>
                    <span class="text-base font-bold text-on-surface">Honor Koreksi Dosen LB</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar rekap honor yang absah (dikenakan PPh 23) Per Prodi</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Berita Acara Pengambilan Berkas Ujian</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Berita Acara Online Penginputan Nilai</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Nilai Mahasiswa (Dari Igracias)</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Honor Pembimbing & Penguji PA --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col h-full">
            <div class="h-1.5 bg-orange-500"></div>
            <div class="p-5 flex-1 flex flex-col">
                <div class="flex items-center gap-3 pb-3 border-b border-surface-variant mb-4">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center flex-shrink-0 text-orange-600">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="6"/>
                            <path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/>
                        </svg>
                    </div>
                    <span class="text-base font-bold text-on-surface">Honor Pembimbing &amp; Penguji PA</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Honor yang telah absah (dikenakan PPh 21)</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Jadwal Sidang</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Berita Acara Sidang</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>NPWP</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Surat Tugas Sebagai Dosen Penguji</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>SK Sebagai Dosen Pembimbing</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Honor Rapat Koordinasi --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col h-full">
            <div class="h-1.5 bg-teal-500"></div>
            <div class="p-5 flex-1 flex flex-col">
                <div class="flex items-center gap-3 pb-3 border-b border-surface-variant mb-4">
                    <div class="w-10 h-10 rounded-xl bg-teal-100 flex items-center justify-center flex-shrink-0 text-teal-600">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    </div>
                    <span class="text-base font-bold text-on-surface">Honor Rapat Koordinasi</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Undangan Rapat Pengampuan</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Hadir Rapat Pengampuan</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar honor yang absah (dikenakan pasal PPh 21) dan Penggantian Transport (Apabila Onsite)</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Biaya Asisten Praktikum --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col h-full">
            <div class="h-1.5 bg-pink-500"></div>
            <div class="p-5 flex-1 flex flex-col">
                <div class="flex items-center gap-3 pb-3 border-b border-surface-variant mb-4">
                    <div class="w-10 h-10 rounded-xl bg-pink-100 flex items-center justify-center flex-shrink-0 text-pink-600">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v11m0 0H5m4 0h10m0 0v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4m14 0h2"/>
                        </svg>
                    </div>
                    <span class="text-base font-bold text-on-surface">Biaya Asisten Praktikum</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Rekapan Biaya Asisten yang ditransfer (Rekening sesuai nama asisten) ditandatangani Pembuat Daftar, KaUr, dan Kaprodi</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Berita Acara Pekerjaan dan Kehadiran Asisten</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Surat Tugas</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Biaya Tenaga Magang / TLH --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col h-full">
            <div class="h-1.5 bg-indigo-500"></div>
            <div class="p-5 flex-1 flex flex-col">
                <div class="flex items-center gap-3 pb-3 border-b border-surface-variant mb-4">
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center flex-shrink-0 text-indigo-600">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <span class="text-base font-bold text-on-surface">Biaya Tenaga Magang / TLH</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Biaya Tenaga Magang ditandatangani Pembuat Rincian dan Wadek 2</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Kehadiran diketahui Atasan Langsung</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Task List Tenaga Magang / TLH</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Surat Tugas (Apabila Diluar Jam kerja)</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Fc KTP &amp; FC PKS yang berlaku</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Snack dan Konsumsi --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col h-full">
            <div class="h-1.5 bg-amber-500"></div>
            <div class="p-5 flex-1 flex flex-col">
                <div class="flex items-center gap-3 pb-3 border-b border-surface-variant mb-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0 text-amber-600">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                    </div>
                    <span class="text-base font-bold text-on-surface">Snack dan Konsumsi</span>
                </div>
                <p class="italic text-xs text-on-surface-variant mb-3">(Rapat / Workshop / Kunjungan / Benchmark)</p>
                <div class="space-y-3">
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Kuitansi yang Absah (Lengkap TTD, Nama, Cap/Stempel, tidak boleh ada coretan dan tindasan/timpaan)</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Invoice / Nota</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Undangan Rapat / Surat Permohonan Kunjungan / Benchmark</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Hadir</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Honor Pembicara / Narasumber --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col h-full">
            <div class="h-1.5 bg-red-500"></div>
            <div class="p-5 flex-1 flex flex-col">
                <div class="flex items-center gap-3 pb-3 border-b border-surface-variant mb-4">
                    <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0 text-red-600">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/>
                            <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                            <line x1="12" y1="19" x2="12" y2="23"/>
                            <line x1="8" y1="23" x2="16" y2="23"/>
                        </svg>
                    </div>
                    <span class="text-base font-bold text-on-surface">Honor Pembicara / Narasumber</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Surat Undangan Narasumber</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>CV Pembicara</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Hadir Pembicara</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>NPWP</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Daftar Honor yang Absah (dikenakan PPh 21)</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Screenshot Zoom (Apabila Online)</span>
                    </div>
                    <div class="flex items-start gap-3 text-sm text-on-surface leading-relaxed">
                        <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                        <span>Fotocopy Materi</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

</x-user-layout>
