<?php

namespace App\Providers;

use App\Models\SectionClassStudent;
use App\Services\Finance\ApplyAdvancePayments;
use App\Services\RequestPerformanceTrace;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->scoped(RequestPerformanceTrace::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (config('performance.request_trace_enabled', false)) {
            $safeMonitor = static function (callable $callback, string $event): void {
                try {
                    $callback();
                } catch (Throwable $exception) {
                    try {
                        Log::warning($event, ['exception' => $exception::class]);
                    } catch (Throwable) {
                        // Monitoring must never break an application request.
                    }
                }
            };

            if (config('performance.trace_include_database', true)) {
                DB::listen(static function (QueryExecuted $query) use ($safeMonitor): void {
                    $safeMonitor(
                        static fn () => app(RequestPerformanceTrace::class)->recordDatabaseQuery($query->sql, $query->time),
                        'edunexa.performance.query_trace_failed',
                    );
                });
            }

            Event::listen(RequestHandled::class, static function (RequestHandled $event) use ($safeMonitor): void {
                $safeMonitor(
                    static fn () => app(RequestPerformanceTrace::class)->finish($event->request, $event->response),
                    'edunexa.performance.finish_failed',
                );
            });

            if (config('performance.trace_include_livewire', true)) {
                \Livewire\Livewire::listen('hydrate', static function () use ($safeMonitor): void {
                    $safeMonitor(
                        static fn () => app(RequestPerformanceTrace::class)->recordLivewireHydration(),
                        'edunexa.performance.livewire_trace_failed',
                    );
                });
            }
        }

        foreach (glob(resource_path('views/vendor/jetstream/components/*.blade.php')) as $componentView) {
            $component = basename($componentView, '.blade.php');
            Blade::component('vendor.jetstream.components.'.$component, 'jet-'.$component);
        }

        SectionClassStudent::created(function (SectionClassStudent $enrolment) {
            app(ApplyAdvancePayments::class)->handle($enrolment);
        });
    }
}
