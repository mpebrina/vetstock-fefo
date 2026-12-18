<?php

namespace App\Providers;

use App\Models\StokObat;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewContract;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('components.pagination');

        View::composer(['layouts.app', 'dashboard'], function (ViewContract $view): void {
            $request = request();

            /** @var array{notifExpiredCount: int, notifWarningCount: int, notifikasiCount: int}|null $counts */
            $counts = $request->attributes->get('vetstock_notif_counts');

            if ($counts === null) {
                $today = now()->toDateString();
                $warningLimit = now()->addDays(30)->toDateString();

                $notifExpiredCount = StokObat::query()
                    ->aktif()
                    ->whereDate('tanggal_expired', '<=', $today)
                    ->count();

                $notifWarningCount = StokObat::query()
                    ->aktif()
                    ->whereDate('tanggal_expired', '>', $today)
                    ->whereDate('tanggal_expired', '<=', $warningLimit)
                    ->count();

                $counts = [
                    'notifExpiredCount' => $notifExpiredCount,
                    'notifWarningCount' => $notifWarningCount,
                    'notifikasiCount' => $notifExpiredCount + $notifWarningCount,
                ];

                $request->attributes->set('vetstock_notif_counts', $counts);
            }

            $view->with($counts);
        });
    }
}
