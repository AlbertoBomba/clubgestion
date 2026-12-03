<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coach_profiles', function (Blueprint $table) {
            $table->foreignId('season_id')->nullable()->constrained()->nullOnDelete();
        });

        $today = now()->toDateString();
        $schoolIds = DB::table('coach_profiles')->distinct()->pluck('sports_school_id');
        foreach ($schoolIds as $schoolId) {
            $seasonId = DB::table('seasons')
                ->where('sports_school_id', $schoolId)
                ->whereNull('deleted_at')
                ->where('start_date', '<=', $today)
                ->where('end_date', '>=', $today)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->value('id');

            if ($seasonId !== null) {
                DB::table('coach_profiles')->where('sports_school_id', $schoolId)->update(['season_id' => $seasonId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('coach_profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('season_id');
        });
    }
};
