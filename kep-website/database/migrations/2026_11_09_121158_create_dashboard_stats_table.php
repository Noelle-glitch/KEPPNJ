
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dashboard_stats', function (Blueprint $table) {
            $table->integer('total_submissions')->default(128);
            $table->integer('approved')->default(96);
            $table->integer('in_progress')->default(21);
            $table->integer('revision_rejected')->default(11);
            $table->integer('avg_processing_days')->default(14);
            $table->json('trend_values')->nullable();
            $table->integer('kepk_health_count')->default(60);
            $table->integer('kepsh_social_count')->default(40);
        });
    }

    public function down(): void
    {
        Schema::table('dashboard_stats', function (Blueprint $table) {
            $table->dropColumn([
                'total_submissions',
                'approved',
                'in_progress',
                'revision_rejected',
                'avg_processing_days',
                'trend_values',
                'kepk_health_count',
                'kepsh_social_count',
            ]);
        });
    }
};
