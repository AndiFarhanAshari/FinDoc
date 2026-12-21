# 📋 DOKUMEN PERANCANGAN SISTEM & BLUEPRINT PENGEMBANGAN FINDOC

> **Proyek:** FinDoc (Financial Document Management & Monitoring System)  
> **Lingkup:** Tingkat Fakultas (Hub perwakilan pengajuan seluruh Prodi/Unit ke Universitas)  
> **Basis Teknologi:** Laravel 13, PostgreSQL (Supabase), Tailwind CSS, Alpine.js, Laravel Reverb (WebSockets), Laravel Queue.  
> **Status Dokumen:** Siap Dieksekusi (*Ready for Implementation*)

---

## 📑 DAFTAR ISI
1. [Ringkasan Eksekutif & Batasan Ruang Lingkup](#1-ringkasan-eksekutif--batasan-ruang-lingkup)
2. [Arsitektur & Spesifikasi Fitur](#2-arsitektur--spesifikasi-fitur)
   - [Fitur A: Dashboard Analitik & Rekapitulasi Dokumen Selesai](#fitur-a-dashboard-analitik--rekapitulasi-dokumen-selesai)
   - [Fitur B: AI Document Assistant & Fallback Diskusi Admin](#fitur-b-ai-document-assistant--fallback-diskusi-admin)
   - [Fitur C: Sistem Notifikasi Email Otomatis (Queue-based)](#fitur-c-sistem-notifikasi-email-otomatis-queue-based)
   - [Fitur D: Keamanan Berkas Privat & Audit Trail](#fitur-d-keamanan-berkas-privat--audit-trail)
3. [Skema Database & Migrasi Baru](#3-skema-database--migrasi-baru)
4. [Rencana & Urutan Tahapan Eksekusi (*Execution Roadmap*)](#4-rencana--urutan-tahapan-eksekusi-execution-roadmap)
5. [Panduan Eksekusi Otomatis](#5-panduan-eksekusi-otomatis)

---

## 1. RINGKASAN EKSEKUTIF & BATASAN RUANG LINGKUP

### 🎯 Tujuan Pengembangan
Meningkatkan kapabilitas FinDoc sebagai platform terintegrasi di tingkat fakultas untuk mengelola dokumen keuangan dengan menambahkan analitik performa riil, automasi notifikasi email, perlindungan berkas sensitif, serta asisten AI interaktif untuk mempermudah prodi/unit dalam memahami kepatuhan berkas keuangan.

### 🏢 Batasan Sistem (*Scope Constraints*)
- **Pengguna:** 
  - `Admin`: Tim Keuangan/SDM Fakultas.
  - `User`: Perwakilan Prodi/Unit/Laboratorium di bawah fakultas.
- **Pihak Eksternal:** Keuangan Pusat/Universitas berada di luar sistem (Fakultas bertindak sebagai pengesah & kurator sebelum berkas diteruskan secara fisik/kolektif ke universitas).
- **Fokus Dokumen:** Berkas pertanggungan biaya, KTN, honorarium, pengadaan barang & jasa, form di luar tarif.

---

## 2. ARSITEKTUR & SPESIFIKASI FITUR

```
+-----------------------------------------------------------------------------------+
|                                 USER (PRODI / UNIT)                               |
+-----------------------------------------+-----------------------------------------+
                                          |
                        (1) Mengajukan Dokumen Keuangan
                                          v
+-----------------------------------------------------------------------------------+
|                             FINDOC SYSTEM (FAKULTAS)                              |
|                                                                                   |
|  [Fitur D: Private Storage & Audit Log] -> Berkas tersimpan aman & tercatat       |
|  [Fitur B: AI Document Assistant]       -> Tanya jawab pedoman & aturan kuitansi  |
|                                         -> Fallback: Chat Diskusi ke Admin        |
|  [Fitur C: Queue Email Notification]    -> Email otomatis saat revisi/selesai     |
|                                                                                   |
|  [5-Stage Verification Workflow]                                                  |
|   1. Verifikasi Berkas -> 2. Pengesahan TTD -> 3. Posisi Keuangan -> 4. Pusat -> 5. Selesai
+-----------------------------------------+-----------------------------------------+
                                          |
                         (2) Dokumen Status 'completed'
                                          v
+-----------------------------------------------------------------------------------+
|             [Fitur A: ANALITIK KINERJA KEUANGAN (Dokumen Selesai)]                |
|  - Rata-rata frekuensi pengajuan unit / bulan                                     |
|  - Total & rata-rata serapan nominal dana per unit                                |
|  - Turnaround Time (Durasi pengajuan sampai selesai)                              |
|  - Export Laporan Rekapitulasi (Excel / CSV)                                      |
+-----------------------------------------------------------------------------------+
```

---

### FITUR A: Dashboard Analitik & Rekapitulasi Dokumen Selesai

Khusus menyajikan data dari pengajuan yang telah **`completed`** untuk memantau performa layanan dan serapan anggaran.

#### 1. Metrik Kunci yang Ditampilkan:
- **Throughput / Frekuensi Pengajuan:**
  - Jumlah pengajuan selesai bulan berjalan per unit/prodi.
  - Rata-rata pengajuan per bulan.
- **Distribusi Nominal Anggaran:**
  - Total nominal yang berhasil diselesaikan per unit/prodi pada bulan terpilih.
  - Rata-rata nominal per transaksi untuk masing-masing unit.
  - Visualisasi grafik *Bar Chart* (Perbandingan Nominal per Unit) dan *Line Chart* (Tren Serapan Bulanan).
- **Rata-rata Waktu Penyelesaian (*Turnaround Time*):**
  - Durasi rata-rata dari `created_at` hingga `completed_at` (dalam satuan Hari & Jam).
  - Peringkat efisiensi pemrosesan dokumen secara keseluruhan dan per unit.

#### 2. Fitur Export:
- Ekspor tabel rekapitulasi dokumen selesai ke format **Excel (.xlsx)** atau **CSV** dengan filter:
  - Rentang Tanggal Selesai (`start_date` - `end_date`)
  - Unit / Prodi
  - Tipe Dokumen (*Honorarium, Pengadaan, dll.*)

---

### FITUR B: AI Document Assistant & Fallback Diskusi Admin

Menyediakan asisten cerdas untuk menjawab keraguan user terkait aturan berkas, serta kanal diskusi langsung dengan admin jika AI belum menyelesaikan masalah.

#### 1. Alur Kerja (*Flowchart*):
```
[User membuka Detail Submission]
               │
               ▼
[Tab 'Tanya Asisten AI & Diskusi']
               │
       [User kirim pertanyaan]
               │
               ▼
   [AI memproses dengan Grounding:]
   - Pedoman Pertanggungan Kuitansi
   - Syarat Template Terkait
   - Status & Catatan Tahap Saat Ini
               │
      ┌────────┴────────┐
      ▼                 ▼
[Jawaban AI Membantu] [Jawaban Kurang Jelas / Perlu Kebijakan Khusus]
                        │
                        ▼
            [User klik 'Teruskan ke Admin']
                        │
                        ▼
   [Pesan masuk ke Antrean Diskusi Admin]
   (Real-time notification via Reverb ke Admin)
                        │
                        ▼
             [Admin membalas di Tab Diskusi]
```

#### 2. Komponen Teknis:
- **AI Service Provider:** Terintegrasi via API (Google Gemini / OpenAI).
- **Grounding Context:** Prompt sistem menyertakan teks pedoman keuangan fakultas + detail spesifik dari `submission` yang sedang aktif.
- **Tabel Percakapan:** Model `SubmissionMessage` dengan field `sender_type` (`user`, `ai`, `admin`), `is_escalated_to_admin` (boolean).
- **Real-time Live Chat:** Menggunakan event `NewDiscussionMessage` via Laravel Echo & Reverb.

---

### FITUR C: Sistem Notifikasi Email Otomatis (Queue-based)

Mengirimkan email formal kepada penanggung jawab prodi/unit pada momen-momen krusial tanpa membebani respon request pengguna.

#### 1. Trigger & Jenis Email:
1. **`RevisionRequestedMail`**:
   - *Pemicu:* Admin menekan tombol *Request Revision*.
   - *Isi Email:* Nomor KTN, alasan revisi, poin berkas yang harus diperbaiki, tautan langsung ke halaman perbaikan.
2. **`SubmissionRejectedMail`**:
   - *Pemicu:* Admin menolak dokumen.
   - *Isi Email:* Nomor KTN, alasan penolakan dari admin fakultas.
3. **`SubmissionCompletedMail`**:
   - *Pemicu:* Dokumen mencapai tahap 5 (*Selesai*).
   - *Isi Email:* Pemberitahuan bahwa pengesahan telah selesai, rincian nominal yang disetujui, dan tautan unduh berkas hasil akhir.

#### 2. Konfigurasi Teknis:
- Implementasi `ShouldQueue` pada setiap kelas `Mailable`.
- Menggunakan queue worker `php artisan queue:work` yang sudah berjalan.
- Template email responsif dengan gaya formal kampus.

---

### FITUR D: Keamanan Berkas Privat & Audit Trail

Menjamin kerahasiaan data finansial dan riwayat akuntabilitas perubahan data.

#### 1. Proteksi Berkas (*Private Storage*):
- Berkas pengajuan (`original_file_path`, `attachment_files`, `result_file_path`) dipindahkan dari `storage/app/public` ke `storage/app/private`.
- Akses berkas melalui secure route: `GET /documents/{submission}/download/{fileKey}`.
- Otorisasi menggunakan Laravel Policy: Hanya **Admin Fakultas** dan **User Pemilik Pengajuan** yang dapat mengunduh.

#### 2. Audit Trail (*Activity Log*):
- Mencatat seluruh peristiwa krusial ke tabel `audit_logs`:
  - Perubahan status pengajuan (*Pending -> In Review -> Revision -> Completed / Rejected*).
  - Pembaruan catatan tahap (*Stage Note*).
  - Pembatalan penolakan / pembatalan revisi.
  - Aktivitas pengunduhan dokumen sensitif.
- Menampilkan widget riwayat aktivitas (*Activity Timeline*) di halaman detail pengajuan admin.

---

## 3. SKEMA DATABASE & MIGRASI BARU

Berikut rancangan tabel baru dan modifikasi kolom yang dibutuhkan:

### 1. Modifikasi Tabel `submissions`
```sql
ALTER TABLE submissions 
ADD COLUMN IF NOT EXISTS completed_at TIMESTAMP NULL,
ADD COLUMN IF NOT EXISTS total_processing_hours NUMERIC(8, 2) NULL;
```

### 2. Tabel `submission_messages` (AI & Admin Discussion)
```sql
CREATE TABLE submission_messages (
    id BIGSERIAL PRIMARY KEY,
    submission_id BIGINT NOT NULL REFERENCES submissions(id) ON DELETE CASCADE,
    user_id BIGINT NULL REFERENCES users(id) ON DELETE SET NULL,
    sender_type VARCHAR(20) NOT NULL, -- 'user', 'ai', 'admin'
    message TEXT NOT NULL,
    metadata JSONB NULL, -- data token / context AI
    is_escalated BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_submission_messages_sub_id ON submission_messages(submission_id);
```

### 3. Tabel `audit_logs`
```sql
CREATE TABLE audit_logs (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NULL REFERENCES users(id) ON DELETE SET NULL,
    submission_id BIGINT NULL REFERENCES submissions(id) ON DELETE CASCADE,
    action VARCHAR(50) NOT NULL, -- 'status_changed', 'revision_requested', 'stage_updated', 'file_downloaded'
    description TEXT NOT NULL,
    old_values JSONB NULL,
    new_values JSONB NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_audit_logs_submission_id ON audit_logs(submission_id);
```

---

## 4. RENCANA & URUTAN TAHAPAN EKSEKUSI (*EXECUTION ROADMAP*)

Pengembangan dianjurkan dilakukan secara modular dalam 4 fase:

```mermaid
graph TD
    A[Fase 1: Keamanan & Audit Log] --> B[Fase 2: Notifikasi Email Queue]
    B --> C[Fase 3: Dashboard Analitik & Export]
    C --> D[Fase 4: Asisten AI & Diskusi Dokumen]
```

### 🔹 Fase 1: Keamanan Berkas & Audit Trail (Prioritas: Cepat & Krusial)
1. Buat migrasi tabel `audit_logs` dan `completed_at` pada `submissions`.
2. Implementasikan `AuditLogService` / Eloquent Observer pada model `Submission` & `Stage`.
3. Pindahkan direktori penyimpanan berkas ke disk `private` dan buat `DocumentDownloadController` ber-policy.

### 🔹 Fase 2: Sistem Notifikasi Email (Prioritas: Komunikasi)
1. Buat kelas Mailable: `RevisionRequestedMail`, `SubmissionRejectedMail`, `SubmissionCompletedMail`.
2. Pasang trigger pengiriman email (via queue) di `Admin\SubmissionController`.
3. Desain Blade Email Template dengan layout profesional.

### 🔹 Fase 3: Dashboard Analitik Dokumen Selesai & Export (Prioritas: Laporan)
1. Tambahkan controller `Admin\AnalyticsController` untuk menghitung agregasi data dokumen `completed`.
2. Buat UI grafik menggunakan Chart.js (Frekuensi pengajuan, Serapan nominal per unit, Turnaround time).
3. Buat fitur Export CSV / Excel untuk rekapitulasi data keuangan.

### 🔹 Fase 4: AI Document Assistant & Fallback Diskusi (Prioritas: Inovasi)
1. Buat migrasi tabel `submission_messages`.
2. Buat `AiAssistantService` yang memanfaatkan data `guidelines` dan `financial_templates` sebagai basis pengetahuan.
3. Buat komponen chat di halaman show dokumen (Alpine.js + Echo Reverb).
4. Buat tombol eskalasi "Teruskan ke Admin" dan antrean tiket diskusi untuk admin.

---

## 5. PANDUAN EKSEKUSI OTOMATIS

Jika Anda ingin menjalankan atau mengeksekusi rencana ini di masa mendatang, cukup salin dan kirimkan instruksi berikut:

> **Perintah Eksekusi:**
> *"Tolong eksekusi perancangan sistem pada file `PERANCANGAN_SISTEM_FINDOC.md`. Mulai dari Fase 1 sampai dengan Fase 4 secara bertahap."*
