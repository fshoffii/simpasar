<?php

namespace Tests\Feature;

use Modules\AccountDeletion\Models\UserDeletionRequest;
use Modules\Auth\Models\User;
use Modules\Auth\Services\ApiTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Concerns\MenyiapkanPasar;
use Tests\TestCase;

class ApiUsersDeletionTest extends TestCase
{
    use MenyiapkanPasar;
    use RefreshDatabase;

    public function test_admin_can_request_deletion_of_a_merchant_user(): void
    {
        $this->siapkanPasar();
        $pedagang = $this->buatPedagang();
        $token = app(ApiTokenService::class)->issue($this->admin)['token'];

        $this->withToken($token)->deleteJson('/api/v1/users/'.$pedagang->id, [
            'alasan' => 'Akun pedagang sudah tidak digunakan.',
        ])->assertCreated()
            ->assertJsonPath('data.id_pengguna', $pedagang->id)
            ->assertJsonPath('data.diminta_oleh', $this->admin->id)
            ->assertJsonPath('data.status', 'tertunda');

        $this->assertDatabaseHas('users', ['id' => $pedagang->id, 'status' => 'aktif']);
        $this->assertDatabaseHas('user_deletion_requests', [
            'id_pengguna' => $pedagang->id,
            'diminta_oleh' => $this->admin->id,
            'status' => 'tertunda',
        ]);

        $this->withToken($token)->deleteJson('/api/v1/users/'.$pedagang->id, [
            'alasan' => 'Permohonan duplikat.',
        ])->assertStatus(409);

        $this->assertDatabaseCount('user_deletion_requests', 1);
    }

    public function test_regular_user_cannot_request_deletion_of_another_account(): void
    {
        $this->siapkanPasar();
        $requester = $this->buatPedagang('requester@uji.test', 'terverifikasi', '3374010101010002');
        $target = $this->buatPedagang('target@uji.test', 'terverifikasi', '3374010101010003');
        $token = app(ApiTokenService::class)->issue($requester)['token'];

        $this->withToken($token)->deleteJson('/api/v1/users/'.$target->id, [
            'alasan' => 'Permintaan tanpa hak admin.',
        ])->assertForbidden();

        $this->assertDatabaseCount('user_deletion_requests', 0);
    }

    public function test_super_admin_approval_deletes_account_and_related_data(): void
    {
        $this->siapkanPasar();
        $pedagang = $this->buatPedagang();
        $ktpPath = $pedagang->merchant->foto_ktp;
        $photoPath = 'laporan/'.$pedagang->id.'.jpg';
        $snapshotPath = 'skrd-ttd/'.$pedagang->id.'.png';
        Storage::disk('local')->put($photoPath, 'photo content');
        Storage::disk('local')->put($snapshotPath, 'signature content');

        $report = $pedagang->merchant->facilityReports()->create([
            'id_slot' => $this->slot->id,
            'deskripsi' => 'Laporan terkait pedagang.',
        ]);
        $report->photos()->create([
            'path_foto' => $photoPath,
            'diunggah_oleh' => $pedagang->id,
        ]);

        $rentalRequestId = DB::table('rental_requests')->insertGetId([
            'id_pengguna' => $pedagang->id,
            'id_slot' => $this->slot->id,
            'jenis_pengajuan' => 'baru',
            'status' => 'disetujui',
            'diajukan_pada' => now(),
            'disetujui_oleh' => $this->admin->id,
            'disetujui_pada' => now(),
        ]);
        $tariffId = DB::table('retribution_tariffs')
            ->where('kelas_pasar', 'II')
            ->where('jenis_fasilitas', 'kios')
            ->value('id');
        $skrdId = DB::table('skrd_documents')->insertGetId([
            'id_pengajuan_sewa' => $rentalRequestId,
            'id_pedagang' => $pedagang->merchant->id,
            'id_pasar' => $this->pasar->id,
            'id_slot' => $this->slot->id,
            'id_tarif' => $tariffId,
            'ditandatangani_oleh' => $this->admin->id,
            'snapshot_npwrd' => 'NPWRD-TEST',
            'snapshot_nama_wajib_retribusi' => $pedagang->nama,
            'snapshot_alamat_wajib_retribusi' => 'Alamat uji',
            'nomor_dokumen' => 'SKRD-TEST-'.$pedagang->id,
            'urutan_dokumen' => 1,
            'snapshot_kode_pasar' => 'PSR-T',
            'snapshot_kode_slot' => 'A-1',
            'diterbitkan_pada' => now(),
            'deskripsi_objek' => 'Kios A-1',
            'awal_periode' => '2026-01-01',
            'akhir_periode' => '2026-01-31',
            'snapshot_kelas_pasar' => 'II',
            'tarif_per_m2' => 8000,
            'luas_m2' => 10,
            'jumlah_total' => 80000,
            'terbilang' => 'Delapan puluh ribu rupiah',
            'jatuh_tempo' => '2026-01-10',
            'snapshot_rekening_pembayaran' => 'Bank uji',
            'snapshot_dasar_hukum' => json_encode(['Peraturan uji']),
            'path_snapshot_tanda_tangan' => $snapshotPath,
            'status' => 'dibayar',
        ]);
        $paymentId = DB::table('retribution_payments')->insertGetId([
            'id_skrd' => $skrdId,
            'id_referensi' => 'PAYMENT-TEST-'.$pedagang->id,
            'jumlah' => 80000,
            'dimulai_pada' => now(),
            'kedaluwarsa_pada' => now()->addDay(),
            'dibayar_pada' => now(),
            'status' => 'berhasil',
        ]);
        DB::table('ledger_entries')->insert([
            'id_pembayaran' => $paymentId,
            'jenis_entri' => 'kredit',
            'jumlah' => 80000,
            'deskripsi' => 'Pembayaran uji',
            'dicatat_pada' => now(),
        ]);
        $permitId = DB::table('permits')->insertGetId([
            'id_skrd' => $skrdId,
            'id_pedagang' => $pedagang->merchant->id,
            'id_slot' => $this->slot->id,
            'nomor_izin' => 'IZIN-TEST-'.$pedagang->id,
            'tanggal_terbit' => '2026-01-01',
            'berlaku_dari' => '2026-01-01',
            'berlaku_sampai' => '2026-12-31',
            'status' => 'aktif',
            'diterbitkan_oleh' => $this->admin->id,
        ]);
        DB::table('rental_requests')->where('id', $rentalRequestId)->update([
            'id_izin_saat_ini' => $permitId,
        ]);

        $deletionRequest = UserDeletionRequest::create([
            'id_pengguna' => $pedagang->id,
            'diminta_oleh' => $this->admin->id,
            'alasan' => 'Akun pedagang tidak lagi digunakan.',
            'status' => 'tertunda',
        ]);

        $superAdmin = User::create([
            'nama' => 'Super Admin Uji',
            'email' => 'superadmin@uji.test',
            'kata_sandi' => 'rahasia123',
            'status' => 'aktif',
        ]);
        $superAdmin->assignRole('super_admin');
        $superAdminToken = app(ApiTokenService::class)->issue($superAdmin)['token'];
        app(ApiTokenService::class)->issue($pedagang);
        $this->assertDatabaseHas('api_tokens', ['id_pengguna' => $pedagang->id]);

        $this->withToken($superAdminToken)
            ->postJson('/api/v1/super-admin/deletion-requests/'.$deletionRequest->id.'/decision', [
                'aksi' => 'setujui',
            ])
            ->assertOk()
            ->assertJsonPath('data.id_pengguna', $pedagang->id)
            ->assertJsonPath('data.status', 'disetujui');

        $this->assertDatabaseMissing('users', ['id' => $pedagang->id]);
        $this->assertDatabaseMissing('merchants', ['id_pengguna' => $pedagang->id]);
        $this->assertDatabaseMissing('user_deletion_requests', ['id' => $deletionRequest->id]);
        $this->assertDatabaseMissing('facility_reports', ['id' => $report->id]);
        $this->assertDatabaseMissing('facility_report_photos', ['id_laporan_fasilitas' => $report->id]);
        $this->assertDatabaseMissing('rental_requests', ['id' => $rentalRequestId]);
        $this->assertDatabaseMissing('skrd_documents', ['id' => $skrdId]);
        $this->assertDatabaseMissing('retribution_payments', ['id' => $paymentId]);
        $this->assertDatabaseMissing('ledger_entries', ['id_pembayaran' => $paymentId]);
        $this->assertDatabaseMissing('permits', ['id' => $permitId]);
        $this->assertDatabaseMissing('api_tokens', ['id_pengguna' => $pedagang->id]);
        $this->assertDatabaseHas('audit_logs', [
            'id_pengguna' => $superAdmin->id,
            'aksi' => 'akun.hapus_diputuskan',
        ]);
        Storage::disk('local')->assertMissing($ktpPath);
        Storage::disk('local')->assertMissing($photoPath);
        Storage::disk('local')->assertMissing($snapshotPath);
    }
}
