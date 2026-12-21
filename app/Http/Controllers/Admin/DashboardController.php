<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Submission::count(),
            'today' => Submission::whereDate('created_at', today())->count(),
            'diproses' => Submission::where('status', 'in_review')->count(),
            'revisi' => Submission::where('status', 'revision')->count(),
            'selesai' => Submission::where('status', 'completed')->count(),
            'ditolak' => Submission::where('status', 'rejected')->count(),
        ];

        $submissions = Submission::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'submissions'));
    }
}
