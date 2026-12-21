<?php

namespace App\Services;

use App\Models\FinancialTemplate;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiAssistantService
{
    /**
     * Hasilkan respon cerdas berdasarkan pertanyaan user dan konteks dokumen keuangan.
     */
    public function generateResponse(Submission $submission, string $userMessage): string
    {
        $submission->loadMissing(['user', 'stages']);

        // Coba panggil LLM jika API key tersedia di environment
        $apiKey = config('services.gemini.key') ?: env('GEMINI_API_KEY') ?: env('OPENAI_API_KEY');
        if ($apiKey) {
            $systemPrompt = 'Anda adalah Asisten Keuangan Fakultas cerdas pada sistem FinDoc. '
                .'Tugas Anda membantu staf program studi memahami kelengkapan berkas keuangan. '
                ."Konteks Dokumen: Tipe={$submission->document_type}, NoKTN={$submission->no_ktn}, Nominal=Rp {$submission->nominal}, Status={$submission->status}, CatatanRevisi={$submission->revision_reason}. "
                .'Aturan Utama: Transaksi > Rp 5.000.000 wajib materai 10.000. Nota harus asli. '
                .'Jawablah dengan ringkas, ramah, dan profesional dalam Bahasa Indonesia. Maksimal 3 paragraf.';

            $apiResponse = $this->callGeminiApi($apiKey, $systemPrompt, $userMessage);
            if ($apiResponse) {
                return $apiResponse;
            }
        }

        // Fallback: Knowledge Grounding Engine FinDoc
        return $this->generateLocalRuleBasedResponse($submission, $userMessage);
    }

    /**
     * Hasilkan respon untuk kotak AI di Dashboard — tanpa konteks submission spesifik.
     */
    public function generateGeneralResponse(User $user, string $userMessage): string
    {
        $apiKey = config('services.gemini.key') ?: env('GEMINI_API_KEY');

        if ($apiKey) {
            $systemPrompt = 'Anda adalah Asisten Keuangan Fakultas bernama "Asisten DocuFit" pada sistem FinDoc '
                .'— sistem manajemen dokumen pertanggungan keuangan di lingkungan Fakultas Universitas. '
                .'Tugas Anda: membantu staf prodi/unit memahami prosedur, persyaratan berkas, dan alur pengajuan dokumen keuangan. '
                ."Pengguna yang sedang bertanya: {$user->name}. "
                .'Topik yang Anda kuasai: pengisian form pertanggungan, syarat materai, kelengkapan kuitansi/nota, '
                .'alur 5 tahap verifikasi, honorarium, pengadaan barang/jasa, template keuangan, dan aturan umum keuangan kampus. '
                .'Jika pertanyaan di luar domain keuangan/pertanggungan kampus, arahkan pengguna untuk bertanya ke admin. '
                .'Jawaban harus: ringkas (maks 4 paragraf atau poin-poin), ramah, profesional, dalam Bahasa Indonesia. '
                .'Gunakan emoji secukupnya agar mudah dibaca.';

            $reply = $this->callGeminiApi($apiKey, $systemPrompt, $userMessage);
            if ($reply) {
                return $reply;
            }
        }

        // Fallback jika tidak ada API key
        return $this->generateGeneralFallback($userMessage);
    }

    /**
     * Pemrosesan berbasis aturan pedoman keuangan & konteks dokumen FinDoc.
     */
    private function generateLocalRuleBasedResponse(Submission $submission, string $message): string
    {
        $msgLower = strtolower($message);
        $nominal = number_format((float) $submission->nominal, 0, ',', '.');
        $currentStage = $submission->currentStage()?->name ?? 'Belum dimulai';

        // 1. Pertanyaan tentang Alasan Revisi / Kenapa Perlu Revisi
        if (Str::contains($msgLower, ['revisi', 'perbaiki', 'perbaikan', 'kenapa revisi', 'catatan'])) {
            if ($submission->status === 'revision') {
                $reason = $submission->revision_reason ?? 'Belum ada catatan spesifik dari verifikator.';

                return "Halo! Pengajuan Anda saat ini berstatus **Perlu Revisi**.\n\n"
                    ."📝 **Catatan dari Tim Verifikator:**\n> \"{$reason}\"\n\n"
                    .'💡 **Saran Tindakan:** Silakan perbaiki dan unggah ulang berkas lampiran yang diminta pada tombol **Perbarui Berkas**. Jika sudah selesai diperbaiki, status akan otomatis diproses kembali oleh admin.';
            }

            return "Pengajuan dokumen Anda saat ini berstatus **{$submission->status}** (Tahap: {$currentStage}). Saat ini tidak ada permintaan revisi aktif untuk dokumen ini.";
        }

        // 2. Pertanyaan tentang Alasan Penolakan
        if (Str::contains($msgLower, ['tolak', 'ditolak', 'kenapa ditolak', 'batal'])) {
            if ($submission->status === 'rejected') {
                $reason = $submission->rejection_reason ?? 'Tidak memenuhi syarat administrasi.';

                return "Dokumen pengajuan Anda berstatus **Ditolak**.\n\n"
                    ."❌ **Alasan Penolakan:**\n> \"{$reason}\"\n\n"
                    ."Jika Anda merasa terdapat kekeliruan atau ingin berdiskusi lebih lanjut dengan bagian Keuangan Fakultas, Anda dapat menekan tombol **'Teruskan ke Admin'** di bawah ini.";
            }

            return "Dokumen ini saat ini tidak dalam status ditolak. Status aktif: **{$submission->status}**.";
        }

        // 3. Pertanyaan tentang Materai & Batas Nominal
        if (Str::contains($msgLower, ['materai', 'bea meterai', '10000', 'pajak', 'stempel'])) {
            $nominalVal = (float) $submission->nominal;
            $wajibMaterai = $nominalVal >= 5000000;

            $resp = "📌 **Pedoman Ketentuan Materai (UU Bea Meterai):**\n"
                ."- Transaksi bernilai **di atas Rp 5.000.000** wajib menggunakan **Materai Rp 10.000** pada kuitansi/tanda terima asli.\n"
                ."- Tanda tangan pihak penerima/toko wajib mengenai sebagian bidang materai disertai stempel resmi toko/institusi.\n\n"
                ."📊 **Konteks Pengajuan Ini:**\n"
                ."- Nominal: **Rp {$nominal}**\n";

            if ($wajibMaterai) {
                $resp .= '- ⚠️ Karena nominal $\\ge$ Rp 5.000.000, dokumen pertanggungan ini **WAJIB dibubuhi Materai 10.000**.';
            } else {
                $resp .= '- ✅ Karena nominal di bawah Rp 5.000.000, kuitansi tidak diwajibkan menggunakan materai (cukup tanda tangan & cap toko).';
            }

            return $resp;
        }

        // 4. Pertanyaan tentang Honorarium / Narasumber / Panitia
        if (Str::contains($msgLower, ['honor', 'narasumber', 'pembicara', 'panitia', 'honorarium'])) {
            return "📋 **Kelengkapan Dokumen Pengajuan Honorarium:**\n"
                ."1. **Daftar Hadir Asli** kegiatan (ditandatangani peserta/narasumber).\n"
                ."2. **Surat Tugas / SK Pengangkatan** dari Dekan / Pimpinan Fakultas.\n"
                ."3. **Bukti Tanda Terima / Kuitansi Honor** (bermaterai jika $\\ge$ Rp 5.000.000).\n"
                ."4. **Fotokopi NPWP / Nomor Rekening** narasumber jika ditransfer.\n"
                .'5. **Dokumentasi Foto Kegiatan** (minimal 2 foto sebagai bukti riil).';
        }

        // 5. Pertanyaan tentang Pengadaan Barang / Jasa / Nota Toko
        if (Str::contains($msgLower, ['barang', 'jasa', 'nota', 'kuitansi', 'faktur', 'beli'])) {
            return "🛒 **Syarat Sah Kuitansi & Nota Belanja Barang/Jasa:**\n"
                ."1. Nota/Faktur wajib **asli** dari toko/vendor (mencantumkan nama toko, alamat, no telp/cap).\n"
                ."2. Rincian barang, jumlah satuan, dan harga per unit harus tertulis jelas (tidak boleh gelondongan).\n"
                ."3. Tidak diperkenankan ada coretan/tip-ex pada angka nominal.\n"
                .'4. Untuk transaksi > Rp 5.000.000, lampirkan kuitansi bermaterai 10.000.';
        }

        // 6. Pertanyaan tentang Template / Form Unduhan
        if (Str::contains($msgLower, ['template', 'form', 'unduh', 'format', 'download'])) {
            $templates = FinancialTemplate::take(5)->pluck('name')->toArray();
            $templateList = ! empty($templates) ? implode("\n- ", $templates) : 'Form di Luar Tarif, Form Pertanggungan';

            return "📁 **Katalog Template Dokumen Keuangan:**\n"
                ."Fakultas menyediakan template baku yang dapat Anda unduh langsung pada menu **Template Keuangan**:\n"
                ."- {$templateList}\n\n"
                .'Pastikan menggunakan format terbaru agar mempercepat proses verifikasi.';
        }

        // 7. Pertanyaan tentang Alur Tahapan / Berapa Lama Prosesnya
        if (Str::contains($msgLower, ['tahap', 'alur', 'lama', 'proses', 'status', 'kapan selesai'])) {
            return "🔄 **Alur 5 Tahapan Verifikasi di Fakultas:**\n"
                ."1. **Verifikasi Berkas:** Pemeriksaan kelengkapan administrasi oleh tim SDM.\n"
                ."2. **Pengesahan Tanda Tangan:** Penandatanganan oleh Pimpinan Fakultas.\n"
                ."3. **Posisi Keuangan Tel-U:** Rekonsiliasi nomor anggaran & pos belanja.\n"
                ."4. **Verifikasi Keuangan Pusat:** Validasi final pencairan dana.\n"
                ."5. **Selesai:** Berkas sah & dana siap dicairkan/diambil.\n\n"
                ."📍 Dokumen **No. KTN: {$submission->no_ktn}** saat ini berada pada tahap: **{$currentStage}**.";
        }

        // Default General Intelligent Response
        return "Halo! Saya adalah **Asisten AI FinDoc** untuk dokumen **{$submission->document_type} (No. KTN: {$submission->no_ktn})**.\n\n"
            ."Saya dapat membantu menjawab pertanyaan seputar:\n"
            ."• Ketentuan bea materai & nominal kuitansi\n"
            ."• Syarat berkas honorarium / pengadaan barang & jasa\n"
            ."• Alasan revisi atau tahapan verifikasi dokumen Anda saat ini\n\n"
            ."*Jika pertanyaan Anda membutuhkan kebijakan khusus dari staf fakultas, silakan klik tombol **'Teruskan ke Admin'** di bawah untuk memulai diskusi langsung.*";
    }

    /**
     * Panggil Gemini API dengan system prompt dan pesan user.
     */
    private function callGeminiApi(string $apiKey, string $systemPrompt, string $userMessage): ?string
    {
        try {
            $response = Http::timeout(15)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                [
                    'system_instruction' => [
                        'parts' => [['text' => $systemPrompt]],
                    ],
                    'contents' => [
                        ['role' => 'user', 'parts' => [['text' => $userMessage]]],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 512,
                    ],
                ]
            );

            if ($response->successful()) {
                $text = $response->json('candidates.0.content.parts.0.text');

                return $text ?: null;
            }
        } catch (\Throwable) {
            // Fallback ke rule-based
        }

        return null;
    }

    /**
     * Fallback rule-based untuk dashboard AI tanpa submission context.
     */
    private function generateGeneralFallback(string $message): string
    {
        $msg = strtolower($message);

        if (Str::contains($msg, ['upload', 'form', 'cara', 'isi', 'pengisian', 'pertanggungan'])) {
            return "📝 **Cara Upload Form Pertanggungan:**\n"
                ."1. Klik **Upload Form** di sidebar kiri.\n"
                ."2. Isi Nama Dokumen, No KTN/Kuitansi, Tanggal, dan Nominal.\n"
                ."3. Lampirkan file pendukung (PDF/DOCX/XLSX/JPG/PNG, maks. 10 MB).\n"
                ."4. Klik **Kirim Pengajuan** — dokumen fisik diserahkan ke ruangan SDM FIT.\n\n"
                .'*Setelah pengajuan dikirim, status dapat dipantau di halaman Documents.*';
        }

        if (Str::contains($msg, ['dokumen', 'lampiran', 'syarat', 'perlu', 'wajib', 'lengkap'])) {
            return "📎 **Dokumen yang Perlu Dilampirkan:**\n"
                ."• **Kuitansi/Nota asli** dari toko/vendor.\n"
                ."• **Materai Rp 10.000** jika nilai transaksi ≥ Rp 5.000.000.\n"
                ."• **Surat Tugas / SK** untuk honorarium narasumber/panitia.\n"
                ."• **Daftar hadir asli** untuk kegiatan.\n\n"
                .'Format file yang diterima: PDF, DOCX, XLSX, JPG, PNG (maks. 10 MB/file).';
        }

        if (Str::contains($msg, ['lama', 'berapa', 'durasi', 'proses', 'selesai', 'kapan', 'tahap'])) {
            return "⏱️ **Alur 5 Tahapan Verifikasi:**\n"
                ."1. Verifikasi Berkas\n"
                ."2. Pengesahan Tanda Tangan\n"
                ."3. Posisi Keuangan Tel-U\n"
                ."4. Verifikasi Keuangan Pusat\n"
                ."5. Selesai\n\n"
                .'Durasi rata-rata 3–7 hari kerja tergantung kelengkapan berkas dan antrian.';
        }

        if (Str::contains($msg, ['revisi', 'perbaiki', 'tolak', 'ditolak'])) {
            return "🔄 **Jika Dokumen Direvisi atau Ditolak:**\n"
                ."• Buka halaman **Documents** → pilih dokumen yang bermasalah.\n"
                ."• Baca catatan revisi/penolakan dari verifikator.\n"
                ."• Perbaiki berkas dan upload ulang via tombol **Perbarui Berkas**.\n\n"
                .'Butuh penjelasan lebih lanjut? Buka detail dokumen dan gunakan fitur **Diskusi dengan Admin*.';
        }

        if (Str::contains($msg, ['materai', 'meterai', 'stempel', 'nominal', 'batas'])) {
            return "📌 **Ketentuan Materai:**\n"
                ."• Transaksi **≥ Rp 5.000.000** → wajib Materai Rp 10.000.\n"
                ."• Tanda tangan harus mengenai sebagian bidang materai.\n"
                ."• Cap/stempel toko wajib ada pada kuitansi asli.\n\n"
                .'*Transaksi di bawah Rp 5.000.000 cukup tanda tangan dan cap toko.*';
        }

        return "👋 Halo! Saya **Asisten DocuFit**, siap membantu Anda seputar dokumen pertanggungan keuangan.\n\n"
            ."Saya bisa menjawab pertanyaan tentang:\n"
            ."• Cara mengisi & upload form pertanggungan\n"
            ."• Kelengkapan dokumen yang diperlukan\n"
            ."• Ketentuan materai & nominal kuitansi\n"
            ."• Alur dan durasi proses verifikasi\n"
            ."• Tindakan jika dokumen direvisi atau ditolak\n\n"
            .'*Silakan ketik pertanyaan Anda!*';
    }
}
