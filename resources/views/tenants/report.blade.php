@extends('layouts.app')

@section('title', 'Tenant Report - ' . $tenant->name)

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h1 class="h3 fw-bold mb-1">{{ __('Tenant Billing History') }}</h1>
        <p class="text-muted small mb-0">
            {{ $tenant->name }} • 
            @foreach($tenant->rooms as $room)
                {{ $room->property->property_code }} - {{ $room->room_name }}@if(!$loop->last), @endif
            @endforeach
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tenants.download-report', $tenant) }}" class="btn btn-outline-danger d-flex align-items-center fw-bold px-3">
            <i class="fas fa-file-pdf me-2"></i> {{ __('PDF Report') }}
        </a>
        <button class="btn btn-success d-flex align-items-center fw-bold px-3 shadow-sm border-0" data-bs-toggle="modal" data-bs-target="#payDueModal">
            <i class="fas fa-money-bill-wave me-2"></i> {{ __('Record Payment') }}
        </button>
    </div>
</div>

<div class="row g-4 mb-5">
    <!-- Starting Arrears Card -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden position-relative p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="bg-warning bg-opacity-10 p-2 rounded-3 text-warning">
                    <i class="fas fa-history fs-4"></i>
                </div>
                <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning text-uppercase" style="font-size: 0.6rem;">{{ __('Opening Balance') }}</span>
            </div>
            <h6 class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.05rem;">{{ __('Starting Arrears') }}</h6>
            <h3 class="fw-bold mb-1">${{ number_format($tenant->previous_due, 2) }}</h3>
            <p class="text-muted smaller mb-0 italic mt-auto">{{ __('Initial migration balance') }}</p>
        </div>
    </div>

    <!-- Monthly Bills Card -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary">
                    <i class="fas fa-file-invoice-dollar fs-4"></i>
                </div>
                <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary text-uppercase" style="font-size: 0.6rem;">{{ __('Invoiced') }}</span>
            </div>
            <h6 class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.05rem;">{{ __('Monthly Bills Sum') }}</h6>
            <h3 class="fw-bold mb-1">${{ number_format($tenant->bills->sum('total_amount'), 2) }}</h3>
            <p class="text-muted smaller mb-0 italic mt-auto">{{ $tenant->bills->count() }} {{ __('months generated') }}</p>
        </div>
    </div>

    <!-- Total Paid Card -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden bg-success bg-opacity-10 p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="bg-success p-2 rounded-3 text-white">
                    <i class="fa-solid fa-circle-check fs-4"></i>
                </div>
                <span class="badge rounded-pill bg-success bg-opacity-25 text-success text-uppercase" style="font-size: 0.6rem;">{{ __('Collected') }}</span>
            </div>
            <h6 class="text-success text-opacity-75 fw-bold text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.05rem;">{{ __('Total Paid Today') }}</h6>
            <h3 class="fw-bold text-success mb-1">${{ number_format($totalPaid, 2) }}</h3>
            <p class="text-success text-opacity-75 smaller mb-0 italic mt-auto">{{ $tenant->payments->count() }} {{ __('transactions') }}</p>
        </div>
    </div>

    <!-- Final Balance Card -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden bg-danger bg-opacity-10 p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="bg-danger p-2 rounded-3 text-white">
                    <i class="fas fa-exclamation-triangle fs-4"></i>
                </div>
                <span class="badge rounded-pill bg-danger bg-opacity-25 text-danger text-uppercase" style="font-size: 0.6rem;">{{ __('Payable') }}</span>
            </div>
            <h6 class="text-danger text-opacity-75 fw-bold text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.05rem;">{{ __('Final Balance Due') }}</h6>
            <h3 class="fw-bold text-danger mb-1">${{ number_format($totalDue, 2) }}</h3>
            <p class="text-danger text-opacity-75 smaller mb-0 italic mt-auto">{{ __('Outstanding total backlog') }}</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Unpaid/Partial Bills -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0">{{ __('Unpaid / Partial Bills') }}</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0 small text-uppercase text-muted fw-bold">{{ __('Month/Year') }}</th>
                            <th class="border-0 small text-uppercase text-muted fw-bold text-end">{{ __('Total') }}</th>
                            <th class="border-0 small text-uppercase text-muted fw-bold text-end">{{ __('Paid') }}</th>
                            <th class="pe-4 border-0 small text-uppercase text-muted fw-bold text-end">{{ __('Due') }}</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @php $foundBills = false; @endphp
                        @foreach($tenant->bills->where('status', '!=', 'paid')->sortByDesc('year')->sortByDesc('month') as $bill)
                        <tr>
                            <td class="ps-4 py-3 fw-bold text-dark">{{ \Carbon\Carbon::create($bill->year, $bill->month, 1)->translatedFormat('F Y') }}</td>
                            <td class="py-3 text-end fw-bold text-muted">${{ number_format($bill->total_amount, 2) }}</td>
                            <td class="py-3 text-end text-success">${{ number_format($bill->paid_amount, 2) }}</td>
                            <td class="pe-4 py-3 text-end text-danger fw-bold">${{ number_format($bill->total_amount - $bill->paid_amount, 2) }}</td>
                        </tr>
                        @php $foundBills = true; @endphp
                        @endforeach
                        @if(!$foundBills)
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted fst-italic">{{ __('No pending bills') }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Payments -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0">{{ __('Payment Logs') }}</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0 small text-uppercase text-muted fw-bold">{{ __('Date') }}</th>
                            <th class="border-0 small text-uppercase text-muted fw-bold text-end">{{ __('Amount') }}</th>
                            <th class="pe-4 border-0 small text-uppercase text-muted fw-bold">{{ __('Reference / Note') }}</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($tenant->payments->sortByDesc('payment_date')->take(10) as $payment)
                        <tr>
                            <td class="ps-4 py-3 fw-bold underline text-primary">
                                {{ \Carbon\Carbon::parse($payment->payment_date)->translatedFormat('M d, Y') }}
                            </td>
                            <td class="py-3 text-end">
                                <span class="badge bg-success bg-opacity-10 text-success fw-bold p-2 px-3">
                                    + ${{ number_format($payment->amount, 2) }}
                                </span>
                            </td>
                            <td class="pe-4 py-3">
                                <div class="smaller text-muted">{{ $payment->note }}</div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted fst-italic">{{ __('No payment history found') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Record Payment Modal -->
<div class="modal fade" id="payDueModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">{{ __('Record Payment Application') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tenants.pay-due', $tenant) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">{{ __('Amount Received') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-2 border-end-0 text-muted fw-bold">$</span>
                            <input type="number" step="0.01" name="amount" required class="form-control form-control-lg border-2 border-start-0" placeholder="0.00">
                        </div>
                        <p class="text-muted smaller mt-1">{{ __('Total outstanding') }}: ${{ number_format($totalDue, 2) }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">{{ __('Payment Date') }}</label>
                        <input type="date" name="payment_date" required value="{{ date('Y-m-d') }}" class="form-control border-2">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-uppercase text-muted">{{ __('Reference / Note') }}</label>
                        <textarea name="note" class="form-control border-2" rows="3" placeholder="{{ __('e.g. Cash payment received for backlog') }}"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 text-end">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">{{ __('Confirm Payment') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
