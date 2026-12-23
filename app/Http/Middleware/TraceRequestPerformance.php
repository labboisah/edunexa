<?php

namespace App\Http\Middleware;

use App\Services\RequestPerformanceTrace;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class TraceRequestPerformance
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('performance.request_trace_enabled', false)) {
            try {
                app(RequestPerformanceTrace::class)->start($request);
            } catch (Throwable $exception) {
                try {
                    Log::warning('edunexa.performance.start_failed', ['exception' => $exception::class]);
                } catch (Throwable) {
                    // Performance capture must never stop an application request.
                }
            }
        }

        return $next($request);
    }
}
