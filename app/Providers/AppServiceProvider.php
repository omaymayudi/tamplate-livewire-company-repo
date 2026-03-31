<?php

namespace App\Providers;

use App\Models\Company;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\PermissionRegistrar;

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
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        Paginator::defaultView('vendor.pagination.tailwind');
        View::composer('*', function ($view) {
        $view->with('company', Company::instance());
    });

    }
}
