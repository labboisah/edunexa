@extends('layouts.app')

@section('title', 'Performance Intelligence')

@section('content')
@php
    $rankingLabels = [
        'p95' => 'Slowest at the 95th percentile',
        'total-time' => 'Largest total processing cost',
        'db-time' => 'Largest database time',
        'queries' => 'Most database queries',
        'livewire' => 'Slowest Livewire requests',
    ];
    $currentRanking = $report['rankings'][$filters['sort']] ?? [];
    $formatMs = static fn ($value): string => $value === null ? 'Not collected' : number_format((float) $value, 1).' ms';
    $chartMetrics = [
        'p95' => ['key' => 'p95_latency_ms', 'label' => 'p95 server latency', 'unit' => 'ms'],
        'total-time' => ['key' => 'estimated_total_time_ms', 'label' => 'estimated total server time', 'unit' => 'ms'],
        'db-time' => ['key' => 'estimated_database_time_ms', 'label' => 'estimated database time', 'unit' => 'ms'],
        'queries' => ['key' => 'estimated_database_query_count', 'label' => 'estimated database queries', 'unit' => 'queries'],
        'livewire' => ['key' => 'p95_latency_ms', 'label' => 'p95 Livewire latency', 'unit' => 'ms'],
    ];
    $selectedMetric = $chartMetrics[$filters['sort']] ?? $chartMetrics['p95'];
@endphp

<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">Performance Intelligence</h1>
            <p class="text-muted mb-0">Sampled server evidence with route rankings and investigation leads.</p>
        </div>
        @if ($tableReady && $report && $report['sample_count'] > 0)
            <div class="mt-2 mt-md-0">
                <a class="btn btn-outline-primary" href="{{ route('superadmin.performance.download', ['format' => 'json'] + request()->query()) }}"><i class="fas fa-download mr-1" aria-hidden="true"></i> Agent JSON</a>
                <a class="btn btn-outline-secondary" href="{{ route('superadmin.performance.download', ['format' => 'csv'] + request()->query()) }}">CSV</a>
            </div>
        @endif
    </div>

    <div class="alert {{ $traceEnabled ? 'alert-info' : 'alert-warning' }}" role="status">
        @if ($traceEnabled)
            Request sampling is enabled at {{ number_format((float) config('performance.trace_sample_rate', 0.10) * 100, 1) }}% and retains evidence for {{ (int) config('performance.trace_retention_days', 7) }} days.
        @else
            Request sampling is disabled. Enable <code>PERFORMANCE_REQUEST_TRACE_ENABLED=true</code>, then allow normal requests to accumulate samples. Collection is opt-in and privacy-safe by default.
        @endif
    </div>

    <form method="GET" action="{{ route('superadmin.performance.index') }}" class="card card-body mb-4">
        <div class="form-row align-items-end">
            <div class="form-group col-md-2"><label for="period">Period</label><select class="form-control" id="period" name="period">@foreach (['1h' => 'Last hour', '24h' => 'Last 24 hours', '7d' => 'Last 7 days', '30d' => 'Last 30 days'] as $value => $label)<option value="{{ $value }}" @selected($filters['period'] === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="form-group col-md-2"><label for="group">Logical group</label><select class="form-control" id="group" name="group"><option value="">All groups</option>@foreach ($groups as $key => $label)<option value="{{ $key }}" @selected($filters['group'] === $key)>{{ $label }}</option>@endforeach</select></div>
            <div class="form-group col-md-3"><label for="search">Search route name</label><input class="form-control" id="search" name="search" value="{{ $filters['search'] }}" placeholder="e.g. finance.payment"></div>
            <div class="form-group col-md-3"><label for="sort">Rank routes by</label><select class="form-control" id="sort" name="sort">@foreach ($rankingLabels as $value => $label)<option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="form-group col-md-1"><label for="outliers">Rows</label><select class="form-control" id="outliers" name="outliers">@foreach ([10, 25, 50, 100] as $value)<option value="{{ $value }}" @selected($filters['outliers'] === $value)>{{ $value }}</option>@endforeach</select></div>
            <div class="form-group col-md-1"><button type="submit" class="btn btn-primary btn-block">Search</button></div>
        </div>
    </form>

    @if (! $tableReady)
        <div class="card"><div class="card-body"><h2 class="h5">Evidence storage is not installed</h2><p class="text-muted mb-0">Apply the performance samples migration before collecting and analyzing requests.</p></div></div>
    @elseif ($report['sample_count'] === 0)
        <div class="card"><div class="card-body"><h2 class="h5">No samples match these filters</h2><p class="text-muted mb-0">Try a longer period or another route group. If sampling is enabled, allow more requests to pass through the application.</p></div></div>
    @else
        <div class="row mb-4">
            <div class="col-sm-6 col-xl-3 mb-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">Observed samples</div><div class="h4 mb-0">{{ number_format($report['sample_count']) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3 mb-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">Estimated requests</div><div class="h4 mb-0">{{ number_format($report['estimated_request_count'], 1) }}</div><small class="text-muted">Weighted by inverse sample probability</small></div></div></div>
            <div class="col-sm-6 col-xl-3 mb-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">Average server time</div><div class="h4 mb-0">{{ $formatMs($report['average_latency_ms']) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3 mb-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">Estimated database work</div><div class="h4 mb-0">{{ $formatMs($report['estimated_database_time_ms']) }}</div><small class="text-muted">{{ number_format($report['estimated_database_query_count'], 1) }} estimated queries</small></div></div></div>
        </div>

        <div class="row mb-4">
            <div class="col-lg-6 mb-3">
                <section class="card h-100">
                    <div class="card-header"><h2 class="h6 mb-0">Estimated server time by application area</h2></div>
                    <div class="card-body"><div style="position:relative;height:270px"><canvas id="performance-area-chart" role="img" aria-label="Horizontal bar chart of estimated server processing time by application area"></canvas></div></div>
                </section>
            </div>
            <div class="col-lg-6 mb-3">
                <section class="card h-100">
                    <div class="card-header"><h2 class="h6 mb-0">{{ ucfirst($selectedMetric['label']) }} by route</h2></div>
                    <div class="card-body"><div style="position:relative;height:{{ max(250, min(520, count($currentRanking) * 34 + 80)) }}px"><canvas id="performance-route-chart" role="img" aria-label="Horizontal bar chart of {{ $selectedMetric['label'] }} for the highest ranked routes"></canvas></div><small class="text-muted">Gold bars indicate routes with fewer than {{ $report['minimum_samples'] }} samples.</small></div>
                </section>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Chart === 'undefined') return;
                const rootStyle = getComputedStyle(document.documentElement);
                const brand = rootStyle.getPropertyValue('--theme-brand').trim();
                const accent = rootStyle.getPropertyValue('--theme-accent').trim() || brand;
                const textColor = getComputedStyle(document.body).color;
                const surfaceColor = getComputedStyle(document.querySelector('.card')).backgroundColor;
                const grid = `color-mix(in srgb, ${brand} 14%, transparent)`;
                const areaRows = @json($report['groups'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
                const routeRows = @json($currentRanking, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
                const metric = @json($selectedMetric, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
                const areaCanvas = document.getElementById('performance-area-chart');
                if (areaCanvas && areaRows.length) {
                    new Chart(areaCanvas, {
                        type: 'bar',
                        data: {
                            labels: areaRows.map(row => row.module_label),
                            datasets: [{
                                label: 'Estimated server time (ms)',
                                data: areaRows.map(row => row.estimated_total_time_ms),
                                backgroundColor: brand,
                                borderRadius: 3,
                                maxBarThickness: 28,
                            }],
                        },
                        options: {
                            indexAxis: 'y',
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false }, tooltip: { backgroundColor: surfaceColor, titleColor: textColor, bodyColor: textColor, callbacks: { label: context => `${Number(context.raw).toLocaleString()} ms` } } },
                            scales: { x: { beginAtZero: true, grid: { color: grid }, ticks: { color: textColor }, title: { display: true, text: 'Estimated server time (ms)', color: textColor } }, y: { grid: { display: false }, ticks: { color: textColor } } },
                        },
                    });
                }
                const routeCanvas = document.getElementById('performance-route-chart');
                if (routeCanvas && routeRows.length) {
                    new Chart(routeCanvas, {
                        type: 'bar',
                        data: {
                            labels: routeRows.map(row => row.route_name),
                            datasets: [{
                                label: metric.label,
                                data: routeRows.map(row => row[metric.key]),
                                backgroundColor: routeRows.map(row => row.insufficient_samples ? accent : brand),
                                borderRadius: 3,
                                maxBarThickness: 22,
                            }],
                        },
                        options: {
                            indexAxis: 'y',
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: { backgroundColor: surfaceColor, titleColor: textColor, bodyColor: textColor, callbacks: { label: context => `${Number(context.raw).toLocaleString(undefined, { maximumFractionDigits: 2 })} ${metric.unit}${routeRows[context.dataIndex].insufficient_samples ? ' · low sample' : ''}` } },
                            },
                            scales: { x: { beginAtZero: true, grid: { color: grid }, ticks: { color: textColor }, title: { display: true, text: metric.unit, color: textColor } }, y: { grid: { display: false }, ticks: { autoSkip: false, color: textColor } } },
                        },
                    });
                }
            });
        </script>

        @if (! $report['database_metrics_collected'])
            <div class="alert alert-secondary">Database metrics were not collected for these samples. Check <code>PERFORMANCE_TRACE_INCLUDE_DATABASE</code>.</div>
        @endif

        <section class="card mb-4">
            <div class="card-header"><h2 class="h5 mb-0">Performance by application area</h2></div>
            <div class="table-responsive"><table class="table table-striped mb-0">
                <thead><tr><th>Area</th><th>Routes</th><th>Samples</th><th>Estimated requests</th><th>Average latency</th><th>Estimated total time</th><th>Estimated DB time</th></tr></thead>
                <tbody>@foreach ($report['groups'] as $group)<tr><td>{{ $group['module_label'] }}</td><td>{{ $group['routes'] }}</td><td>{{ $group['samples'] }}</td><td>{{ number_format($group['estimated_requests'], 1) }}</td><td>{{ $formatMs($group['average_latency_ms']) }}</td><td>{{ $formatMs($group['estimated_total_time_ms']) }}</td><td>{{ $formatMs($group['estimated_database_time_ms']) }}</td></tr>@endforeach</tbody>
            </table></div>
        </section>

        <section class="card mb-4">
            <div class="card-header"><h2 class="h5 mb-0">{{ $rankingLabels[$filters['sort']] ?? 'Route ranking' }}</h2></div>
            @if ($currentRanking === [])
                <div class="card-body text-muted">There are no routes in this ranking for the selected filters.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Route and evidence</th><th>Group</th><th>Samples</th><th>Estimated requests</th><th>Avg / p95</th><th>DB queries / time</th></tr></thead>
                        <tbody>
                            @foreach ($currentRanking as $route)
                                <tr>
                                    <td>
                                        <strong>{{ $route['route_name'] }}</strong>
                                        @if ($route['insufficient_samples'])<span class="badge badge-warning ml-1">Low sample</span>@endif
                                        @if ($route['is_livewire'])<span class="badge badge-info ml-1">Livewire</span>@endif
                                        @if ($route['recommendations'] || $route['query_families'])
                                            <details class="mt-2"><summary class="small text-primary">View evidence and interpretation</summary>
                                                @if ($route['recommendations'])<ul class="small mt-2 mb-2">@foreach ($route['recommendations'] as $recommendation)<li>{{ $recommendation }}</li>@endforeach</ul>@endif
                                                @if ($route['query_families'])
                                                    <div class="table-responsive"><table class="table table-sm table-bordered small mb-2"><thead><tr><th>Query family</th><th>Avg calls/request</th><th>Avg time/request</th><th>Fingerprint</th></tr></thead><tbody>
                                                        @foreach ($route['query_families'] as $family)<tr><td>{{ $family['operation'] }} {{ implode(', ', $family['tables']) ?: 'unclassified tables' }}</td><td>{{ $family['average_count_per_request'] }}</td><td>{{ $family['average_time_per_request_ms'] }} ms</td><td><code>{{ $family['fingerprint'] }}</code></td></tr>@endforeach
                                                    </tbody></table></div>
                                                @endif
                                                <div class="small text-muted">HTTP statuses: @foreach ($route['status_counts'] as $status => $count)<span class="mr-2">{{ $status }}: {{ $count }}</span>@endforeach</div>
                                            </details>
                                        @endif
                                    </td>
                                    <td>{{ $route['module_label'] }}</td>
                                    <td>{{ $route['sample_count'] }}</td>
                                    <td>{{ number_format($route['estimated_request_count'], 1) }}</td>
                                    <td>{{ $formatMs($route['average_latency_ms']) }} / {{ $formatMs($route['p95_latency_ms']) }}</td>
                                    <td>{{ $route['average_database_query_count'] === null ? 'Not collected' : number_format($route['average_database_query_count'], 1) }} / {{ $formatMs($route['average_database_time_ms']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="card"><div class="card-body">
            <h2 class="h6">How to read this report</h2>
            <ul class="small text-muted mb-0">
                <li>Samples are weighted to estimate request volume; those estimates are approximate.</li>
                <li>Routes with fewer than {{ $report['minimum_samples'] }} samples are marked low sample; use their percentile scores as directional evidence.</li>
                <li>Potential N+1, repeated query, and expensive-route notes are heuristics that identify where an engineer should investigate.</li>
                <li>Query evidence stores operation, table names, and a keyed fingerprint. It never includes SQL text or bindings.</li>
            </ul>
        </div></div>
    @endif
</div>
@endsection
