<?php

namespace App\Http\Controllers;

class FlowController extends Controller
{
    public function index()
    {
        $flowImage = 'permohonan.png'; // Ganti dengan nama file gambar alur yang sesuai

        return view('alur.index', compact('flowImage'));
    }
}