<?php

namespace Modules\AccountDeletion\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Modules\AccountDeletion\Models\UserDeletionRequest;
use Modules\Auth\Models\User;
use Modules\Merchant\Models\Merchant;
use Modules\Core\Services\AuditLogger;
use Illuminate\Http\Request;

class DeletionRequestController extends Controller
{
    public function destroy(Request $request, User $user)
    {
        $merchant = $user->merchant;
        if (! $merchant) {
            return $this->responsGagal('Akun target bukan akun pedagang.', 422);
        }

        return $this->store($request, $merchant);
    }

    public function store(Request $request, Merchant $merchant)
    {
        $data = $request->validate(['alasan' => 'required|string|max:500']);
        $pending = UserDeletionRequest::where('id_pengguna', $merchant->id_pengguna)
            ->where('status', 'tertunda')
            ->exists();

        if ($pending) {
            return $this->responsGagal('Sudah ada permohonan tertunda untuk akun ini.', 409);
        }

        $deletionRequest = UserDeletionRequest::create([
            'id_pengguna' => $merchant->id_pengguna,
            'diminta_oleh' => $request->user()->id,
            'alasan' => $data['alasan'],
            'status' => 'tertunda',
        ]);
        AuditLogger::catat('akun.hapus_diajukan', $deletionRequest);

        return $this->responsBerhasil('Permohonan penghapusan akun dikirim ke Super Admin.', $deletionRequest, 201);
    }
}
