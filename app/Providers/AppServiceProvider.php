<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Affectation;
use App\Models\Retour;
use App\Observers\AffectationObserver;
use App\Observers\RetourObserver;

class AppServiceProvider extends ServiceProvider
{

    public function boot()
{
    Affectation::observe(AffectationObserver::class);



    Retour::observe(RetourObserver::class);
}

    /**F
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    
}
