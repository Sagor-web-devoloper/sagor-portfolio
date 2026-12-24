<?php
namespace App\Providers;
use App\Models\Service;
use App\Support\Settings;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $servicesNav = collect();
            try {
                if (Schema::hasTable('services')) {
                    $servicesNav = Service::where('is_active', true)->orderBy('sort')->get();
                }
            } catch (\Throwable) { /* DB not ready (e.g. during install) */ }
            $view->with('settings', Settings::all());
            $view->with('servicesNav', $servicesNav);
        });
    }
}
