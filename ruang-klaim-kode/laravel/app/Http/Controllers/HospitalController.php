<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/** Frame Figma "Profil rumah sakit" (tampil saja, data simulasi). */
class HospitalController extends Controller
{
    public function profile(): View
    {
        return view('hospital.profile');
    }
}
