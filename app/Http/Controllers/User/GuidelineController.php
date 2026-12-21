<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class GuidelineController extends Controller
{
    public function index(): View
    {
        return view('user.guidelines.index');
    }
}
