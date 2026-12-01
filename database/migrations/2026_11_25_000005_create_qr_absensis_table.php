<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // QR dibuat oleh user role "perusahaan" setelah wajah karyawan berhasil dikenali
        Schema::create('qr_absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawans')->cascadeOnDelete();
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kode_qr', 100)->unique();      // token unik yang di-encode ke QR
            $table->enum('tipe', ['masuk', 'pulang']);
            $table->date('tanggal');
            $table->decimal('face_match_score', 5, 4)->nullable(); // skor kecocokan wajah saat generate
            $table->timestamp('berlaku_sampai');
            $table->boolean('is_used')->default(false);
            $table->timestamp('used_at')->nullable();
            $table->timestamps();

            $table->index(['karyawan_id', 'tanggal', 'tipe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_absensis');
    }
};
