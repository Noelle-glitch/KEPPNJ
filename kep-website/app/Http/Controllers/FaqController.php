<?php

namespace App\Http\Controllers;

class FaqController extends Controller
{
    public function index()
    {
        /*
         | Tambah/ubah pertanyaan & jawaban di sini.
         */
        $faqs = [
        
        ];

        return view('faq.index', compact('faqs'));
    }
}