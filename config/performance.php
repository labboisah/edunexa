<?php

return [
    'request_trace_enabled' => (bool) env('PERFORMANCE_REQUEST_TRACE_ENABLED', false),
    'trace_sample_rate' => (float) env('PERFORMANCE_TRACE_SAMPLE_RATE', 0.10),
    'trace_retention_days' => max(1, (int) env('PERFORMANCE_TRACE_RETENTION_DAYS', 7)),
    'trace_include_database' => (bool) env('PERFORMANCE_TRACE_INCLUDE_DATABASE', true),
    'trace_include_livewire' => (bool) env('PERFORMANCE_TRACE_INCLUDE_LIVEWIRE', true),
    'trace_exclude_sensitive' => (bool) env('PERFORMANCE_TRACE_EXCLUDE_SENSITIVE', true),
    'trace_minimum_samples' => 5,
    'trace_groups' => [
        'core' => 'Core and Dashboard',
        'admissions' => 'Admissions and Students',
        'academics' => 'Academic Records',
        'finance' => 'Finance',
        'inventory' => 'Inventory',
        'administration' => 'Administration',
        'livewire' => 'Livewire',
    ],
];
