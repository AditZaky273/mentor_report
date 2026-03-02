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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_bimbingan');
            $table->string('bimbingan_name');
            $table->text('keterangan');
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('waktu_capture')->nullable();
            $table->longText('photo_base64')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
