<?php

namespace App\Http\Controllers\Otorisator;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // Dashboard khusus untuk KaProdi D3SI — mengelola agenda
        if ($user->isKaprodiD3si()) {
            $pendingAgendas = Agenda::with('user')
                ->where('status', 'menunggu')
                ->latest()
                ->take(10)
                ->get();

            $stats = [
                'menunggu' => Agenda::where('status', 'menunggu')->count(),
                'diterima' => Agenda::where('status', 'diterima')->count(),
                'selesai' => Agenda::where('status', 'selesai')->count(),
                'ditolak' => Agenda::where('otorisator_id', $user->id)->where('status', 'ditolak')->count(),
            ];

            return view('otorisator.dashboard-agenda', compact('pendingAgendas', 'stats'));
        }

        // Dashboard untuk kaur & wadek2 — mengelola pengajuan dokumen
        $position = $user->position;

        $pendingSubmissions = Submission::with('user')
            ->where('signing_turn', $position)
            ->whereHas('stages', fn ($q) => $q->where('order', 2)->where('status', 'in_progress'))
            ->latest()
            ->take(10)
            ->get();

        $mySignedIds = $user->submissionSignatures()->pluck('submission_id');

        $stats = [
            'total' => Submission::where('signing_turn', $position)
                ->whereHas('stages', fn ($q) => $q->where('order', 2)->where('status', 'in_progress'))
                ->count(),
            'revisi' => Submission::whereIn('id', $mySignedIds)->where('otorisator_action', 'revision')->where('otorisator_action_by', $user->id)->count(),
            'tolak' => Submission::whereIn('id', $mySignedIds)->where('otorisator_action', 'rejected')->where('otorisator_action_by', $user->id)->count(),
        ];

        $activeSignature = $user->activeSignature;
        $signatures = $user->signatures()->get();

        return view('otorisator.dashboard', compact('pendingSubmissions', 'stats', 'activeSignature', 'signatures'));
    }
}
