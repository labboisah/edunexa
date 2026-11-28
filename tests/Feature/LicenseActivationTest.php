<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureEduNexaModule;
use Illuminate\Http\Request;
use KernelBridge\LicensingClient\Services\LicenseCacheService;
use App\Http\Controllers\LicenseController;
use Tests\TestCase;

class LicenseActivationTest extends TestCase
{
    public function test_edunexa_activation_route_uses_the_app_controller_and_form(): void
    {
        config(['kernelbridge-licensing.product_code' => 'EDUNEXA']);
        $route = app('router')->getRoutes()->match(Request::create('/setup/license', 'GET'));

        $this->assertSame('setup.license', $route->getName());
        $this->assertSame(LicenseController::class, $route->getControllerClass());

        $this->get('/setup/license')
            ->assertOk()
            ->assertSee('Activate EduNexa')
            ->assertSee('name="license_key"', false)
            ->assertSee('Computer name')
            ->assertSee('EduNexa URL')
            ->assertSee(route('setup.license.activate'));

        $this->get('/setup/licence')->assertOk()->assertSee('Activate EduNexa');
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
