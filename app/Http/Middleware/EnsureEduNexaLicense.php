<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use KernelBridge\LicensingClient\Services\LicenseCacheService;

class EnsureEduNexaLicense
{
    public function handle(Request $request, Closure $next)
    {
        if (config('app.mode') !== 'client' || $request->routeIs('setup.license*', 'setup.licence*')) {
            return $next($request);
        }

        if (app(LicenseCacheService::class)->hasUsableLicense()) {
            return $next($request);
        }

        return redirect()->route('setup.license');
    }
}
