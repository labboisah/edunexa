@extends('layouts.app')

@section('title', 'Subscription')

@section('content')
@php
    $grantLabel = static fn (string $status): string => match ($status) {
        'granted' => 'Included',
        'disabled' => 'Disabled',
        'absent' => 'Not included',
        'finite' => 'Limited',
        'unlimited' => 'Unlimited',
        'license_unavailable' => 'License unavailable',
        default => ucfirst(str_replace('_', ' ', $status)),
    };
    $packageNames = array_values(array_unique(array_filter(array_merge(
        [$licenseStatus['package'] ?? null],
        $licenseStatus['packages'] ?? [],
    ), 'is_string')));
@endphp

<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Subscription</h1>
            <p class="text-muted mb-0">View the packages, modules, and usage limits returned by KernelBridge.</p>
        </div>
        <form method="POST" action="{{ route('superadmin.subscription.refresh') }}">
            @csrf
            <button type="submit" class="btn btn-primary"><i class="fas fa-sync-alt mr-1" aria-hidden="true"></i> Refresh entitlement</button>
        </form>
    </div>

    @if (session('subscription_status'))
        <div class="alert alert-success" role="status">{{ session('subscription_status') }}</div>
    @endif
    @error('subscription_refresh')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted small text-uppercase mb-1">License status</div>
                <div class="h5 mb-1">{{ ucfirst($licenseStatus['status'] ?? 'unlicensed') }}</div>
                <div class="small text-muted">{{ $licenseStatus['active'] ? 'Verified and available' : ($licenseStatus['message'] ?? 'No active subscription') }}</div>
            </div></div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted small text-uppercase mb-1">Primary package</div>
                <div class="h5 mb-1">{{ $licenseStatus['package'] ?: 'Not provided' }}</div>
                <div class="small text-muted">{{ count($packageNames) }} package{{ count($packageNames) === 1 ? '' : 's' }} in the signed entitlement</div>
            </div></div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted small text-uppercase mb-1">Entitlement details</div>
                <div class="small">Product: <strong>{{ $licenseStatus['product_code'] }}</strong></div>
                <div class="small">Expires: <strong>{{ $state->expires_at?->format('M j, Y g:i A') ?? 'No expiry provided' }}</strong></div>
                <div class="small">Last verified: <strong>{{ $state->last_successful_verification_at?->format('M j, Y g:i A') ?? 'Never' }}</strong></div>
            </div></div>
        </div>
    </div>

    <section class="card mb-4">
        <div class="card-header"><h2 class="h5 mb-0">Subscription packages</h2></div>
        <div class="card-body">
            @forelse ($packageNames as $package)
                <span class="badge badge-info mr-2 mb-2 p-2">{{ $package }}</span>
            @empty
                <p class="text-muted mb-0">KernelBridge did not return package names in the current entitlement snapshot.</p>
            @endforelse
        </div>
    </section>

    <section class="card mb-4">
        <div class="card-header"><h2 class="h5 mb-0">Modules and capabilities</h2></div>
        <div class="card-body">
            <div class="row">
                @foreach ($modules as $module)
                    <div class="col-xl-4 col-md-6 mb-3">
                        <article class="border rounded h-100 p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h3 class="h6 mb-0 mr-2">{{ $module['name'] }}</h3>
                                <span class="badge {{ $module['grant']['status'] === 'granted' ? 'badge-success' : 'badge-secondary' }}">{{ $grantLabel($module['grant']['status']) }}</span>
                            </div>
                            <p class="small text-muted">{{ $module['description'] }}</p>
                            @if ($module['features'])
                                <ul class="list-unstyled small mb-0">
                                    @foreach ($module['features'] as $feature)
                                        <li class="d-flex justify-content-between border-top py-1">
                                            <span class="mr-2">{{ $feature['name'] }}</span>
                                            <span class="text-muted text-nowrap">{{ $grantLabel($feature['grant']['status']) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-header"><h2 class="h5 mb-0">Subscription limitations</h2></div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead><tr><th>Limit</th><th>Grant</th><th>Usage</th><th>Scope</th></tr></thead>
                <tbody>
                    @foreach ($limits as $limit)
                        <tr>
                            <td><strong>{{ $limit['definition']['unit'] }}</strong><small class="d-block text-muted">{{ $limit['definition']['description'] }}</small></td>
                            <td>
                                {{ $grantLabel($limit['grant']['status']) }}
                                @if (($limit['grant']['status'] ?? null) === 'finite')
                                    <strong>{{ $limit['grant']['value'] }}</strong>
                                @endif
                            </td>
                            <td>
                                @if ($limit['used'] !== null)
                                    {{ $limit['used'] }} used
                                    @if ($limit['remaining'] !== null)<span class="text-muted"> · {{ $limit['remaining'] }} remaining</span>@endif
                                @elseif ($limit['definition']['scope'] === 'subscription')
                                    <span class="text-muted">Subscription-wide usage is managed by KernelBridge</span>
                                @else
                                    <span class="text-muted">Not available</span>
                                @endif
                            </td>
                            <td>{{ $limit['definition']['scope'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
