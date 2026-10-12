<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        return view('menu');
    }

    public function adminIndex(): View
    {
        return view('admin.menu');
    }
}
