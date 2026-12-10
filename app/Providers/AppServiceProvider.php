<?php

namespace App\Providers;

use App\Contracts\QrisGateway;
use App\Services\Qris\FakeQrisGateway;
use App\Services\Qris\MidtransQrisGateway;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Driver QRIS dipilih lewat config/simpasar.php. Tambahkan driver penyedia nyata di sini.
        $this->app->bind(QrisGateway::class, function () {
            $driver = config('simpasar.qris.driver');

            if ($driver === 'midtrans') {
                return new MidtransQrisGateway(
                    (string) config('simpasar.qris.midtrans.server_key'),
                    (bool) config('simpasar.qris.midtrans.is_production'),
                    (int) config('simpasar.qris.expiry_menit'),
                );
            }

            if ($this->app->environment('production')) {
                throw new \RuntimeException('QRIS_DRIVER=fake tidak boleh dipakai di production.');
            }

            return new FakeQrisGateway();
        });
    }

    public function boot(): void
    {
        // Markup paginasi sederhana (distyle di public/assets/simpasar.css), bukan varian Tailwind.
        Paginator::useBootstrapFour();

        // Kolom timestamp berbahasa Indonesia: dibuat_pada & diperbarui_pada.
        Blueprint::macro('jejak', function (bool $denganPembaruan = true) {
            /** @var Blueprint $this */
            $this->timestamp('dibuat_pada')->nullable()->useCurrent();
            if ($denganPembaruan) {
                $this->timestamp('diperbarui_pada')->nullable()->useCurrent()->useCurrentOnUpdate();
            }
        });

        // Super Admin lolos semua Gate/permission (role dari Spatie).
        Gate::before(fn ($user) => $user->hasRole('super_admin') ? true : null);
    }
}
