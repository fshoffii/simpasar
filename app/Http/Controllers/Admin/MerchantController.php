<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\UserDeletionRequest;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class MerchantController extends Controller
{
    public function index(Request $r)
    {
        $status = $r->query('status', 'tertunda');
        $list = Merchant::with('user')->when($status !== 'semua', fn ($q) => $q->where('status_verifikasi', $status))->latest('id')->paginate(20)->withQueryString();

        return view('admin.pedagang', ['list' => $list, 'status' => $status]);
    }

    public function verifikasi(Request $r, Merchant $merchant)
    {
        $d = $r->validate(['aksi' => 'required|in:terima,tolak', 'catatan' => 'required_if:aksi,tolak|nullable|string|max:500']);
        $lama = ['status' => $merchant->status_verifikasi];
        $merchant->update([
            'status_verifikasi' => $d['aksi'] === 'terima' ? 'terverifikasi' : 'ditolak',
            'diverifikasi_oleh' => $r->user()->id, 'diverifikasi_pada' => now(), 'catatan_verifikasi' => $d['catatan'] ?? null,
        ]);
        AuditLogger::catat('pedagang.verifikasi', $merchant, $lama, ['status' => $merchant->status_verifikasi]);

        return back()->with('ok', 'Verifikasi disimpan.');
    }

    /** Admin hanya MENGAJUKAN penghapusan; Super Admin yang memutuskan. */
    public function ajukanHapus(Request $r, Merchant $merchant)
    {
        $d = $r->validate(['alasan' => 'required|string|max:500']);
        $ada = UserDeletionRequest::where('id_pengguna', $merchant->id_pengguna)->where('status', 'tertunda')->exists();
        if ($ada) {
            return back()->withErrors(['aksi' => 'Sudah ada permohonan tertunda untuk akun ini.']);
        }
        $req = UserDeletionRequest::create(['id_pengguna' => $merchant->id_pengguna, 'diminta_oleh' => $r->user()->id, 'alasan' => $d['alasan']]);
        AuditLogger::catat('akun.hapus_diajukan', $req);

        return back()->with('ok', 'Permohonan penghapusan akun dikirim ke Super Admin.');
    }
}
