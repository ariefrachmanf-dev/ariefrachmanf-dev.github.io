<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\View\View;

class PageController extends Controller
{
    public function landing(): View
    {
        return view('landing', [
            'stages' => DemoData::stages(),
        ]);
    }

    public function manualBook(): View
    {
        return view('tools.manual-book', [
            'sections' => DemoData::manualBook(),
        ]);
    }
}
