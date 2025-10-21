<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NilamController extends Controller
{
    public function profile()
    {
        // Kalau nanti butuh data dari DB, tinggal lempar via compact/with()
        return view('profile');
    }
}
