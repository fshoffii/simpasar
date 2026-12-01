<?php

namespace App\Http\Controllers;

use App\Services\DomainException;
use Closure;

abstract class Controller
{
    /** Jalankan aksi bisnis; pelanggaran aturan -> kembali dengan pesan error ramah. */
    protected function jalankan(Closure $aksi, string $pesanSukses, ?string $ke = null)
    {
        try {
            $aksi();
        } catch (DomainException $e) {
            return back()->withErrors(['aksi' => $e->getMessage()])->withInput();
        }

        return ($ke ? redirect($ke) : back())->with('ok', $pesanSukses);
    }

    protected function idPasarAdmin(): int
    {
        $id = auth()->user()->id_pasar;
        abort_if(! $id, 403, 'Akun admin belum terikat ke pasar.');

        return $id;
    }
}
