@extends('layouts.app')

@section('title', 'Bill History & Payments')


@push('styles')
<style>
    .table-container { border-radius: 1rem; overflow: hidden; border: none; }
    .table thead th { background: #f8f9fa; color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05rem; }
    .status-badge { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; padding: 0.4rem 0.8rem; border-radius: 2rem; }
    .btn-pay { border-radius: 0.5rem; font-weight: 700; font-size: 0.75rem; }
</style>
@endpush

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-12 col-md-auto me-auto">
        <h1 class="h3 fw-bold text-dark mb-0">{{ __('Billing & Payments') }}</h1>
    </div>
    <div class="col-12 col-md-auto">
        <form action="{{ route('bills.index') }}" method="GET" class="row g-2">
            <div class="col-auto">
                <select name="month" class="form-select form-select-sm border-2">
                    <option value="">{{ __('All Months') }}</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ __(\Carbon\Carbon::create(null, $m, 1)->format('F')) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select name="year" class="form-select form-select-sm border-2">
                    @foreach(range(date('Y') - 1, date('Y') + 1) as $y)
                        <option value="{{ $y }}" {{ (request('year') ?? date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-light border-2 fw-bold px-3">{{ __('Filter') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="card table-container shadow-sm mt-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">{{ __('Tenant / Room') }}</th>
                    <th>{{ __('Period') }}</th>
                    <th>{{ __('Total Bill') }}</th>
                    <th>{{ __('Paid') }}</th>
                    <th>{{ __('Due') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th class="pe-4 text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bills as $bill)
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold text-dark">{{ $bill->tenant->name }}</div>
                        <div class="smaller text-muted">
                            @foreach($bill->tenant->rooms as $room)
                                {{ $room->room_name }}@if(!$loop->last), @endif
                            @endforeach
                            (@foreach($bill->tenant->rooms->pluck('property.property_code')->unique() as $code)
                                {{ $code }}@if(!$loop->last), @endif
                            @endforeach)
                        </div>
                    </td>
                    <td>
                        <span class="text-dark fw-medium small">{{ \Carbon\Carbon::create($bill->year, $bill->month, 1)->translatedFormat('F, Y') }}</span>
                    </td>
                    <td class="fw-bold text-dark">${{ number_format($bill->total_amount, 2) }}</td>
                    <td class="text-success fw-bold">${{ number_format($bill->paid_amount, 2) }}</td>
                    <td class="text-danger fw-bold">${{ number_format($bill->total_amount - $bill->paid_amount, 2) }}</td>
                    <td>
                        @php
                            $class = $bill->status == 'paid' ? 'bg-success text-success' : ($bill->status == 'partial' ? 'bg-warning text-warning' : 'bg-danger text-danger');
                        @endphp
                        <span class="status-badge {{ $class }} bg-opacity-10">
                            {{ __($bill->status) }}
                        </span>
                    </td>
                    <td class="pe-4 text-end">
                        @if($bill->status != 'paid')
                        <button onclick="openPayModal({{ $bill }})" class="btn btn-success btn-pay px-3 py-1 shadow-sm">
                            <i class="fas fa-coins me-1"></i> {{ __('Pay') }}
                        </button>
                        @else
                        <span class="smaller text-muted fst-italic">{{ __('Paid on') }} {{ \Carbon\Carbon::parse($bill->payment_date)->translatedFormat('M d, Y') }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($bills->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $bills->links() }}
    </div>
    @endif
</div>

<!-- Payment Modal -->
<div class="modal fade" id="payModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">{{ __('Record Payment') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="payForm" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p id="bill_info" class="small text-muted mb-4 p-2 bg-light rounded border border-secondary border-opacity-10 text-center"></p>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">{{ __('Amount Paid ($)') }}</label>
                        <input type="number" step="0.01" name="paid_amount" id="paying_amount" required class="form-control form-control-lg border-2">
                        <div class="form-text text-danger fst-italic">{{ __('Remaining Due') }}: $<span id="remaining_due">0</span></div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">{{ __('Payment Date') }}</label>
                        <input type="date" name="payment_date" required value="{{ date('Y-m-d') }}" class="form-control border-2">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-success px-4 fw-bold">{{ __('Submit Payment') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openPayModal(bill) {
        const due = (bill.total_amount - bill.paid_amount).toFixed(2);
        $('#payForm').attr('action', '/bills/' + bill.id + '/pay');
        $('#bill_info').html('<strong>{{ __("Tenant") }}:</strong> ' + bill.tenant.name + '<br><strong>{{ __("Total Due") }}:</strong> $' + due);
        $('#paying_amount').val(due);
        $('#remaining_due').text(due);
        
        const payModal = new bootstrap.Modal(document.getElementById('payModal'));
        payModal.show();
    }
</script>
@endpush
@endsection
