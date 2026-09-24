<?php

namespace App\Http\Controllers;

class NewsController extends Controller
{
    public function index()
    {
        /*
         | Isi 'flipbook' dengan URL FlipHTML5 masing-masing edisi.
         | Contoh: https://online.fliphtml5.com/dwbih/hanh/
         */
        $editions = [
            ['period' => 'Januari - Maret 2023', 'flipbook' => 'https://online.fliphtml5.com/dwbih/hanh/'],
            ['period' => 'Oktober - Desember 2022', 'flipbook' => '#'],
            ['period' => 'Juli - September 2022', 'flipbook' => '#'],
            ['period' => 'April - Juni 2022', 'flipbook' => '#'],
            ['period' => 'Januari - Maret 2022', 'flipbook' => '#'],
        ];

        $relatedLinks = [
            ['title' => 'Menerima Siswa Terbaik', 'url' => 'https://online.fliphtml5.com/dwbih/nnjd/#p=1'],
            ['title' => 'Wahana PNJ', 'url' => 'https://online.fliphtml5.com/dwbih/hanh/#p=1'],
            ['title' => 'Semarak Dies Natalis', 'url' => 'https://online.fliphtml5.com/agdho/gzxl/#p=1'],

        ];

        return view('warta.index', compact('editions', 'relatedLinks'));
    }
}