<?php

namespace App\Providers;

use Spatie\Activitylog\Facades\Activity;
use Spatie\Activitylog\Contracts\Activity as ActivityContract;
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
        Activity::beforeLogging(function (ActivityContract $activity): void {

    if (app()->runningInConsole()) {
        return;
    }

    $activity->properties = $activity->properties->put(
        'ip',
        request()->ip()
    );

});
    }
}
