<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('markets', function (Blueprint $t) {
            $t->id();
            $t->string('kode_pasar', 30)->unique();
            $t->string('nama', 150);
            $t->enum('kelas', ['I', 'II', 'III']);
            $t->text('alamat');
            $t->decimal('luas_m2', 12, 2)->nullable();
            $t->string('nama_uptd', 150)->nullable();
            $t->text('rekening_pembayaran')->nullable();
            $t->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $t->jejak();
        });

        // PERUBAHAN dari skema asli: kolom `peran` dihapus -> role dikelola Spatie Permission.
        // Ditambah `remember_token`. Nama kolom tetap berbahasa Indonesia.
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_pasar')->nullable()->constrained('markets')->cascadeOnUpdate()->restrictOnDelete();
            $t->string('nama', 100);
            $t->string('email', 150)->unique();
            $t->string('telepon', 20)->nullable()->unique();
            $t->string('kata_sandi');
            $t->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $t->string('path_tanda_tangan')->nullable();
            $t->timestamp('tanda_tangan_diperbarui_pada')->nullable();
            $t->rememberToken();
            $t->jejak();
            $t->index('id_pasar');
        });

        Schema::create('market_zones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_pasar')->constrained('markets')->cascadeOnUpdate()->restrictOnDelete();
            $t->string('nama_zona', 100);
            $t->text('deskripsi')->nullable();
            $t->jejak();
            $t->unique(['id_pasar', 'nama_zona'], 'uq_zone_name_per_market');
        });

        Schema::create('market_slots', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_zona')->constrained('market_zones')->cascadeOnUpdate()->restrictOnDelete();
            $t->string('kode_slot', 50);
            $t->string('nomor_slot', 50);
            $t->enum('jenis_fasilitas', ['toko', 'kios', 'los', 'pelataran']);
            $t->decimal('luas_m2', 10, 2);
            $t->enum('status_hunian', ['kosong', 'dipesan', 'dihuni'])->default('kosong');
            $t->enum('status_kondisi', ['baik', 'rusak', 'pemeliharaan'])->default('baik');
            $t->jejak();
            $t->unique(['id_zona', 'nomor_slot'], 'uq_slot_number_per_zone');
            $t->unique(['id_zona', 'kode_slot'], 'uq_slot_code_per_zone');
            $t->index(['id_zona', 'status_hunian', 'jenis_fasilitas'], 'idx_slots_availability');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('market_slots');
        Schema::dropIfExists('market_zones');
        Schema::dropIfExists('users');
        Schema::dropIfExists('markets');
    }
};
