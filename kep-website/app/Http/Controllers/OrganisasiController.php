<?php

namespace App\Http\Controllers;

class OrganisasiController extends Controller
{
    public function index()
    {
        $structure = 'struktur.png';

        return view('struktur.index', compact('structure'));
    }
}