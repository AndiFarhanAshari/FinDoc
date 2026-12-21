<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\FinancialTemplate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancialTemplateController extends Controller
{
    public function index(): View
    {
        $templates = FinancialTemplate::latest()->get();

        return view('user.templates', compact('templates'));
    }

    public function download(FinancialTemplate $financialTemplate): StreamedResponse
    {
        return Storage::disk('public')->download(
            $financialTemplate->file_path,
            $financialTemplate->original_filename
        );
    }
}
