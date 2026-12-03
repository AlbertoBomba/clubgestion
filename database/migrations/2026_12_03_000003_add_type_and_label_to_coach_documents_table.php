<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coach_documents', function (Blueprint $table) {
            $table->string('type')->nullable();
            $table->string('label')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('coach_documents', function (Blueprint $table) {
            $table->dropColumn(['type', 'label']);
        });
    }
};
