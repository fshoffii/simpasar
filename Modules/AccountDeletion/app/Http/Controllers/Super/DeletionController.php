<?php

namespace Modules\AccountDeletion\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Modules\AccountDeletion\Models\UserDeletionRequest;
use Modules\Auth\Models\User;
use Modules\Core\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DeletionController extends Controller
{
    public function index()
    {
        return $this->responsView('accountdeletion::super.hapus-akun', ['list' => UserDeletionRequest::with('target', 'requester')->latest('id')->paginate(20)]);
    }

    public function putuskan(Request $r, UserDeletionRequest $req)
    {
        $d = $r->validate(['aksi' => 'required|in:setujui,tolak']);
        if ($req->status !== 'tertunda') {
            return $this->responsGagal('Sudah diputuskan.', 409);
        }

        $decision = DB::transaction(function () use ($req, $d, $r) {
            $target = $req->target;
            $targetId = $req->id_pengguna;
            $requestId = $req->getKey();
            $files = $d['aksi'] === 'setujui' ? $this->berkasTerkait($target) : [];

            $req->update(['status' => $d['aksi'] === 'setujui' ? 'disetujui' : 'ditolak', 'diputuskan_oleh' => $r->user()->id, 'diputuskan_pada' => now()]);

            if ($d['aksi'] === 'setujui') {
                $target->delete();
            }

            AuditLogger::catat('akun.hapus_diputuskan', $req, null, [
                'aksi' => $d['aksi'],
                'id_pengguna' => $targetId,
            ]);

            return [
                'id_permohonan' => $requestId,
                'id_pengguna' => $targetId,
                'status' => $d['aksi'] === 'setujui' ? 'disetujui' : 'ditolak',
                'files' => $files,
            ];
        });

        if ($decision['files']) {
            $disk = Storage::disk('local');
            $files = array_values(array_filter(
                array_unique($decision['files']),
                fn (string $path): bool => $disk->exists($path),
            ));

            if ($files && ! $disk->delete($files)) {
                throw new RuntimeException('Akun dihapus, tetapi berkas terkait gagal dihapus dari penyimpanan.');
            }
        }

        $message = $d['aksi'] === 'setujui'
            ? 'Akun dan seluruh data terkait berhasil dihapus.'
            : 'Permohonan penghapusan ditolak.';

        return $this->responsBerhasil($message, [
            'id_permohonan' => $decision['id_permohonan'],
            'id_pengguna' => $decision['id_pengguna'],
            'status' => $decision['status'],
        ]);
    }

    private function berkasTerkait(User $target): array
    {
        $files = array_filter([
            $target->path_tanda_tangan,
            $target->merchant?->foto_ktp,
        ]);
        $rentalRequestIds = DB::table('rental_requests')
            ->where('id_pengguna', $target->getKey())
            ->pluck('id');

        $skrdQuery = DB::table('skrd_documents')
            ->where('ditandatangani_oleh', $target->getKey());

        if ($target->merchant) {
            $skrdQuery->orWhere('id_pedagang', $target->merchant->getKey());
        }

        if ($rentalRequestIds->isNotEmpty()) {
            $skrdQuery->orWhereIn('id_pengajuan_sewa', $rentalRequestIds);
        }

        $files = array_merge($files, $skrdQuery->pluck('path_snapshot_tanda_tangan')->all());

        $photoQuery = DB::table('facility_report_photos')
            ->where('diunggah_oleh', $target->getKey());

        if ($target->merchant) {
            $reportIds = DB::table('facility_reports')
                ->where('id_pedagang', $target->merchant->getKey())
                ->pluck('id');

            if ($reportIds->isNotEmpty()) {
                $photoQuery->orWhereIn('id_laporan_fasilitas', $reportIds);
            }
        }

        return array_values(array_unique(array_merge(
            $files,
            $photoQuery->pluck('path_foto')->all(),
        )));
    }
}
