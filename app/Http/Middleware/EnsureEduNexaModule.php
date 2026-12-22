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
        $feature = 'module_'.$module;
        if (! app(DeploymentProfile::class)->isClientMode() || app(LicenseCacheService::class)->hasFeature($feature)) return $next($request);
        abort(403, 'This EduNexa module is not included in the active subscription.');
    }
}
