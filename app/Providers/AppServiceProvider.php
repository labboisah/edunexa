<?php

namespace App\Providers;

use App\Models\SectionClassStudent;
use App\Services\Finance\ApplyAdvancePayments;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
        foreach (glob(resource_path('views/vendor/jetstream/components/*.blade.php')) as $componentView) {
            $component = basename($componentView, '.blade.php');
            Blade::component('vendor.jetstream.components.'.$component, 'jet-'.$component);
        }

        SectionClassStudent::created(function (SectionClassStudent $enrolment) {
            app(ApplyAdvancePayments::class)->handle($enrolment);
        });
    }
}
