<?php

namespace App\Providers;

use App\Services\NotificationService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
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
        if (app()->environment('production')) {
    \Illuminate\Support\Facades\URL::forceScheme('https');
}
        Paginator::defaultView('components.pagination');

        Blade::directive('qty', fn (string $expression): string => "<?php echo \App\Support\Qty::format({$expression}); ?>");

        View::composer(['layouts.app', 'dashboard'], function (ViewContract $view): void {
            $request = request();

            $data = $request->attributes->get('vetstock_notif_data');

            if ($data === null) {
                $data = app(NotificationService::class)->getSummaryForUser($request->user());
                $request->attributes->set('vetstock_notif_data', $data);
            }

            $view->with($data);
        });
    }
}
