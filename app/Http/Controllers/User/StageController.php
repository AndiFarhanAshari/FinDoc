<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class StageController extends Controller
{
    public function index(): View
    {
        return view('user.stages.index');
    }
}
