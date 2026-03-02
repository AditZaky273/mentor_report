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
        // For SQLite, dropping multiple columns requires a table recreation
        Schema::dropIfExists('schedules');

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bimbingan_class_id')->constrained('bimbingan_classes')->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bimbingan_class_id')->constrained('bimbingan_classes')->cascadeOnDelete();
            $table->date('scheduled_date');
            $table->time('time_start')->nullable();
            $table->time('time_end')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
};
