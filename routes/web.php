<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\DocumentDownloadController;
use App\Http\Controllers\DocumentPreviewController;
use App\Http\Controllers\Otorisator;
use App\Http\Controllers\Otorisator\AgendaController as OtorisatorAgendaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionDiscussionController;
use App\Http\Controllers\User\AgendaController;
use App\Http\Controllers\User\AiAssistantController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\FinancialTemplateController as UserFinancialTemplateController;
use App\Http\Controllers\User\GuidelineController;
use App\Http\Controllers\User\MonitoringController;
use App\Http\Controllers\User\StageController;
use App\Http\Controllers\User\SubmissionController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', fn () => redirect('/login'));

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('submissions', Admin\SubmissionController::class)->only(['index', 'show']);
    Route::post('submissions/{submission}/reject', [Admin\SubmissionController::class, 'reject'])->name('submissions.reject');
    Route::post('submissions/{submission}/request-revision', [Admin\SubmissionController::class, 'requestRevision'])->name('submissions.request-revision');
    Route::post('submissions/{submission}/result', [Admin\SubmissionController::class, 'sendResult'])->name('submissions.send-result');
    Route::post('submissions/{submission}/shortcut-stage', [Admin\SubmissionController::class, 'shortcutStage'])->name('submissions.shortcut-stage');
    Route::post('submissions/batch-stage', [Admin\SubmissionController::class, 'batchStage'])->name('submissions.batch-stage');
    Route::post('submissions/{submission}/accept', [Admin\SubmissionController::class, 'accept'])->name('submissions.accept');
    Route::post('submissions/{submission}/cancel-rejection', [Admin\SubmissionController::class, 'cancelRejection'])->name('submissions.cancel-rejection');
    Route::post('submissions/{submission}/cancel-revision', [Admin\SubmissionController::class, 'cancelRevision'])->name('submissions.cancel-revision');

    // Moderasi Tindakan Otorisator (teruskan ke pengaju / batalkan)
    Route::post('submissions/{submission}/forward-otorisator-action', [Admin\SubmissionController::class, 'forwardOtorisatorAction'])->name('submissions.forward-otorisator-action');
    Route::post('submissions/{submission}/cancel-otorisator-action', [Admin\SubmissionController::class, 'cancelOtorisatorAction'])->name('submissions.cancel-otorisator-action');

    // Formulir Pertanggungan Beban (diisi Admin saat verifikasi)
    Route::post('submissions/{submission}/formulir', [Admin\SubmissionController::class, 'saveFormulir'])->name('submissions.save-formulir');

    // Stage routes
    Route::patch('stages/{stage}', [Admin\StageController::class, 'update'])->name('stages.update');
    Route::post('stages/{stage}/notes', [Admin\StageController::class, 'addNote'])->name('stages.add-note');

    // Financial Templates
    Route::get('/financial-templates', [Admin\FinancialTemplateController::class, 'index'])->name('financial-templates.index');
    Route::post('/financial-templates', [Admin\FinancialTemplateController::class, 'store'])->name('financial-templates.store');
    Route::post('/financial-templates/{financialTemplate}', [Admin\FinancialTemplateController::class, 'update'])->name('financial-templates.update');
    Route::delete('/financial-templates/{financialTemplate}', [Admin\FinancialTemplateController::class, 'destroy'])->name('financial-templates.destroy');
    Route::get('/financial-templates/{financialTemplate}/download', [Admin\FinancialTemplateController::class, 'download'])->name('financial-templates.download');

    // Vendor
    Route::get('/vendors', [Admin\VendorController::class, 'index'])->name('vendors.index');
    Route::post('/vendors', [Admin\VendorController::class, 'store'])->name('vendors.store');
    Route::put('/vendors/{vendor}', [Admin\VendorController::class, 'update'])->name('vendors.update');
    Route::delete('/vendors/{vendor}', [Admin\VendorController::class, 'destroy'])->name('vendors.destroy');

    // Secure document download (private storage)
    Route::get('/submissions/{submission}/download/{fileKey}', DocumentDownloadController::class)
        ->name('submissions.download-file')
        ->where('fileKey', '.+');

    // Secure document preview inline (private storage)
    Route::get('/submissions/{submission}/preview/{fileKey?}', DocumentPreviewController::class)
        ->name('submissions.preview-file')
        ->where('fileKey', '.+');

    // Agenda (read-only)
    Route::get('/agenda/{agenda}', [Admin\AgendaController::class, 'show'])->name('agenda.show');

    // Diskusi & Klarifikasi Dokumen (Admin)
    Route::get('/submissions/{submission}/messages', [SubmissionDiscussionController::class, 'getMessages'])->name('submissions.messages.index');
    Route::post('/submissions/{submission}/messages/reply', [SubmissionDiscussionController::class, 'sendAdminReply'])->name('submissions.messages.reply');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:user'])->prefix('app')->name('user.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/create', [SubmissionController::class, 'create'])->name('submissions.create');
    Route::post('/submissions', [SubmissionController::class, 'store'])->name('submissions.store');
    Route::get('/submissions/{submission}', [SubmissionController::class, 'show'])->name('submissions.show');
    Route::get('/documents', [SubmissionController::class, 'index'])->name('documents.index');
    Route::get('/documents/upload', [SubmissionController::class, 'selectType'])->name('documents.select-type');
    Route::get('/documents/upload/kuitansi', [SubmissionController::class, 'createKuitansi'])->name('documents.create.kuitansi');
    Route::get('/documents/upload/asprak-honor', [SubmissionController::class, 'createAsprakHonor'])->name('documents.create.asprak-honor');
    Route::get('/documents/upload/narasumber', [SubmissionController::class, 'createNarasumber'])->name('documents.create.narasumber');
    Route::post('/documents', [SubmissionController::class, 'store'])->name('documents.store');
    Route::get('/documents/{submission}', [SubmissionController::class, 'show'])->name('documents.show');
    Route::put('/documents/{submission}', [SubmissionController::class, 'update'])->name('documents.update');

    // Agenda Kegiatan
    Route::get('/agendas', [AgendaController::class, 'index'])->name('agenda.index');
    Route::get('/agendas/create', [AgendaController::class, 'create'])->name('agenda.create');
    Route::get('/agendas/completed', [AgendaController::class, 'completed'])->name('agenda.completed');
    Route::post('/agendas', [AgendaController::class, 'store'])->name('agenda.store');
    Route::get('/agendas/{agenda}', [AgendaController::class, 'show'])->name('agenda.show');
    Route::post('/agendas/{agenda}/complete', [AgendaController::class, 'complete'])->name('agenda.complete');
    Route::post('/agendas/{agenda}/cancel', [AgendaController::class, 'cancel'])->name('agenda.cancel');
    Route::delete('/agendas/{agenda}', [AgendaController::class, 'destroy'])->name('agenda.destroy');

    // Monitoring Dokumen
    Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');

    // Financial Templates
    Route::get('/templates', [UserFinancialTemplateController::class, 'index'])->name('templates');
    Route::get('/templates/{financialTemplate}/download', [UserFinancialTemplateController::class, 'download'])->name('templates.download');

    // Pedoman Pertanggungan Kuitansi
    Route::get('/pedoman', [GuidelineController::class, 'index'])->name('guidelines.index');

    // Alur Tahapan
    Route::get('/alur-tahapan', [StageController::class, 'index'])->name('stages.index');

    // Asisten AI Dashboard (General — tanpa submission context)
    Route::post('/ai-assistant', [AiAssistantController::class, 'ask'])->name('ai.ask');

    // Secure document download (private storage - user only their own)
    Route::get('/submissions/{submission}/download/{fileKey}', DocumentDownloadController::class)
        ->name('submissions.download-file')
        ->where('fileKey', '.+');

    // Secure document preview inline (private storage)
    Route::get('/submissions/{submission}/preview/{fileKey?}', DocumentPreviewController::class)
        ->name('submissions.preview-file')
        ->where('fileKey', '.+');

    // Asisten AI & Diskusi Dokumen (User)
    Route::get('/submissions/{submission}/messages', [SubmissionDiscussionController::class, 'getMessages'])->name('submissions.messages.index');
    Route::post('/submissions/{submission}/messages', [SubmissionDiscussionController::class, 'sendUserMessage'])->name('submissions.messages.store');
    Route::post('/submissions/{submission}/messages/escalate', [SubmissionDiscussionController::class, 'escalate'])->name('submissions.messages.escalate');
});

// Otorisator
Route::middleware(['auth', 'role:otorisator'])->prefix('otorisator')->name('otorisator.')->group(function () {
    Route::get('/dashboard', [Otorisator\DashboardController::class, 'index'])->name('dashboard');

    // Pengajuan Dokumen
    Route::get('/submissions', [Otorisator\SubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [Otorisator\SubmissionController::class, 'show'])->name('submissions.show');
    Route::post('/submissions/{submission}/sign', [Otorisator\SubmissionController::class, 'sign'])->name('submissions.sign');
    Route::delete('/submissions/{submission}/unsign', [Otorisator\SubmissionController::class, 'unsign'])->name('submissions.unsign');
    Route::post('/submissions/{submission}/complete', [Otorisator\SubmissionController::class, 'complete'])->name('submissions.complete');
    Route::post('/submissions/{submission}/request-revision', [Otorisator\SubmissionController::class, 'requestRevision'])->name('submissions.request-revision');
    Route::post('/submissions/{submission}/reject', [Otorisator\SubmissionController::class, 'reject'])->name('submissions.reject');

    // Riwayat
    Route::get('/riwayat', [Otorisator\HistoryController::class, 'index'])->name('history');

    // Agenda Kegiatan (khusus KaProdi D3SI)
    Route::get('/agenda', [OtorisatorAgendaController::class, 'index'])->name('agenda.index');
    Route::get('/agenda/{agenda}', [OtorisatorAgendaController::class, 'show'])->name('agenda.show');
    Route::get('/agenda/{agenda}/detail', [OtorisatorAgendaController::class, 'view'])->name('agenda.view');
    Route::post('/agenda/{agenda}/approve', [OtorisatorAgendaController::class, 'approve'])->name('agenda.approve');
    Route::post('/agenda/{agenda}/reject', [OtorisatorAgendaController::class, 'reject'])->name('agenda.reject');

    // Manajemen TTD
    Route::post('/signatures', [Otorisator\SignatureController::class, 'store'])->name('signatures.store');
    Route::post('/signatures/{signature}/set-active', [Otorisator\SignatureController::class, 'setActive'])->name('signatures.set-active');
    Route::delete('/signatures/{signature}', [Otorisator\SignatureController::class, 'destroy'])->name('signatures.destroy');
    Route::get('/signatures/{signature}/preview', [Otorisator\SignatureController::class, 'preview'])->name('signatures.preview');

    // Secure document preview inline (private storage) — untuk preview berkas pengajuan
    Route::get('/submissions/{submission}/preview/{fileKey?}', DocumentPreviewController::class)
        ->name('submissions.preview-file')
        ->where('fileKey', '.+');
});
