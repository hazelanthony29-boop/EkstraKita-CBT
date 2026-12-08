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
        Schema::dropIfExists('penilaian');

        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ekskul_id')->nullable()->constrained('ekstrakurikuler')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul', 150);
            $table->text('isi');
            $table->enum('level', ['Biasa', 'Penting', 'Mendesak'])->default('Biasa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengumuman');

        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('ekskul_id')->constrained('ekstrakurikuler')->cascadeOnDelete();
            $table->integer('nilai')->nullable();
            $table->string('predikat', 2)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }
};
