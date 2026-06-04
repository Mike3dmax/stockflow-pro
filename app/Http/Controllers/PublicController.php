<?php

namespace App\Http\Controllers;

class PublicController extends Controller
{
    public function landing()
    {
        return view('landing');
    }
}
