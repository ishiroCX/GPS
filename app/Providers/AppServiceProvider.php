<?php

namespace App\Providers;

use App\Models\Device;
use App\Models\Location;
use App\Policies\DevicePolicy;
use App\Policies\LocationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::policy(Device::class, DevicePolicy::class);
        Gate::policy(Location::class, LocationPolicy::class);
    }
}
