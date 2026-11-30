<?php

namespace App\Http\Controllers;

class JourneyController extends Controller
{
    /**
     * Halaman Journey (Kisah & Nilai Keberlanjutan YMW Wardrobe).
     */
    public function index()
    {
        return view('journey.index');
    }
}
