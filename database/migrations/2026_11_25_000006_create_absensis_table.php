<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawans')->cascadeOnDelete();
            $table->date('tanggal');

            // Absen masuk
            $table->time('jam_masuk')->nullable();
            $table->foreignId('qr_masuk_id')->nullable()->constrained('qr_absensis')->nullOnDelete();
            $table->decimal('skor_wajah_masuk', 5, 4)->nullable();
            $table->string('foto_masuk')->nullable();

            // Absen pulang
            $table->time('jam_pulang')->nullable();
            $table->foreignId('qr_pulang_id')->nullable()->constrained('qr_absensis')->nullOnDelete();
            $table->decimal('skor_wajah_pulang', 5, 4)->nullable();
            $table->string('foto_pulang')->nullable();

            $table->enum('status', ['hadir', 'terlambat', 'izin', 'sakit', 'cuti', 'alfa'])->default('hadir');
            $table->unsignedInteger('menit_terlambat')->default(0);
            $table->unsignedInteger('total_menit_kerja')->default(0);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['karyawan_id', 'tanggal']);
            $table->index('tanggal');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
