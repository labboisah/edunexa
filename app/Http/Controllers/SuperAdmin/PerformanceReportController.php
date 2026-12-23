<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\PerformanceReportService;
use App\Services\PerformanceRouteClassifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class PerformanceReportController extends Controller
{
    public function index(Request $request, PerformanceReportService $reports, PerformanceRouteClassifier $classifier)
    {
        abort_unless(Auth::user()?->isSuperAdmin(), 403);
        $filters = $this->filters($request, $classifier);
        $since = now()->subSeconds($filters['period_seconds']);
        $ready = Schema::hasTable('performance_request_samples');
        $report = $ready
            ? $reports->analyze($since, $filters['group'], $filters['search'], $filters['outliers'], $filters['sort'])
            : null;

        return view('superadmin.performance', [
            'filters' => $filters,
            'report' => $report,
            'tableReady' => $ready,
            'traceEnabled' => (bool) config('performance.request_trace_enabled', false),
            'groups' => $classifier->groups(),
        ]);
    }

    public function download(string $format, Request $request, PerformanceReportService $reports, PerformanceRouteClassifier $classifier): StreamedResponse
    {
        abort_unless(Auth::user()?->isSuperAdmin(), 403);
        abort_unless(in_array($format, ['json', 'csv'], true), 404);
        abort_unless(Schema::hasTable('performance_request_samples'), 503, 'Performance samples are not available yet.');

        $filters = $this->filters($request, $classifier);
        $report = $reports->analyze(now()->subSeconds($filters['period_seconds']), $filters['group'], $filters['search'], $filters['outliers'], $filters['sort']);
        $filename = 'edunexa-performance-'.now()->format('Ymd-His').'.'.$format;

        if ($format === 'json') {
            $payload = [
                'report_type' => 'edunexa.performance.intelligence',
                'generated_at' => now()->toIso8601String(),
                'filters' => [
                    'period' => $filters['period'],
                    'group' => $filters['group'],
                    'route_search' => $filters['search'],
                    'primary_ranking' => $filters['sort'],
                ],
                'summary' => [
                    'observed_samples' => $report['sample_count'],
                    'estimated_requests' => $report['estimated_request_count'],
                    'routes' => $report['route_count'],
                    'average_latency_ms' => $report['average_latency_ms'],
                    'estimated_total_time_ms' => $report['estimated_total_time_ms'],
                    'estimated_database_time_ms' => $report['estimated_database_time_ms'],
                    'estimated_database_query_count' => $report['estimated_database_query_count'],
                ],
                'application_areas' => $report['groups'],
                'rankings' => $report['rankings'],
                'route_evidence' => $report['routes'],
                'interpretation' => [
                    'estimated_requests' => 'Approximate volume weighted by the inverse of each sample probability.',
                    'insufficient_samples' => 'Percentiles from routes with fewer than the configured minimum samples are directional only.',
                    'query_evidence' => 'Query evidence contains operation, table names, and an application-keyed fingerprint; it excludes SQL text and bindings.',
                    'recommendations' => 'Recommendations are heuristic investigation leads, not proof of a defect.',
                ],
            ];

            return response()->streamDownload(static function () use ($payload): void {
                echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
            }, $filename, ['Content-Type' => 'application/json; charset=UTF-8']);
        }

        return response()->streamDownload(static function () use ($report): void {
            $stream = fopen('php://output', 'wb');
            fputcsv($stream, ['route_name', 'module_group', 'sample_count', 'insufficient_samples', 'estimated_requests', 'average_latency_ms', 'p50_latency_ms', 'p95_latency_ms', 'estimated_total_time_ms', 'average_database_time_ms', 'estimated_database_time_ms', 'average_database_query_count', 'estimated_database_query_count', 'database_metrics_coverage_percent', 'recommendations', 'query_families']);
            foreach ($report['routes'] as $route) {
                fputcsv($stream, [
                    $route['route_name'], $route['module_label'], $route['sample_count'], $route['insufficient_samples'] ? 'yes' : 'no',
                    $route['estimated_request_count'], $route['average_latency_ms'], $route['p50_latency_ms'], $route['p95_latency_ms'],
                    $route['estimated_total_time_ms'], $route['average_database_time_ms'], $route['estimated_database_time_ms'],
                    $route['average_database_query_count'], $route['estimated_database_query_count'], $route['database_metrics_coverage_percent'],
                    json_encode($route['recommendations'], JSON_UNESCAPED_SLASHES), json_encode($route['query_families'], JSON_UNESCAPED_SLASHES),
                ]);
            }
            fclose($stream);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filters(Request $request, PerformanceRouteClassifier $classifier): array
    {
        $data = $request->validate([
            'period' => ['nullable', 'string', 'regex:/^[1-9][0-9]{0,2}[mhd]$/i'],
            'group' => ['nullable', 'string', 'max:50'],
            'search' => ['nullable', 'string', 'max:120'],
            'sort' => ['nullable', 'in:p95,total-time,db-time,queries,livewire'],
            'outliers' => ['nullable', 'integer', 'min:5', 'max:100'],
        ]);
        $period = strtolower($data['period'] ?? '24h');
        preg_match('/^([1-9][0-9]{0,2})([mhd])$/', $period, $parts);
        $amount = (int) $parts[1];
        abort_if($amount > 365, 422, 'The report period cannot exceed 365 days.');
        $seconds = $amount * match ($parts[2]) {
            'm' => 60,
            'h' => 3600,
            'd' => 86400,
        };
        $group = $classifier->normalizeGroup($data['group'] ?? null);
        abort_if(($data['group'] ?? null) && $group === null, 422, 'Choose a valid logical route group.');

        return [
            'period' => $period,
            'period_seconds' => $seconds,
            'group' => $group,
            'search' => trim((string) ($data['search'] ?? '')) ?: null,
            'sort' => $data['sort'] ?? 'p95',
            'outliers' => (int) ($data['outliers'] ?? 10),
        ];
    }
}
