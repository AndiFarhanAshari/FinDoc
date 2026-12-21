<?php

// app/Http/Controllers/User/DashboardController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Submission;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $submissions = Submission::with('stages')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total' => Submission::where('user_id', $userId)->count(),
            'completed' => Submission::where('user_id', $userId)->where('status', 'completed')->count(),
            'in_progress' => Submission::where('user_id', $userId)->where('status', 'in_review')->count(),
            'rejected' => Submission::where('user_id', $userId)->where('status', 'rejected')->count(),
            'revision' => Submission::where('user_id', $userId)->where('status', 'revision')->count(),
        ];

        // Agenda Data
        $currentMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $agendasThisMonth = Agenda::where('user_id', $userId)
            ->whereBetween('tanggal', [$currentMonth, $endOfMonth])
            ->orderBy('tanggal')
            ->get();

        $upcomingAgendas = Agenda::where('user_id', $userId)
            ->where('tanggal', '>', $endOfMonth)
            ->whereIn('status', ['menunggu', 'diterima'])
            ->orderBy('tanggal')
            ->take(3)
            ->get();

        $agendaStats = [
            'total' => Agenda::where('user_id', $userId)->count(),
            'diterima' => Agenda::where('user_id', $userId)->where('status', 'diterima')->count(),
            'ditolak' => Agenda::where('user_id', $userId)->where('status', 'ditolak')->count(),
            'selesai' => Agenda::where('user_id', $userId)->where('status', 'selesai')->count(),
        ];

        $closestAgendas = Agenda::where('user_id', $userId)
            ->where('tanggal', '>=', now()->startOfDay())
            ->where('status', 'diterima')
            ->orderBy('tanggal')
            ->take(1)
            ->get();

        return view('user.dashboard', compact('submissions', 'stats', 'agendasThisMonth', 'upcomingAgendas', 'agendaStats', 'closestAgendas'));
    }
}
