<?php

namespace App\Http\Requests\User;

use App\Models\Agenda;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAgendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'jenis_kegiatan' => ['required', 'string', Rule::in(array_keys(Agenda::JENIS_KEGIATAN))],
            'tanggal' => ['required', 'date'],
            'waktu' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'nama_kegiatan' => 'Nama Kegiatan',
            'jenis_kegiatan' => 'Jenis Kegiatan',
            'tanggal' => 'Tanggal Pelaksanaan',
            'waktu' => 'Waktu Kegiatan',
            'lokasi' => 'Lokasi Kegiatan',
            'deskripsi' => 'Deskripsi',
        ];
    }
}
