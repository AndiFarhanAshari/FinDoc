<?php

namespace App\Http\Controllers\Otorisator;

use App\Http\Controllers\Controller;
use App\Models\Signature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SignatureController extends Controller
{
    /** Upload gambar TTD baru */
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'signature_type' => ['required', 'in:upload,canvas'],
            'image' => ['required_if:signature_type,upload', 'nullable', 'image', 'mimes:png,jpg,jpeg,gif,webp', 'max:2048'],
            'canvas_data' => ['required_if:signature_type,canvas', 'nullable', 'string'],
        ], [
            'name.required' => 'Nama tanda tangan wajib diisi.',
            'image.required_if' => 'File gambar wajib diupload.',
            'canvas_data.required_if' => 'Data canvas tanda tangan tidak boleh kosong.',
        ]);

        // Determine file path
        $storagePath = "signatures/{$user->id}";

        if ($request->signature_type === 'upload' && $request->hasFile('image')) {
            $filename = Str::uuid().'.png';
            $path = $request->file('image')->storeAs($storagePath, $filename, 'private');
        } elseif ($request->signature_type === 'canvas' && $request->canvas_data) {
            // Canvas data is base64 PNG
            $canvasData = $request->canvas_data;
            // Strip the base64 header if present
            $canvasData = preg_replace('/^data:image\/\w+;base64,/', '', $canvasData);
            $imageData = base64_decode($canvasData);

            $filename = Str::uuid().'.png';
            $path = $storagePath.'/'.$filename;
            Storage::disk('private')->put($path, $imageData);
        } else {
            return back()->withErrors(['image' => 'Data tanda tangan tidak valid.']);
        }

        // Nonaktifkan semua TTD yang ada dulu
        $user->signatures()->update(['is_active' => false]);

        // Buat signature baru sebagai aktif
        Signature::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'image_path' => $path,
            'is_active' => true,
        ]);

        return back()->with('success', 'Tanda tangan berhasil disimpan dan dijadikan aktif.');
    }

    /** Jadikan TTD yang dipilih sebagai aktif */
    public function setActive(Signature $signature)
    {
        $user = Auth::user();

        abort_unless($signature->user_id === $user->id, 403, 'Bukan tanda tangan Anda.');

        // Nonaktifkan semua
        $user->signatures()->update(['is_active' => false]);

        // Aktifkan yang dipilih
        $signature->update(['is_active' => true]);

        return back()->with('success', "Tanda tangan \"{$signature->name}\" dijadikan aktif.");
    }

    /** Hapus TTD */
    public function destroy(Signature $signature)
    {
        $user = Auth::user();

        abort_unless($signature->user_id === $user->id, 403, 'Bukan tanda tangan Anda.');

        // Hapus file dari storage
        if (Storage::disk('private')->exists($signature->image_path)) {
            Storage::disk('private')->delete($signature->image_path);
        }

        $wasActive = $signature->is_active;
        $signature->delete();

        // Jika yang dihapus adalah TTD aktif, aktifkan yang terbaru
        if ($wasActive) {
            $latest = $user->signatures()->latest()->first();
            if ($latest) {
                $latest->update(['is_active' => true]);
            }
        }

        return back()->with('success', 'Tanda tangan berhasil dihapus.');
    }

    /** Preview gambar TTD (secure) */
    public function preview(Signature $signature)
    {
        $user = Auth::user();

        abort_unless($signature->user_id === $user->id, 403, 'Bukan tanda tangan Anda.');
        abort_unless(Storage::disk('private')->exists($signature->image_path), 404, 'File tidak ditemukan.');

        return Storage::disk('private')->response($signature->image_path, basename($signature->image_path), [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'inline',
        ]);
    }
}
