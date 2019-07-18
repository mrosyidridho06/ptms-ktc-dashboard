<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Disposal;
use App\Observers\DisposalObserver;
use App\Models\Unit;
use App\Observers\UnitObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Disposal::observe(DisposalObserver::class);
        Unit::observe(UnitObserver::class);
    }
}
