<?php

namespace App\Http\Controllers\Otorisator;

use App\Http\Controllers\Controller;
use App\Models\SubmissionSignature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $history = SubmissionSignature::with(['submission.user', 'submission.stages'])
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->when($request->search, fn ($q) => $q->whereHas('submission', fn ($q) => $q
                ->where('document_type', 'like', "%{$request->search}%")
                ->orWhere('no_ktn', 'like', "%{$request->search}%")
            ))
            ->when($request->date, fn ($q) => $q->whereDate('signed_at', $request->date))
            ->latest('signed_at')
            ->paginate(20);

        return view('otorisator.history', compact('history'));
    }
}
