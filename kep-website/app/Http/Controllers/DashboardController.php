<?php

namespace App\Http\Controllers;

use App\Models\DashboardStat;


class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data pertama dari database
        $dbStat = DashboardStat::first();

        // Fallback nilai jika database masih kosong
        $totalSubmissions = $dbStat->total_submissions ?? 128;
        $approved         = $dbStat->approved ?? 96;
        $inProgress       = $dbStat->in_progress ?? 21;
        $revisionRejected = $dbStat->revision_rejected ?? 11;
        $avgProcessDays   = $dbStat->avg_processing_days ?? 14;

        // Formats array untuk loop @foreach ($stats as $stat) di Blade
        $stats = [
            [
                'value' => $totalSubmissions,
                'label' => 'Total Pengajuan',
                'note'  => 'Sejak awal',
            ],
            [
                'value' => $approved,
                'label' => 'Disetujui',
                'note'  => 'Ethical Clearance terbit',
            ],
            [
                'value' => $inProgress,
                'label' => 'Dalam Proses',
                'note'  => 'Sedang ditelaah',
            ],
            [
                'value' => $revisionRejected,
                'label' => 'Revisi/Ditolak',
                'note'  => 'Perlu perbaikan',
            ],
        ];

        // Format data tren 12 bulan
        $trend = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'values' => $dbStat->trend_values ?? [4, 6, 5, 9, 7, 11, 8, 10, 13, 12, 14, 18],
        ];

        // Format data breakdown kategori
        $categoryBreakdown = [
            [
                'label' => 'KEPK (Kesehatan)',
                'value' => $dbStat->kepk_health_count ?? 60,
            ],
            [
                'label' => 'KEPSH (Sosial Humaniora)',
                'value' => $dbStat->kepsh_social_count ?? 40,
            ],
        ];

        return view('dashboard.index', compact('stats', 'trend', 'categoryBreakdown', 'avgProcessDays'));
    }
}