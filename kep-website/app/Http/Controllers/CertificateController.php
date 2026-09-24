<?php

namespace App\Http\Controllers;

class CertificateController extends Controller
{
    public function index()
    {
        /*
         | Taruh file gambar di public/images/, lalu tulis nama filenya di sini.
         */
        $certificates = [
            'ina.png',
            'sertifdr.titin.png',
            'sertifdr.ari.png',
        ];

        return view('sertifikat.index', compact('certificates'));
    }
}