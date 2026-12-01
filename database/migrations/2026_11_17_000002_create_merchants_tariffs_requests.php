<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchants', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_pengguna')->unique()->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $t->char('nik', 16)->unique();
            $t->string('nama', 150);
            $t->string('npwrd', 50)->nullable()->unique();
            $t->string('foto_ktp'); // path di disk PRIVATE
            $t->text('alamat')->nullable();
            $t->string('whatsapp', 20)->nullable();
            $t->string('komoditas', 100)->nullable();
            $t->enum('status_verifikasi', ['tertunda', 'terverifikasi', 'ditolak'])->default('tertunda');
            $t->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $t->timestamp('diverifikasi_pada')->nullable();
            $t->text('catatan_verifikasi')->nullable(); // TAMBAHAN: alasan penolakan KTP
            $t->jejak();
        });

        Schema::create('retribution_tariffs', function (Blueprint $t) {
            $t->id();
            $t->enum('kelas_pasar', ['I', 'II', 'III']);
            $t->enum('jenis_fasilitas', ['toko', 'kios', 'los', 'pelataran']);
            $t->decimal('tarif_per_m2', 14, 2);
            $t->enum('jenis_periode', ['bulanan'])->default('bulanan');
            $t->date('berlaku_dari');
            $t->date('berlaku_sampai')->nullable();
            $t->text('dasar_hukum')->nullable();
            $t->jejak();
            $t->unique(['kelas_pasar', 'jenis_fasilitas', 'jenis_periode', 'berlaku_dari'], 'uq_tariff_start');
            $t->index(['kelas_pasar', 'jenis_fasilitas', 'berlaku_dari', 'berlaku_sampai'], 'idx_tariff_lookup');
        });

        // FK id_izin_saat_ini -> permits ditambahkan di migrasi berikutnya (referensi melingkar).
        Schema::create('rental_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_pengguna')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('id_slot')->constrained('market_slots')->cascadeOnUpdate()->restrictOnDelete();
            $t->unsignedBigInteger('id_izin_saat_ini')->nullable();
            $t->enum('jenis_pengajuan', ['baru', 'perpanjangan'])->default('baru');
            $t->enum('status', ['tertunda', 'disetujui', 'ditolak', 'dibatalkan'])->default('tertunda');
            $t->timestamp('diajukan_pada')->useCurrent();
            $t->foreignId('disetujui_oleh')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $t->timestamp('disetujui_pada')->nullable();
            $t->text('alasan_penolakan')->nullable();
            $t->jejak();
            $t->index(['id_slot', 'status'], 'idx_requests_slot_status');
            $t->index(['id_pengguna', 'status'], 'idx_requests_user_status');
            $t->index('id_izin_saat_ini', 'idx_requests_current_permit');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_requests');
        Schema::dropIfExists('retribution_tariffs');
        Schema::dropIfExists('merchants');
    }
};
