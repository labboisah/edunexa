<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureEduNexaModule;
use App\Services\ProductEntitlements;
use Illuminate\Http\Request;
use KernelBridge\LicensingClient\Services\LicenseCacheService;
use Tests\TestCase;

class LicenseActivationTest extends TestCase
{
    public function test_edunexa_activation_entry_uses_the_package_installation_page(): void
    {
        config(['kernelbridge-licensing.product_code' => 'EDUNEXA']);
        $this->get('/setup/license')
            ->assertOk()
            ->assertSee('Activate your EduNexa installation.')
            ->assertSee('name="license_key"', false)
            ->assertSee(route('setup.license.activate'));

        $this->get('/setup/licence')->assertOk()->assertSee('Activate your EduNexa installation.');
    }

    public function test_edunexa_module_middleware_uses_package_entitlements(): void
    {
        config(['kernelbridge-licensing.deployment.mode' => 'client']);
        $cache = new class
        {
            public ?string $requestedFeature = null;

            public function hasFeature(string $feature): bool
            {
                $this->requestedFeature = $feature;

                return true;
            }
        };
        $this->app->instance(LicenseCacheService::class, $cache);

        $response = (new EnsureEduNexaModule)->handle(
            Request::create('/admission/applications'),
            fn () => response('allowed'),
            'admission-and-enrollment',
        );

        $this->assertSame('allowed', $response->getContent());
        $this->assertSame('edunexa.module.admission-and-enrollment', $cache->requestedFeature);
    }

    public function test_module_entitlement_denies_access_when_the_active_license_does_not_grant_it(): void
    {
        config(['kernelbridge-licensing.deployment.mode' => 'client']);
        $cache = new class
        {
            public function hasFeature(string $feature): bool
            {
                return false;
            }
        };
        $this->app->instance(LicenseCacheService::class, $cache);

        try {
            app(ProductEntitlements::class)->ensureModule('admission-and-enrollment');
            $this->fail('A module without an active license grant must be denied.');
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $exception) {
            $this->assertSame(403, $exception->getStatusCode());
        }
    }
}
