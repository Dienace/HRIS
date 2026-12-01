<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pinjamans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawans')->cascadeOnDelete();
            $table->string('kode_pinjaman', 30)->unique();
            $table->date('tanggal_pengajuan');
            $table->decimal('jumlah_pinjaman', 15, 2);
            $table->unsignedSmallInteger('tenor_bulan');
            $table->decimal('cicilan_per_bulan', 15, 2);
            $table->decimal('sisa_pinjaman', 15, 2);
            $table->text('keperluan')->nullable();
            $table->enum('status', ['pending', 'disetujui', 'ditolak', 'berjalan', 'lunas'])->default('pending');
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('tanggal_disetujui')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });

        Schema::create('pinjaman_cicilans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pinjaman_id')->constrained('pinjamans')->cascadeOnDelete();
            $table->unsignedSmallInteger('cicilan_ke');
            $table->date('jatuh_tempo');
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal_bayar')->nullable();
            $table->enum('status', ['belum_bayar', 'lunas'])->default('belum_bayar');
            $table->timestamps();

            $table->unique(['pinjaman_id', 'cicilan_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjaman_cicilans');
        Schema::dropIfExists('pinjamans');
    }
};
