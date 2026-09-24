<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        /*
         | Ganti angka-angka di bawah ini dengan data asli KEP.
         | Kalau nanti datanya dari database, tinggal ganti bagian ini
         | dengan query Eloquent.
         */

        $stats = [
            ['label' => 'Total Pengajuan', 'value' => 128, 'note' => 'Sejak awal beroperasi'],
            ['label' => 'Disetujui', 'value' => 96, 'note' => 'Ethical Clearance terbit'],
            ['label' => 'Dalam Proses', 'value' => 21, 'note' => 'Sedang direview'],
            ['label' => 'Revisi/Ditolak', 'value' => 11, 'note' => 'Perlu perbaikan'],
        ];

        $categoryBreakdown = [
            ['label' => 'KEPK (Kesehatan)', 'value' => 58],
            ['label' => 'KEH (Hewan)', 'value' => 34],
            ['label' => 'KEPSH (Sosial Humaniora)', 'value' => 36],
        ];

        // Data tren per bulan, 12 bulan terakhir
        $trend = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'values' => [4, 6, 5, 9, 7, 11, 8, 10, 13, 12, 15, 18],
        ];

        $avgProcessDays = 14; // rata-rata hari proses

        return view('dashboard.index', compact('stats', 'categoryBreakdown', 'trend', 'avgProcessDays'));
    }
}