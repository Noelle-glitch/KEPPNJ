<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        // Ambil semua data Warta/News dari database (diurutkan dari yang terbaru)
        $editions = News::latest()->get();

        $relatedLinks = [
            ['title' => __('Menerima Siswa Terbaik'), 'url' => 'https://online.fliphtml5.com/dwbih/nnjd/#p=1'],
            ['title' => __('Wahana PNJ'), 'url' => 'https://online.fliphtml5.com/dwbih/hanh/#p=1'],
            ['title' => __('Semarak Dies Natalis'), 'url' => 'https://online.fliphtml5.com/agdho/gzxl/#p=1'],   
        ];

        return view('warta.index', compact('editions', 'relatedLinks'));
    }
}