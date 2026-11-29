<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AboutController extends Controller
{
    public function guest(): View
    {
        return view('about');
    }

    public function admin(): View
    {
        return view('admin.about');
    }
}
