<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const FOREIGN_KEYS = [
        ['merchants', 'id_pengguna', 'users', null, 'cascade', 'restrict'],
        ['rental_requests', 'id_pengguna', 'users', null, 'cascade', 'restrict'],
        ['rental_requests', 'id_izin_saat_ini', 'permits', 'fk_requests_current_permit', 'null', 'restrict'],
        ['skrd_documents', 'id_pengajuan_sewa', 'rental_requests', null, 'cascade', 'restrict'],
        ['skrd_documents', 'id_pedagang', 'merchants', null, 'cascade', 'restrict'],
        ['skrd_documents', 'ditandatangani_oleh', 'users', null, 'cascade', 'restrict'],
        ['retribution_payments', 'id_skrd', 'skrd_documents', null, 'cascade', 'restrict'],
        ['permits', 'id_skrd', 'skrd_documents', null, 'cascade', 'restrict'],
        ['permits', 'id_pedagang', 'merchants', null, 'cascade', 'restrict'],
        ['permits', 'id_izin_sebelumnya', 'permits', 'fk_permits_previous', 'null', 'restrict'],
        ['permits', 'diterbitkan_oleh', 'users', null, 'cascade', 'restrict'],
        ['facility_reports', 'id_pedagang', 'merchants', null, 'cascade', 'restrict'],
        ['facility_report_photos', 'id_laporan_fasilitas', 'facility_reports', null, 'cascade', 'restrict'],
        ['facility_report_photos', 'diunggah_oleh', 'users', null, 'cascade', 'restrict'],
        ['ledger_entries', 'id_pembayaran', 'retribution_payments', null, 'cascade', 'restrict'],
        ['user_deletion_requests', 'id_pengguna', 'users', null, 'cascade', 'restrict'],
        ['user_deletion_requests', 'diminta_oleh', 'users', null, 'cascade', 'restrict'],
    ];

    public function up(): void
    {
        foreach (self::FOREIGN_KEYS as [$table, $column, $parent, $name, $onDelete]) {
            $this->replaceForeignKey($table, $column, $parent, $name, $onDelete);
        }
    }

    public function down(): void
    {
        foreach (self::FOREIGN_KEYS as [$table, $column, $parent, $name, $upAction, $downAction]) {
            $this->replaceForeignKey($table, $column, $parent, $name, $downAction);
        }
    }

    private function replaceForeignKey(string $tableName, string $column, string $parent, ?string $name, string $onDelete): void
    {
        Schema::table($tableName, function (Blueprint $table) use ($column, $name) {
            $table->dropForeign($name ?? [$column]);
        });

        Schema::table($tableName, function (Blueprint $table) use ($column, $parent, $name, $onDelete) {
            $foreign = $name ? $table->foreign($column, $name) : $table->foreign($column);
            $foreign->references('id')->on($parent)->cascadeOnUpdate();

            if ($onDelete === 'cascade') {
                $foreign->cascadeOnDelete();
            } elseif ($onDelete === 'null') {
                $foreign->nullOnDelete();
            } else {
                $foreign->restrictOnDelete();
            }
        });
    }
};
