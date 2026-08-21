<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

// week37の確認で追加
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        Blade::component('app-layout', \App\View\Components\AppLayout::class);

    // week37の確認で追加 // Eager Loadingができているかの確認
    //     DB::listen(function ($query) {
    //     Log::debug('SQL', [
    //         'sql' => $query->sql,
    //         'bindings' => $query->bindings,
    //         'time_ms' => $query->time,
    //     ]);
    // });
    }
}


