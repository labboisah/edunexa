<?php

namespace App\Services;

use KernelBridge\LicensingClient\Services\DeploymentProfile;
use KernelBridge\LicensingClient\Services\LicenseCacheService;

final class ProductEntitlements
{
    public function ensureModule(string $module): void
    {
        if (! app(DeploymentProfile::class)->isClientMode()) {
            return;
        }

        $feature = config("entitlement_framework.module_capabilities.{$module}");
        abort_unless(is_string($feature), 500, 'The requested EduNexa module is not registered in the entitlement catalog.');
        abort_unless(app(LicenseCacheService::class)->hasFeature($feature), 403, 'This EduNexa module is not included in the active subscription.');
    }
}
