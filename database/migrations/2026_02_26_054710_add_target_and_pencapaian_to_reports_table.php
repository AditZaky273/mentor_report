<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->text('target_pembelajaran')->nullable()->after('bimbingan_name');
            $table->text('pencapaian')->nullable()->after('target_pembelajaran');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['target_pembelajaran', 'pencapaian']);
        });
    }
};
