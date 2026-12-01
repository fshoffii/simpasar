<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skrd_documents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_pengajuan_sewa')->unique()->constrained('rental_requests')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('id_pedagang')->constrained('merchants')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('id_pasar')->constrained('markets')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('id_slot')->constrained('market_slots')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('id_tarif')->constrained('retribution_tariffs')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('ditandatangani_oleh')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $t->string('snapshot_npwrd', 50);
            $t->string('snapshot_nama_wajib_retribusi', 150);   // TAMBAHAN: snapshot nama (sesuai penjelasan)
            $t->text('snapshot_alamat_wajib_retribusi')->nullable(); // TAMBAHAN
            $t->string('nomor_dokumen', 100)->unique();
            $t->unsignedInteger('urutan_dokumen');
            $t->string('snapshot_kode_pasar', 30);
            $t->string('snapshot_kode_slot', 50);
            $t->dateTime('diterbitkan_pada');
            $t->text('deskripsi_objek');
            $t->date('awal_periode');
            $t->date('akhir_periode');
            $t->enum('snapshot_kelas_pasar', ['I', 'II', 'III']);
            $t->decimal('tarif_per_m2', 14, 2);
            $t->decimal('luas_m2', 10, 2);
            $t->decimal('jumlah_total', 14, 2);
            $t->text('terbilang');
            $t->date('jatuh_tempo');
            $t->text('snapshot_rekening_pembayaran')->nullable();
            $t->json('snapshot_dasar_hukum')->nullable();
            $t->string('path_snapshot_tanda_tangan');
            $t->enum('status', ['belum_dibayar', 'dibayar', 'kedaluwarsa', 'dibatalkan'])->default('belum_dibayar');
            $t->jejak();
            $t->unique(['id_pasar', 'id_slot', 'urutan_dokumen'], 'uq_skrd_slot_sequence');
            $t->index(['id_pedagang', 'awal_periode', 'akhir_periode'], 'idx_skrd_merchant_period');
            $t->index(['id_pasar', 'status'], 'idx_skrd_market_status');
        });

        Schema::create('retribution_payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_skrd')->constrained('skrd_documents')->cascadeOnUpdate()->restrictOnDelete();
            $t->string('id_referensi', 100)->unique();
            $t->decimal('jumlah', 14, 2);
            $t->text('kode_qr')->nullable();
            $t->dateTime('dibuat_pada_qris');
            $t->dateTime('kedaluwarsa_pada');
            $t->dateTime('dibayar_pada')->nullable();
            $t->enum('status', ['tertunda', 'berhasil', 'kedaluwarsa', 'gagal'])->default('tertunda');
            $t->string('id_transaksi_penyedia', 150)->nullable()->unique();
            $t->jejak();
            $t->index(['id_skrd', 'status'], 'idx_payments_skrd_status');
        });

        Schema::create('permits', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_skrd')->unique()->constrained('skrd_documents')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('id_pedagang')->constrained('merchants')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('id_slot')->constrained('market_slots')->cascadeOnUpdate()->restrictOnDelete();
            $t->unsignedBigInteger('id_izin_sebelumnya')->nullable();
            $t->string('nomor_izin', 100)->unique();
            $t->date('tanggal_terbit');
            $t->date('berlaku_dari');
            $t->date('berlaku_sampai');
            $t->enum('status', ['aktif', 'kedaluwarsa', 'dicabut'])->default('aktif');
            $t->foreignId('diterbitkan_oleh')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $t->jejak();
            $t->foreign('id_izin_sebelumnya', 'fk_permits_previous')->references('id')->on('permits')->cascadeOnUpdate()->restrictOnDelete();
            $t->index(['id_pedagang', 'status'], 'idx_permits_merchant_status');
            $t->index(['id_slot', 'status'], 'idx_permits_slot_status');
        });

        Schema::table('rental_requests', function (Blueprint $t) {
            $t->foreign('id_izin_saat_ini', 'fk_requests_current_permit')->references('id')->on('permits')->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('rental_requests', fn (Blueprint $t) => $t->dropForeign('fk_requests_current_permit'));
        Schema::dropIfExists('permits');
        Schema::dropIfExists('retribution_payments');
        Schema::dropIfExists('skrd_documents');
    }
};
