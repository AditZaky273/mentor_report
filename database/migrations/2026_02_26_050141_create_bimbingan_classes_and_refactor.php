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
        Schema::dropIfExists('bimbingan_classes');
        Schema::create('bimbingan_classes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas');
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->enum('jenis', ['Individu', 'Kelompok']);
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->foreignId('group_id')->nullable()->constrained('groups')->nullOnDelete();
            $table->enum('status', ['ACTIVE', 'CLOSED'])->default('ACTIVE');
            $table->timestamps();
        });

        // For SQLite compatibility when changing structural columns, dropping and recreating is safest.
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

        Schema::table('reports', function (Blueprint $table) {
            // Nullable because old loose reports won't have a class attached.
            // Avoid strict DB constraints for SQLite ALTER TABLE limits.
            $table->unsignedBigInteger('bimbingan_class_id')->nullable()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn('bimbingan_class_id');
        });

        Schema::dropIfExists('schedules');

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->enum('jenis', ['Individu', 'Kelompok']);
            $table->foreignId('student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->foreignId('group_id')->nullable()->constrained('groups')->nullOnDelete();
            $table->date('scheduled_date');
            $table->time('time_start')->nullable();
            $table->time('time_end')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::dropIfExists('bimbingan_classes');
    }
};
