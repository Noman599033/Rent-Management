@extends('layouts.app')

@section('title', 'Generate Monthly Bills')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-12 col-md-6 col-lg-5">
        <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 1.5rem;">
            <div class="card-header bg-primary py-4 text-center border-0">
                <h3 class="fw-bold text-white mb-0">{{ __('Generate Bills') }}</h3>
                <p class="text-white text-opacity-75 small mb-0 mt-1">{{ __('Generate monthly bills for all active tenants') }}</p>
            </div>
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('bills.store_generate') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">{{ __('Select Month') }}</label>
                        <select name="month" required class="form-select form-select-lg border-2 shadow-sm">
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ date('n') == $m ? 'selected' : '' }}>
                                    {{ __(date('F', mktime(0, 0, 0, $m, 1))) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-5">
                        <label class="form-label small fw-bold text-muted text-uppercase">{{ __('Select Year') }}</label>
                        <select name="year" required class="form-select form-select-lg border-2 shadow-sm">
                            @foreach(range(date('Y') - 1, date('Y') + 1) as $y)
                                <option value="{{ $y }}" {{ date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold py-3 shadow-sm rounded-3">
                            <i class="fas fa-magic me-2"></i> {{ __('Generate Bills Now') }}
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light p-3 text-center border-0">
                <span class="text-muted smaller fst-italic">
                    <i class="fas fa-info-circle me-1"></i> {{ __('Bills will not be duplicated if they already exist for this period.') }}
                </span>
            </div>
        </div>
    </div>
</div>
@endsection
