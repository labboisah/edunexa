<?php

namespace App\Services;

final class ProductEntitlementCatalog
{
    public function catalog(): array
    {
        $modules = (array) config('entitlement_framework.modules', []);
        $groups = (array) config('entitlement_framework.module_groups', []);
        $moduleCapabilities = (array) config('entitlement_framework.module_capabilities', []);
        $limitCapabilities = (array) config('entitlement_framework.limit_capabilities', []);
        $groupedModules = array_merge(...array_values($groups));
        $moduleKeys = array_keys($modules);
        sort($groupedModules);
        sort($moduleKeys);

        if ($groupedModules !== $moduleKeys || array_diff($moduleKeys, array_keys($moduleCapabilities)) !== []) {
            throw new \LogicException('Every EduNexa entitlement module must be grouped exactly once and have a stable module capability.');
        }

        $packages = [];
        $seenCapabilities = [];
        foreach ($groups as $packageKey => $moduleSlugs) {
            $packageModules = [];
            foreach ($moduleSlugs as $moduleSlug) {
                $module = $modules[$moduleSlug] ?? null;
                $moduleGrant = $moduleCapabilities[$moduleSlug] ?? null;
                if (! is_array($module) || ! is_string($moduleGrant)) {
                    throw new \LogicException("EduNexa entitlement module '$moduleSlug' is missing its definition or grant key.");
                }

                $capabilities = [$this->capability($moduleGrant, $module['description'] ?? '')];
                foreach ((array) ($module['features'] ?? []) as $feature) {
                    $featureKey = 'edunexa.feature.'.$moduleSlug.'.'.($feature['key'] ?? '');
                    $capabilities[] = $this->capability($featureKey, $feature['description'] ?? '');
                }

                foreach ($capabilities as $capability) {
                    if (isset($seenCapabilities[$capability['key']])) {
                        throw new \LogicException("Duplicate EduNexa entitlement capability '{$capability['key']}'.");
                    }
                    $seenCapabilities[$capability['key']] = true;
                }

                $packageModules[] = ['key' => $moduleSlug, 'capabilities' => $capabilities];
            }
            $packages[] = ['key' => $packageKey, 'modules' => $packageModules];
        }

        $limits = [];
        foreach ($limitCapabilities as $key => $definition) {
            if (! is_string($key)
                || ! is_array($definition)
                || ! is_string($definition['unit'] ?? null)
                || ! is_string($definition['scope'] ?? null)
                || ! is_string($definition['description'] ?? null)) {
                throw new \LogicException('EduNexa limit capabilities need a stable key, unit, scope, and description.');
            }
            if (isset($seenCapabilities[$key])) {
                throw new \LogicException("Duplicate EduNexa entitlement capability '$key'.");
            }
            $seenCapabilities[$key] = true;
            $limits[] = ['key' => $key, 'type' => 'limit', 'unit' => $definition['unit'], 'scope' => $definition['scope'], 'description' => $definition['description']];
        }

        $packages[] = ['key' => 'subscription-limits', 'modules' => [[
            'key' => 'subscription-limits',
            'capabilities' => $limits,
        ]]];

        return [
            'schema_version' => (int) config('entitlement_framework.schema_version', 1),
            'product_code' => strtoupper((string) config('entitlement_framework.product_code', 'EDUNEXA')),
            'catalog_revision' => (int) config('entitlement_framework.catalog_revision', 1),
            'packages' => $packages,
            'plans' => [],
        ];
    }

    private function capability(string $key, string $description): array
    {
        if (! preg_match('/^[a-z][a-z0-9_.-]{0,127}$/D', $key) || strlen($description) > 500) {
            throw new \LogicException("Invalid EduNexa capability definition '$key'.");
        }

        return ['key' => $key, 'type' => 'capability', 'description' => $description];
    }
}
