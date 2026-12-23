<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

final class PerformanceReportService
{
    public function pruneExpired(): int
    {
        $cutoff = now()->subDays(max(1, (int) config('performance.trace_retention_days', 7)))->toDateTimeString();
        $deleted = 0;
        do {
            $ids = DB::table('performance_request_samples')->where('recorded_at', '<', $cutoff)->orderBy('id')->limit(1000)->pluck('id');
            if ($ids->isEmpty()) {
                break;
            }
            $deleted += DB::table('performance_request_samples')->whereIn('id', $ids)->delete();
        } while ($ids->count() === 1000);

        return $deleted;
    }

    public function analyze(Carbon $since, ?string $group, ?string $search, int $limit, string $sort): array
    {
        $routes = [];
        $sampleCount = 0;
        $databaseSamples = 0;

        DB::table('performance_request_samples')
            ->select(['id', 'route_name', 'module_group', 'is_livewire', 'sample_rate', 'duration_ms', 'status_code', 'database_query_count', 'database_time_ms', 'livewire_component_hydration_count', 'query_families'])
            ->where('recorded_at', '>=', $since->toDateTimeString())
            ->when($group, fn ($query) => $query->where('module_group', $group))
            ->when($search, fn ($query) => $query->where('route_name', 'like', '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%'))
            ->orderBy('id')
            ->chunkById(500, function ($samples) use (&$routes, &$sampleCount, &$databaseSamples): void {
                foreach ($samples as $sample) {
                    $sampleCount++;
                    $routeName = (string) $sample->route_name;
                    $groupKey = (string) $sample->module_group;
                    $isLivewire = (bool) $sample->is_livewire;
                    $key = $groupKey.'|'.$routeName.'|'.(int) $isLivewire;
                    $weight = 1 / max(0.0001, (float) $sample->sample_rate);
                    if (! isset($routes[$key])) {
                        $routes[$key] = [
                            'route_name' => $routeName,
                            'module_group' => $groupKey,
                            'is_livewire' => $isLivewire,
                            'samples' => 0,
                            'estimated_requests' => 0.0,
                            'latencies' => [],
                            'weighted_latency_total' => 0.0,
                            'estimated_total_time_ms' => 0.0,
                            'db_weight' => 0.0,
                            'weighted_db_time' => 0.0,
                            'weighted_db_queries' => 0.0,
                            'estimated_db_time_ms' => 0.0,
                            'estimated_db_queries' => 0.0,
                            'hydrations' => 0.0,
                            'status_counts' => [],
                            'families' => [],
                        ];
                    }

                    $route = &$routes[$key];
                    $duration = (float) $sample->duration_ms;
                    $route['samples']++;
                    $route['estimated_requests'] += $weight;
                    $route['latencies'][] = ['value' => $duration, 'weight' => $weight];
                    $route['weighted_latency_total'] += $duration * $weight;
                    $route['estimated_total_time_ms'] += $duration * $weight;
                    $route['hydrations'] += (int) $sample->livewire_component_hydration_count * $weight;
                    $status = (string) $sample->status_code;
                    $route['status_counts'][$status] = ($route['status_counts'][$status] ?? 0) + 1;

                    if ($sample->database_query_count !== null && $sample->database_time_ms !== null) {
                        $databaseSamples++;
                        $route['db_weight'] += $weight;
                        $route['weighted_db_time'] += (float) $sample->database_time_ms * $weight;
                        $route['weighted_db_queries'] += (int) $sample->database_query_count * $weight;
                        $route['estimated_db_time_ms'] += (float) $sample->database_time_ms * $weight;
                        $route['estimated_db_queries'] += (int) $sample->database_query_count * $weight;
                    }

                    foreach ($this->decodeJson($sample->query_families) as $family) {
                        if (! is_array($family)) {
                            continue;
                        }
                        $familyKey = implode('|', [
                            (string) ($family['operation'] ?? 'OTHER'),
                            implode(',', (array) ($family['tables'] ?? [])),
                            (string) ($family['fingerprint'] ?? ''),
                        ]);
                        if (! isset($route['families'][$familyKey])) {
                            $route['families'][$familyKey] = [
                                'operation' => (string) ($family['operation'] ?? 'OTHER'),
                                'tables' => array_values((array) ($family['tables'] ?? [])),
                                'fingerprint' => (string) ($family['fingerprint'] ?? ''),
                                'count' => 0.0,
                                'total_time_ms' => 0.0,
                                'max_time_ms' => 0.0,
                            ];
                        }
                        $route['families'][$familyKey]['count'] += (float) ($family['count'] ?? 0) * $weight;
                        $route['families'][$familyKey]['total_time_ms'] += (float) ($family['total_time_ms'] ?? 0) * $weight;
                        $route['families'][$familyKey]['max_time_ms'] = max($route['families'][$familyKey]['max_time_ms'], (float) ($family['max_time_ms'] ?? 0));
                    }
                    unset($route);
                }
            });

        $routeRows = array_map(fn (array $route): array => $this->finalizeRoute($route), array_values($routes));
        $rankings = [
            'p95' => $this->rank($routeRows, 'p95_latency_ms', $limit),
            'total-time' => $this->rank($routeRows, 'estimated_total_time_ms', $limit),
            'db-time' => $databaseSamples > 0 ? $this->rank($routeRows, 'estimated_database_time_ms', $limit) : [],
            'queries' => $databaseSamples > 0 ? $this->rank($routeRows, 'estimated_database_query_count', $limit) : [],
            'livewire' => $this->rank(array_values(array_filter($routeRows, static fn (array $route): bool => $route['is_livewire'])), 'p95_latency_ms', $limit),
        ];
        $totalWeight = array_sum(array_column($routeRows, 'estimated_request_count'));
        $weightedLatency = array_sum(array_map(static fn (array $route): float => $route['average_latency_ms'] * $route['estimated_request_count'], $routeRows));
        $weightedDbTime = array_sum(array_column($routeRows, 'estimated_database_time_ms'));
        $weightedDbQueries = array_sum(array_column($routeRows, 'estimated_database_query_count'));
        $groups = [];
        foreach ($routeRows as $route) {
            $key = $route['module_group'];
            if (! isset($groups[$key])) {
                $groups[$key] = ['module_group' => $key, 'module_label' => $route['module_label'], 'routes' => 0, 'samples' => 0, 'estimated_requests' => 0.0, 'weighted_latency_total' => 0.0, 'estimated_total_time_ms' => 0.0, 'estimated_database_time_ms' => 0.0, 'estimated_database_query_count' => 0.0];
            }
            $groups[$key]['routes']++;
            $groups[$key]['samples'] += $route['sample_count'];
            $groups[$key]['estimated_requests'] += $route['estimated_request_count'];
            $groups[$key]['weighted_latency_total'] += $route['average_latency_ms'] * $route['estimated_request_count'];
            $groups[$key]['estimated_total_time_ms'] += $route['estimated_total_time_ms'];
            $groups[$key]['estimated_database_time_ms'] += $route['estimated_database_time_ms'];
            $groups[$key]['estimated_database_query_count'] += $route['estimated_database_query_count'];
        }
        $groupRows = array_map(static function (array $group): array {
            return [
                'module_group' => $group['module_group'],
                'module_label' => $group['module_label'],
                'routes' => $group['routes'],
                'samples' => $group['samples'],
                'estimated_requests' => round($group['estimated_requests'], 1),
                'average_latency_ms' => round($group['weighted_latency_total'] / max(0.0001, $group['estimated_requests']), 2),
                'estimated_total_time_ms' => round($group['estimated_total_time_ms'], 2),
                'estimated_database_time_ms' => round($group['estimated_database_time_ms'], 2),
                'estimated_database_query_count' => round($group['estimated_database_query_count'], 1),
            ];
        }, array_values($groups));
        usort($groupRows, static fn (array $left, array $right): int => $right['estimated_total_time_ms'] <=> $left['estimated_total_time_ms']);

        return [
            'since' => $since,
            'sample_count' => $sampleCount,
            'estimated_request_count' => round($totalWeight, 1),
            'average_latency_ms' => $totalWeight > 0 ? round($weightedLatency / $totalWeight, 2) : 0.0,
            'estimated_total_time_ms' => round(array_sum(array_column($routeRows, 'estimated_total_time_ms')), 2),
            'estimated_database_time_ms' => round($weightedDbTime, 2),
            'estimated_database_query_count' => round($weightedDbQueries, 1),
            'database_metrics_collected' => $databaseSamples > 0,
            'route_count' => count($routeRows),
            'routes' => $routeRows,
            'groups' => $groupRows,
            'rankings' => $rankings,
            'primary_sort' => $sort,
            'minimum_samples' => (int) config('performance.trace_minimum_samples', 5),
        ];
    }

    private function finalizeRoute(array $route): array
    {
        $estimatedRequests = max(0.0001, $route['estimated_requests']);
        $latencies = $route['latencies'];
        usort($latencies, static fn (array $left, array $right): int => $left['value'] <=> $right['value']);
        $families = array_values($route['families']);
        foreach ($families as &$family) {
            $family['average_count_per_request'] = round($family['count'] / $estimatedRequests, 2);
            $family['average_time_per_request_ms'] = round($family['total_time_ms'] / $estimatedRequests, 2);
            $family['total_time_ms'] = round($family['total_time_ms'], 2);
            $family['max_time_ms'] = round($family['max_time_ms'], 2);
        }
        unset($family);
        usort($families, static fn (array $left, array $right): int => $right['total_time_ms'] <=> $left['total_time_ms']);
        $families = array_slice($families, 0, 10);
        $averageLatency = $route['weighted_latency_total'] / $estimatedRequests;
        $averageQueries = $route['db_weight'] > 0 ? $route['weighted_db_queries'] / $route['db_weight'] : null;
        $averageDbTime = $route['db_weight'] > 0 ? $route['weighted_db_time'] / $route['db_weight'] : null;
        $recommendations = $this->recommendations($route, $families, $averageLatency);

        return [
            'route_name' => $route['route_name'],
            'module_group' => $route['module_group'],
            'module_label' => app(PerformanceRouteClassifier::class)->label($route['module_group']),
            'is_livewire' => $route['is_livewire'],
            'sample_count' => $route['samples'],
            'insufficient_samples' => $route['samples'] < (int) config('performance.trace_minimum_samples', 5),
            'estimated_request_count' => round($route['estimated_requests'], 1),
            'average_latency_ms' => round($averageLatency, 2),
            'p50_latency_ms' => $this->weightedPercentile($latencies, $estimatedRequests, 0.50),
            'p95_latency_ms' => $this->weightedPercentile($latencies, $estimatedRequests, 0.95),
            'estimated_total_time_ms' => round($route['estimated_total_time_ms'], 2),
            'average_database_time_ms' => $averageDbTime === null ? null : round($averageDbTime, 2),
            'estimated_database_time_ms' => round($route['estimated_db_time_ms'], 2),
            'average_database_query_count' => $averageQueries === null ? null : round($averageQueries, 2),
            'estimated_database_query_count' => round($route['estimated_db_queries'], 1),
            'database_metrics_coverage_percent' => round(100 * $route['db_weight'] / $estimatedRequests, 1),
            'average_livewire_hydrations' => $route['is_livewire'] ? round($route['hydrations'] / $estimatedRequests, 2) : null,
            'status_counts' => $route['status_counts'],
            'query_families' => $families,
            'recommendations' => $recommendations,
        ];
    }

    private function recommendations(array $route, array $families, float $averageLatency): array
    {
        $recommendations = [];
        foreach ($families as $family) {
            $tables = implode(', ', $family['tables']) ?: 'unclassified tables';
            if ($family['operation'] === 'SELECT' && $family['average_count_per_request'] >= 10) {
                $recommendations[] = "Possible N+1 or repeated SELECT family on {$tables} (about {$family['average_count_per_request']} per request).";
            } elseif ($family['average_count_per_request'] >= 3) {
                $recommendations[] = "Repeated {$family['operation']} family on {$tables} (about {$family['average_count_per_request']} per request).";
            }
            if ($family['average_time_per_request_ms'] >= 100 || $family['max_time_ms'] >= 1000) {
                $recommendations[] = "Expensive query family on {$tables} (about {$family['average_time_per_request_ms']} ms total per request).";
            }
        }
        if ($route['is_livewire'] && $route['hydrations'] / max(0.0001, $route['estimated_requests']) >= 5 && $averageLatency >= 500) {
            $recommendations[] = 'High Livewire update cost with multiple component hydrations; review component nesting and request frequency.';
        }
        if ($route['estimated_requests'] >= 100 && $averageLatency >= 500) {
            $recommendations[] = 'High-frequency, expensive route; this route contributes materially to total processing time.';
        }
        if ($route['db_weight'] <= 0) {
            $recommendations[] = 'Database metrics were not collected for this route.';
        }

        return array_values(array_unique($recommendations));
    }

    private function weightedPercentile(array $values, float $totalWeight, float $percentile): float
    {
        if ($values === [] || $totalWeight <= 0) {
            return 0.0;
        }
        $target = $totalWeight * $percentile;
        $cumulative = 0.0;
        foreach ($values as $entry) {
            $cumulative += $entry['weight'];
            if ($cumulative >= $target) {
                return round((float) $entry['value'], 2);
            }
        }

        return round((float) end($values)['value'], 2);
    }

    private function rank(array $routes, string $metric, int $limit): array
    {
        usort($routes, static fn (array $left, array $right): int => $right[$metric] <=> $left[$metric]);

        return array_slice($routes, 0, $limit);
    }

    private function decodeJson(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (! is_string($value) || $value === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }
}
