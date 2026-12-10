<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardStat extends Model
{
    protected $fillable = [
        'total_submissions',
        'approved',
        'in_progress',
        'revision_rejected',
        'avg_processing_days',
        'trend_values',
        'kepk_health_count',
        'kepsh_social_count',
    ];

    protected function casts(): array
    {
        return [
            'trend_values' => 'array',
        ];
    }
}
