<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class CompleteAgendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'anggaran' => ['required', 'numeric', 'min:0'],
            'keterangan_hasil' => ['nullable', 'string', 'max:2000'],
            'dokumentasi' => ['nullable', 'array', 'max:10'],
            'dokumentasi.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'anggaran' => 'Realisasi Anggaran',
            'keterangan_hasil' => 'Keterangan Hasil',
            'dokumentasi' => 'Dokumentasi',
            'dokumentasi.*' => 'File Dokumentasi',
        ];
    }
}
