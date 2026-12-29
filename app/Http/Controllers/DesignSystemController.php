<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DesignSystemController extends Controller
{
    public function index(): View
    {
        return view('design-system');
    }
}
