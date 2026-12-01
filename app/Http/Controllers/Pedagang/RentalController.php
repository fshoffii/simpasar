<?php

namespace App\Http\Controllers\Pedagang;

use App\Http\Controllers\Controller;
use App\Models\Market;
use App\Models\MarketSlot;
use App\Models\RentalRequest;
use App\Services\RentalService;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function __construct(private RentalService $rental)
    {
    }

    public function lapak(Request $r)
    {
        $slots = MarketSlot::with('zone.market')->where('status_hunian', 'kosong')->where('status_kondisi', 'baik')
            ->whereHas('zone.market', fn ($q) => $q->where('status', 'aktif')->when($r->pasar, fn ($w) => $w->where('markets.id', $r->pasar)))
            ->when($r->jenis, fn ($q) => $q->where('jenis_fasilitas', $r->jenis))
            ->orderBy('id_zona')->orderBy('kode_slot')->paginate(20)->withQueryString();

        return view('pedagang.lapak', ['slots' => $slots, 'pasar' => Market::where('status', 'aktif')->get()]);
    }

    public function index()
    {
        $reqs = RentalRequest::with('slot.zone.market', 'skrd.permit', 'skrd.payments')
            ->where('id_pengguna', auth()->id())
            ->latest('id')
            ->get();

        // Otomatis sinkronkan status pembayaran dengan Midtrans jika ada SKRD belum_dibayar
        foreach ($reqs as $r) {
            if ($r->skrd && $r->skrd->status === 'belum_dibayar') {
                $this->rental->sinkronkanSkrd($r->skrd);
            }
        }

        return view('pedagang.pengajuan', [
            'reqs' => RentalRequest::with('slot.zone.market', 'skrd.permit', 'skrd.payments')
                ->where('id_pengguna', auth()->id())
                ->latest('id')
                ->get(),
        ]);
    }

    public function ajukan(Request $r)
    {
        $d = $r->validate(['id_slot' => 'required|exists:market_slots,id']);

        try {
            $skrd = $this->rental->ajukanBaru($r->user(), (int) $d['id_slot']);

            return redirect()->route('skrd.show', $skrd)->with('ok', 'Lapak berhasil dipilih. SKRD telah diterbitkan.');
        } catch (\App\Services\DomainException $e) {
            return back()->withErrors(['aksi' => $e->getMessage()])->withInput();
        }
    }

    public function perpanjang(Request $r)
    {
        return $this->jalankan(fn () => $this->rental->ajukanPerpanjangan($r->user()), 'Permohonan perpanjangan diajukan.', route('pedagang.pengajuan'));
    }

    public function batal(Request $r, RentalRequest $rentalRequest)
    {
        return $this->jalankan(fn () => $this->rental->batalkan($rentalRequest, $r->user()), 'Permohonan dibatalkan.');
    }

    public function izin()
    {
        $m = auth()->user()->merchant;
        $izin = $m ? $m->permits()->with('slot.zone.market')->latest('id')->get() : collect();

        return view('pedagang.izin', ['izin' => $izin]);
    }
}
