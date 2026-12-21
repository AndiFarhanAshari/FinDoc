<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancialTemplateController extends Controller
{
    public function index(): View
    {
        $templates = FinancialTemplate::latest()->get();

        return view('admin.financial-templates.index', compact('templates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'file_type' => ['required', 'in:word,excel,pdf,image'],
            'file' => ['required', 'file', 'max:20480'],
        ]);

        $path = $request->file('file')->store('financial-templates', 'public');

        FinancialTemplate::create([
            'name' => $validated['name'],
            'file_type' => $validated['file_type'],
            'file_path' => $path,
            'original_filename' => $request->file('file')->getClientOriginalName(),
        ]);

        return redirect()->route('admin.financial-templates.index')
            ->with('success', 'Template berhasil ditambahkan.');
    }

    public function update(Request $request, FinancialTemplate $financialTemplate): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'file_type' => ['required', 'in:word,excel,pdf,image'],
            'file' => ['nullable', 'file', 'max:20480'],
        ];

        $validated = $request->validate($rules);

        $data = [
            'name' => $validated['name'],
            'file_type' => $validated['file_type'],
        ];

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($financialTemplate->file_path);

            $path = $request->file('file')->store('financial-templates', 'public');

            $data['file_path'] = $path;
            $data['original_filename'] = $request->file('file')->getClientOriginalName();
        }

        $financialTemplate->update($data);

        return redirect()->route('admin.financial-templates.index')
            ->with('success', 'Template berhasil diperbarui.');
    }

    public function destroy(FinancialTemplate $financialTemplate): RedirectResponse
    {
        Storage::disk('public')->delete($financialTemplate->file_path);

        $financialTemplate->delete();

        return redirect()->route('admin.financial-templates.index')
            ->with('success', 'Template berhasil dihapus.');
    }

    public function download(FinancialTemplate $financialTemplate): StreamedResponse
    {
        return Storage::disk('public')->download(
            $financialTemplate->file_path,
            $financialTemplate->original_filename
        );
    }
}
