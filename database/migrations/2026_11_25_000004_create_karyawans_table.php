<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('divisi_id')->constrained('divisis')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('jabatan_id')->constrained('jabatans')->cascadeOnUpdate()->restrictOnDelete();

            // Identitas
            $table->string('nik', 30)->unique();              // nomor induk karyawan
            $table->string('kode_karyawan', 30)->unique();    // kode unik dasar pembuatan QR
            $table->string('nama_lengkap', 150);
            $table->string('email')->nullable()->unique();
            $table->string('no_telepon', 20)->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('foto')->nullable();

            // Kepegawaian
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable();
            $table->enum('status_kerja', ['tetap', 'kontrak', 'magang', 'harian'])->default('tetap');
            $table->enum('status', ['aktif', 'nonaktif', 'resign'])->default('aktif');
            $table->decimal('gaji_pokok', 15, 2)->nullable(); // override gaji jabatan bila perlu

            // Status registrasi wajah
            $table->boolean('wajah_terdaftar')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });

        // Data wajah (bisa lebih dari satu sampel per karyawan agar pencocokan lebih akurat)
        Schema::create('karyawan_wajahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawans')->cascadeOnDelete();
            $table->json('face_descriptor');          // vektor embedding wajah (mis. 128 float dari face-api.js)
            $table->string('foto_path')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->index('karyawan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawan_wajahs');
        Schema::dropIfExists('karyawans');
    }
};
