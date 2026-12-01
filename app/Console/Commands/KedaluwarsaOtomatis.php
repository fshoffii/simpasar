<?php

namespace App\Console\Commands;

use App\Models\MarketSlot;
use App\Models\Permit;
use App\Models\RetributionPayment;
use App\Models\SkrdDocument;
use App\Services\RentalService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class KedaluwarsaOtomatis extends Command
{
    protected $signature = 'simpasar:kedaluwarsa';
    protected $description = 'Kedaluwarsakan QRIS, SKRD lewat jatuh tempo, dan SIPT yang habis masa berlaku.';

    public function handle(RentalService $rental): int
    {
        RetributionPayment::where('status', 'tertunda')->where('kedaluwarsa_pada', '<', now())->update(['status' => 'kedaluwarsa']);

        SkrdDocument::where('status', 'belum_dibayar')->whereDate('jatuh_tempo', '<', now())->each(function ($skrd) use ($rental) {
            DB::transaction(function () use ($skrd, $rental) {
                $skrd->update(['status' => 'kedaluwarsa']);
                $rental->lepasSlotJikaBaru($skrd->rentalRequest);
            });
        });

        Permit::where('status', 'aktif')->whereDate('berlaku_sampai', '<', now())->each(function ($permit) {
            DB::transaction(function () use ($permit) {
                $permit->update(['status' => 'kedaluwarsa']);
                MarketSlot::whereKey($permit->id_slot)->update(['status_hunian' => 'kosong']);
            });
        });

        $this->info('Selesai.');

        return self::SUCCESS;
    }
}
