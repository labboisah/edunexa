# EduNexa Performance Intelligence

The superadmin **Performance Intelligence** page analyzes privacy-safe sampled server requests. It reports system performance by application area and route, ranks p95 latency, estimated processing time, database time and query count, highlights Livewire requests, and provides heuristic investigation leads. Search filters by stable route name. The JSON export is intended for an engineering agent and includes aggregate evidence, query-family fingerprints, status counts, rankings, and interpretation notes; CSV is available for spreadsheet analysis.

## Enable collection

Collection is disabled by default. After deploying the migration, set:

```dotenv
PERFORMANCE_REQUEST_TRACE_ENABLED=true
PERFORMANCE_TRACE_SAMPLE_RATE=0.10
PERFORMANCE_TRACE_RETENTION_DAYS=7
PERFORMANCE_TRACE_INCLUDE_DATABASE=true
PERFORMANCE_TRACE_INCLUDE_LIVEWIRE=true
PERFORMANCE_TRACE_EXCLUDE_SENSITIVE=true
```

At a 0.10 sample rate, about one in ten eligible requests is recorded. Configure Laravel's scheduler to run normally; `performance:prune` removes expired evidence daily. Retention is at least one day.

## Stored evidence and privacy

Samples contain only a named route, HTTP method and status, server processing duration, optional database query count/time, Livewire update and hydration counts, sampling probability, logical application area, and timestamp. Database evidence stores the operation, table names, and a short HMAC fingerprint of normalized query shape. Raw SQL and bindings are never stored. Request/response bodies, URL paths and route parameters, account or student identifiers, session identifiers, and Livewire component names are not collected.

The sampling guard fails closed if `PERFORMANCE_TRACE_EXCLUDE_SENSITIVE` is false. Monitoring errors are isolated from user requests. The report estimates request volume and cumulative cost by weighting each sample by the inverse sampling probability. Estimates are approximate. Routes with fewer than five samples are marked low sample, and suggested optimizations are heuristic leads that need engineering review.

## Setup and use

1. Apply migrations with `php artisan migrate`.
2. Enable tracing in deployment environment configuration and refresh cached configuration if enabled.
3. Allow normal traffic to accumulate samples.
4. Open **Performance Intelligence** from the superadmin sidebar. Filter by period, logical area, or route name; select a ranking to inspect; open a route's evidence to see query families, status counts, and investigation notes.
5. Download **Agent JSON** for structured analysis or **CSV** for spreadsheet review.

Sampling can remain enabled for ongoing monitoring or be turned off after a focused investigation. Existing samples remain until the configured retention cleanup removes them.
