<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    /** Halaman monitoring dokumen yang sedang diproses, revisi, atau ditolak */
    public function index(Request $request)
    {
        $submissions = auth()->user()->submissions()
            ->with('stages')
            ->whereIn('status', ['in_review', 'revision', 'rejected'])
            ->latest()
            ->get();

        return view('user.monitoring.index', compact('submissions'));
    }
}
