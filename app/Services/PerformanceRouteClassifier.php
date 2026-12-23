<?php

namespace App\Services;

use Illuminate\Http\Request;

final class PerformanceRouteClassifier
{
    public function groups(): array
    {
        return (array) config('performance.trace_groups', []);
    }

    public function isLivewire(Request $request): bool
    {
        return $request->hasHeader('X-Livewire')
            || str_ends_with((string) $request->route()?->getName(), 'livewire.update');
    }

    public function group(?string $routeName, bool $livewire = false): string
    {
        if ($livewire) {
            return 'livewire';
        }

        $route = strtolower($routeName ?? '');
        return match (true) {
            $this->matches($route, ['admission', 'student', 'guardian', 'application', 'promotion']) => 'admissions',
            $this->matches($route, ['exam', 'result', 'assessment', 'subject', 'teacher.class']) => 'academics',
            $this->matches($route, ['finance', 'payment', 'fee', 'invoice', 'epayment']) => 'finance',
            $this->matches($route, ['inventory', 'stock', 'sanitary']) => 'inventory',
            $this->matches($route, ['configuration', 'admin', 'superadmin', 'permission', 'role', 'user', 'welcome']) => 'administration',
            $this->matches($route, ['dashboard', 'welcome', 'home']) => 'core',
            default => 'core',
        };
    }

    public function normalizeGroup(?string $group): ?string
    {
        if ($group === null || trim($group) === '') {
            return null;
        }

        $normalized = strtolower(trim(preg_replace('/[\s_]+/', '-', $group) ?? $group));
        foreach ($this->groups() as $key => $label) {
            if ($normalized === $key || $normalized === strtolower(str_replace(' ', '-', $label))) {
                return $key;
            }
        }

        return null;
    }

    public function label(string $group): string
    {
        return (string) ($this->groups()[$group] ?? ucfirst(str_replace('-', ' ', $group)));
    }

    private function matches(string $route, array $terms): bool
    {
        foreach ($terms as $term) {
            if (preg_match('/(?:^|[.-])'.preg_quote($term, '/').'(?=[.-]|$)/', $route) === 1) {
                return true;
            }
        }

        return false;
    }
}
