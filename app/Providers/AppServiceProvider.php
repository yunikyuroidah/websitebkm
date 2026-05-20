<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use App\Models\DataCompany;
use App\Session\CustomDatabaseSessionHandler;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        App::usePublicPath(base_path('../public_html'));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Session::extend('custom-database', function ($app) {
            $table = $app['config']['session.table'] ?? 'sessions';
            $lifetime = $app['config']['session.lifetime'];

            return new CustomDatabaseSessionHandler($table, $lifetime);
        });

        View::composer(['layouts.public', 'public.*', 'layouts.admin', 'admin.*'], function ($view): void {
            if (! Schema::hasTable('data_company')) {
                $view->with('dataCompany', null);
                return;
            }

            $view->with('dataCompany', DataCompany::singleton());
        });
    }
}
