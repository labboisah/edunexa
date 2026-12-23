<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use KernelBridge\LicensingClient\Exceptions\KernelBridgeApiException;
use KernelBridge\LicensingClient\Exceptions\KernelBridgeUnavailableException;
use KernelBridge\LicensingClient\Services\LicenseActivationService;
use KernelBridge\LicensingClient\Services\LicenseCacheService;
use KernelBridge\LicensingClient\Services\LicenseVerificationService;

final class LicenseController extends Controller
{
    public function show(LicenseCacheService $cache): View
    {
        $productCode = strtoupper((string) config('kernelbridge-licensing.product_code'));
        $state = $productCode !== '' ? $cache->state() : null;

        return view('setup.license', [
            'state' => $state,
            'hasUsableLicense' => $state !== null && $cache->hasUsableLicense(),
            'activationReason' => $cache->activationRequirementReason(),
            'activationMessage' => $cache->activationRequirementMessage(),
            'productCode' => $productCode,
        ]);
    }

    public function activate(Request $request, LicenseActivationService $activation): RedirectResponse
    {
        
        $data = $request->validate([
            'license_key' => ['required', 'string', 'max:255'],
            'device_name' => ['required', 'string', 'max:255'],
            'platform_url' => ['required', 'url', 'max:2048'],
        ]);

        try {
            $activation->activate($data['license_key'], $data['device_name'], $data['platform_url']);
        } catch (KernelBridgeApiException|KernelBridgeUnavailableException|\LogicException $exception) {
           
            return back()->withInput($request->except('license_key'))->withErrors([
                'license_key' => $exception instanceof \LogicException
                    ? 'KernelBridge licensing configuration is incomplete. Check the API URL, product code, API token, and cache signing key.'
                    : $this->friendlyError($exception),
            ]);
        }

        $redirect = (string) config('kernelbridge-licensing.redirects.after_activation', '/');

        return redirect($redirect)->with('kernelbridge_license_status', 'License activated successfully.');
    }

    public function verify(LicenseVerificationService $verification): RedirectResponse
    {
        try {
            $verification->verify(true);
        } catch (KernelBridgeApiException|KernelBridgeUnavailableException $exception) {
            return back()->withErrors([
                'license_key' => $this->friendlyError($exception),
            ]);
        }

        return redirect()->route('setup.license.show')->with('kernelbridge_license_status', 'License verified successfully.');
    }

    public function deactivate(LicenseVerificationService $verification): RedirectResponse
    {
        try {
            $verification->deactivate();
        } catch (KernelBridgeApiException|KernelBridgeUnavailableException $exception) {
            return back()->withErrors([
                'license_key' => $this->friendlyError($exception),
            ]);
        }

        return redirect()->route('setup.license.show')->with('kernelbridge_license_status', 'License deactivated successfully.');
    }

    private function friendlyError(KernelBridgeApiException|KernelBridgeUnavailableException $exception): string
    {
        if ($exception instanceof KernelBridgeApiException && $exception->errorCode === 'activation_limit_reached') {
            return 'This license has reached its device activation limit. Deactivate another installation in KernelBridge before trying again.';
        }

        return $exception->getMessage();
    }
}
