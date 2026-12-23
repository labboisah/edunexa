<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class RequestPerformanceTrace
{
    private const MAX_QUERY_FAMILIES = 10;

    private bool $active = false;
    private bool $livewire = false;
    private float $sampleRate = 0.0;
    private ?int $startedAt = null;
    private int $queryCount = 0;
    private float $databaseTimeMs = 0.0;
    private int $hydrations = 0;
    private array $queryFamilies = [];

    public function start(Request $request): void
    {
        $this->active = false;
        $this->startedAt = null;

        try {
            $sampleRate = round(min(1, max(0, (float) config('performance.trace_sample_rate', 0.10))), 4);
            $this->livewire = app(PerformanceRouteClassifier::class)->isLivewire($request);
            if (! config('performance.request_trace_enabled', false)
                || ! config('performance.trace_exclude_sensitive', true)
                || ($this->livewire && ! config('performance.trace_include_livewire', true))
                || $sampleRate <= 0
                || random_int(1, 1_000_000) > (int) round($sampleRate * 1_000_000)) {
                return;
            }

            $this->queryCount = 0;
            $this->databaseTimeMs = 0.0;
            $this->hydrations = 0;
            $this->queryFamilies = [];
            $this->sampleRate = $sampleRate;
            $this->startedAt = hrtime(true);
            $this->active = true;
        } catch (Throwable $exception) {
            $this->safeWarning('edunexa.performance.start_failed', $exception);
        }
    }

    public function recordDatabaseQuery(string $sql, float $durationMs): void
    {
        if (! $this->active || ! config('performance.trace_include_database', true)) {
            return;
        }

        $this->queryCount++;
        $this->databaseTimeMs += $durationMs;
        $normalized = preg_replace("/'(?:''|\\\\.|[^'])*'/s", '?', $sql) ?? $sql;
        $normalized = preg_replace('/--[^\r\n]*|#[^\r\n]*|\/\*.*?\*\//s', ' ', $normalized) ?? $normalized;
        $normalized = preg_replace('/(?<![A-Za-z0-9_$])\d+(?:\.\d+)?(?![A-Za-z0-9_$])/', '?', $normalized) ?? $normalized;
        $normalized = strtolower(preg_replace('/\s+/', ' ', trim($normalized)) ?? strtolower(trim($normalized)));
        preg_match('/^\s*(select|insert|update|delete|replace|create|alter|drop|truncate|with)\b/i', $normalized, $operationMatch);
        $operation = strtoupper($operationMatch[1] ?? 'OTHER');
        preg_match_all(
            '~\b(?:from|join|update|into|table)\s+(?:`([^`]+)`|"([^"]+)"|([A-Za-z0-9_$]+))(?:\s*\.\s*(?:`([^`]+)`|"([^"]+)"|([A-Za-z0-9_$]+)))?~i',
            $normalized,
            $matches,
            PREG_SET_ORDER,
        );
        $tables = [];
        foreach ($matches as $match) {
            $table = $match[4] ?? $match[5] ?? $match[6] ?? $match[1] ?? $match[2] ?? $match[3] ?? null;
            if (is_string($table) && preg_match('/^[A-Za-z0-9_$]+$/', $table)) {
                $tables[] = strtolower($table);
            }
        }
        $tables = array_values(array_unique($tables));
        sort($tables);
        $fingerprint = substr(hash_hmac('sha256', $normalized, (string) config('app.key')), 0, 16);
        $key = $operation.'|'.implode(',', $tables).'|'.$fingerprint;
        if (! isset($this->queryFamilies[$key])) {
            $this->queryFamilies[$key] = [
                'operation' => $operation,
                'tables' => $tables,
                'fingerprint' => $fingerprint,
                'count' => 0,
                'total_time_ms' => 0.0,
                'max_time_ms' => 0.0,
            ];
        }
        $this->queryFamilies[$key]['count']++;
        $this->queryFamilies[$key]['total_time_ms'] += $durationMs;
        $this->queryFamilies[$key]['max_time_ms'] = max($this->queryFamilies[$key]['max_time_ms'], $durationMs);
    }

    public function recordLivewireHydration(): void
    {
        if ($this->active && $this->livewire && config('performance.trace_include_livewire', true)) {
            $this->hydrations++;
        }
    }

    public function finish(Request $request, Response $response): void
    {
        if (! $this->active || $this->startedAt === null) {
            return;
        }

        try {
            $classifier = app(PerformanceRouteClassifier::class);
            $this->livewire = $classifier->isLivewire($request);
            if ($this->livewire && ! config('performance.trace_include_livewire', true)) {
                return;
            }

            uasort($this->queryFamilies, static fn (array $a, array $b): int => $b['total_time_ms'] <=> $a['total_time_ms']);
            $families = array_slice(array_values($this->queryFamilies), 0, self::MAX_QUERY_FAMILIES);
            foreach ($families as &$family) {
                $family['total_time_ms'] = round($family['total_time_ms'], 2);
                $family['max_time_ms'] = round($family['max_time_ms'], 2);
            }
            unset($family);

            DB::table('performance_request_samples')->insert([
                'route_name' => mb_substr((string) ($request->route()?->getName() ?? 'unnamed'), 0, 255),
                'method' => mb_substr($request->method(), 0, 10),
                'module_group' => $classifier->group($request->route()?->getName(), $this->livewire),
                'status_code' => $response->getStatusCode(),
                'duration_ms' => round((hrtime(true) - $this->startedAt) / 1_000_000, 2),
                'database_query_count' => config('performance.trace_include_database', true) ? $this->queryCount : null,
                'database_time_ms' => config('performance.trace_include_database', true) ? round($this->databaseTimeMs, 2) : null,
                'livewire_component_hydration_count' => $this->hydrations,
                'is_livewire' => $this->livewire,
                'sample_rate' => $this->sampleRate,
                'query_families' => config('performance.trace_include_database', true) ? json_encode($families, JSON_THROW_ON_ERROR) : null,
                'recorded_at' => now()->toDateTimeString(),
            ]);
        } catch (Throwable $exception) {
            $this->safeWarning('edunexa.performance.persistence_failed', $exception);
        } finally {
            $this->active = false;
        }
    }

    private function safeWarning(string $event, Throwable $exception): void
    {
        try {
            Log::warning($event, ['exception' => $exception::class]);
        } catch (Throwable) {
            // Telemetry failures must not interrupt application work.
        }
    }
}
