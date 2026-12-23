<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use KernelBridge\LicensingClient\Services\DeploymentProfile;
use KernelBridge\LicensingClient\Services\LicenseCacheService;

class EnsureEduNexaModule
{
    public function handle(Request $request, Closure $next, $module)
    {
        if (! app(DeploymentProfile::class)->isClientMode()) {
            return $next($request);
        }

        $feature = config("entitlement_framework.module_capabilities.{$module}");
        abort_unless(is_string($feature), 500, 'The requested EduNexa module is not registered in the entitlement catalog.');
        if (app(LicenseCacheService::class)->hasFeature($feature)) {
            return $next($request);
        }

        abort(403, 'This EduNexa module is not included in the active subscription.');
    }
}
