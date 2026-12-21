<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\View\View;

class AgendaController extends Controller
{
    /** Halaman detail agenda (read-only) untuk Admin. */
    public function show(Agenda $agenda): View
    {
        $agenda->load(['user', 'submissions']);

        return view('admin.agenda.show', compact('agenda'));
    }
}
