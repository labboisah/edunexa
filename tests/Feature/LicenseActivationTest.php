<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureEduNexaModule;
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
        config(['app.mode' => 'client']);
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
        $this->assertSame('module_admission-and-enrollment', $cache->requestedFeature);
    }
}
