<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facility_reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_pedagang')->constrained('merchants')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('id_slot')->nullable()->constrained('market_slots')->cascadeOnUpdate()->nullOnDelete();
            $t->text('deskripsi');
            $t->enum('status', ['dilaporkan', 'diproses', 'selesai', 'ditolak'])->default('dilaporkan');
            $t->foreignId('ditangani_oleh')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $t->dateTime('dilaporkan_pada')->useCurrent();
            $t->dateTime('diselesaikan_pada')->nullable();
            $t->jejak();
            $t->index(['status', 'dilaporkan_pada'], 'idx_facility_reports_status');
        });

        Schema::create('facility_report_photos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_laporan_fasilitas')->constrained('facility_reports')->cascadeOnUpdate()->restrictOnDelete();
            $t->string('path_foto');
            $t->foreignId('diunggah_oleh')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $t->jejak(false);
        });

        Schema::create('ledger_entries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_pembayaran')->unique()->constrained('retribution_payments')->cascadeOnUpdate()->restrictOnDelete();
            $t->enum('jenis_entri', ['kredit', 'debit']);
            $t->decimal('jumlah', 14, 2);
            $t->string('nomor_referensi', 100)->nullable();
            $t->text('deskripsi')->nullable();
            $t->dateTime('dicatat_pada')->useCurrent();
            $t->jejak(false);
            $t->index('dicatat_pada', 'idx_ledger_recorded_at');
        });

        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_pengguna')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $t->string('aksi', 100);
            $t->string('nama_tabel', 100)->nullable();
            $t->unsignedBigInteger('id_rekaman')->nullable();
            $t->json('nilai_lama')->nullable();
            $t->json('nilai_baru')->nullable();
            $t->string('alamat_ip', 45)->nullable();
            $t->jejak(false);
            $t->index(['id_pengguna', 'dibuat_pada'], 'idx_audit_user_created');
            $t->index(['nama_tabel', 'id_rekaman'], 'idx_audit_record');
        });

        Schema::create('user_deletion_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_pengguna')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('diminta_oleh')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $t->text('alasan');
            $t->enum('status', ['tertunda', 'disetujui', 'ditolak'])->default('tertunda');
            $t->foreignId('diputuskan_oleh')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $t->dateTime('diputuskan_pada')->nullable();
            $t->jejak();
            $t->index(['status', 'dibuat_pada'], 'idx_deletion_status');
        });
    }

    public function down(): void
    {
        foreach (['user_deletion_requests', 'audit_logs', 'ledger_entries', 'facility_report_photos', 'facility_reports'] as $tb) {
            Schema::dropIfExists($tb);
        }
    }
};
