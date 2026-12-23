<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use KernelBridge\LicensingClient\Services\DeploymentProfile;
use KernelBridge\LicensingClient\Services\LicenseCacheService;

class EnsureEduNexaLicense
{
    public function handle(Request $request, Closure $next)
    {
        if (! app(DeploymentProfile::class)->isClientMode()
            || $request->routeIs('setup.license*', 'setup.licence*', 'kernelbridge.license.*', 'superadmin.subscription.*')) {
            return $next($request);
        }

        if (app(LicenseCacheService::class)->hasUsableLicense()) {
            return $next($request);
        }

        return redirect()->route('setup.license.show');
    }
}
