@extends('layouts.app')

@section('title', __('Dashboard') . ' - RentPro')

@push('styles')
<style>
    .stat-card { border: none; border-radius: 1.25rem; transition: transform 0.2s; }
    .stat-card:hover { transform: translateY(-5px); }
    .table-card { border: none; border-radius: 1.25rem; overflow: hidden; }
    .progress { height: 8px; border-radius: 4px; }
</style>
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 fw-bold text-dark">{{ __('Welcome Back') }}, {{ auth()->user()->name ?? 'Admin' }}</h1>
        <p class="text-muted">{{ __("Here's what's happening with your properties today.") }}</p>
    </div>
</div>

<!-- Stats Grid -->
<div class="row g-4 mb-5">
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card shadow-sm p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary">
                    <i class="fas fa-users fs-4"></i>
                </div>
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">{{ number_format($occupancyRate, 1) }}% {{ __('Occupancy') }}</span>
            </div>
            <div class="small fw-bold text-uppercase text-muted mb-1">{{ __('Active Tenants') }}</div>
            <div class="h3 fw-bold text-dark mb-0">{{ $activeTenants }} / {{ $totalRooms }}</div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card shadow-sm p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="bg-success bg-opacity-10 p-3 rounded-3 text-success">
                    <i class="fas fa-hand-holding-usd fs-4"></i>
                </div>
                <span class="badge bg-success bg-opacity-10 text-success rounded-pill">{{ __('This Month') }}</span>
            </div>
            <div class="small fw-bold text-uppercase text-muted mb-1">{{ __('Collected') }}</div>
            <div class="h3 fw-bold text-dark mb-0">${{ number_format($collectedThisMonth, 2) }}</div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card shadow-sm p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="bg-danger bg-opacity-10 p-3 rounded-3 text-danger">
                    <i class="fas fa-exclamation-triangle fs-4"></i>
                </div>
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">{{ __('Outstanding') }}</span>
            </div>
            <div class="small fw-bold text-uppercase text-muted mb-1">{{ __('Monthly Due') }}</div>
            <div class="h3 fw-bold text-dark mb-0">${{ number_format($dueThisMonth, 2) }}</div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card stat-card shadow-sm p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="bg-info bg-opacity-10 p-3 rounded-3 text-info">
                    <i class="fas fa-wallet fs-4"></i>
                </div>
                <span class="badge bg-info bg-opacity-10 text-info rounded-pill">{{ __('Cumulative') }}</span>
            </div>
            <div class="small fw-bold text-uppercase text-muted mb-1">{{ __('Total Outstanding') }}</div>
            <div class="h3 fw-bold text-dark mb-0">${{ number_format($totalOutstandingDue, 2) }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Activity -->
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm table-card">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">{{ __('Recent Billing Activity') }}</h5>
                <a href="{{ route('bills.index') }}" class="btn btn-sm btn-link text-decoration-none">{{ __('View All') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 small text-uppercase fw-bold text-muted">{{ __('Tenant') }}</th>
                            <th class="small text-uppercase fw-bold text-muted">{{ __('Property') }}</th>
                            <th class="small text-uppercase fw-bold text-muted">{{ __('Amount') }}</th>
                            <th class="pe-4 small text-uppercase fw-bold text-muted text-end">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($recentBills as $bill)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $bill->tenant->name }}</div>
                                <div class="small text-muted">{{ \Carbon\Carbon::create(null, $bill->month, 1)->translatedFormat('M Y') }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    @foreach($bill->tenant->rooms as $room)
                                        {{ $room->room_name }}@if(!$loop->last), @endif
                                    @endforeach
                                    (@foreach($bill->tenant->rooms->pluck('property.property_code')->unique() as $code)
                                        {{ $code }}@if(!$loop->last), @endif
                                    @endforeach)
                                </span>
                            </td>
                            <td class="fw-bold text-dark">${{ number_format($bill->total_amount, 2) }}</td>
                            <td class="pe-4 text-end">
                                <span class="badge {{ $bill->status == 'paid' ? 'bg-success' : ($bill->status == 'partial' ? 'bg-warning' : 'bg-danger') }} bg-opacity-10 text-{{ $bill->status == 'paid' ? 'success' : ($bill->status == 'partial' ? 'warning' : 'danger') }} rounded-pill px-3">
                                    {{ __($bill->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted fst-italic">{{ __('No recent activity') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Properties Overview -->
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm p-4 table-card h-100">
            <h5 class="fw-bold text-dark mb-4">{{ __('Properties Overview') }}</h5>
            <div class="d-flex flex-column gap-4">
                @foreach($properties as $property)
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-dark">{{ $property->property_code }}</span>
                        <span class="smaller text-muted">{{ $property->rooms_count }} {{ __('Rooms') }}</span>
                    </div>
                    @php
                        $occ = $property->rooms->whereNotNull('tenant_id')->count();
                        $perc = $property->rooms_count > 0 ? ($occ / $property->rooms_count) * 100 : 0;
                    @endphp
                    <div class="progress">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $perc }}%" aria-valuenow="{{ $perc }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-auto pt-4 text-center">
                <a href="{{ route('properties.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                    {{ __('Manage Properties') }} <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

