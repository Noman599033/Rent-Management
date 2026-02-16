@extends('layouts.app')

@section('title', __('Common Setup'))

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 fw-bold text-dark mb-0">{{ __('Common Setup') }}</h1>
        <p class="text-muted">{{ __('Configure default values for billing.') }}</p>
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-6">
        <div class="card shadow-sm border-0" style="border-radius: 1.25rem;">
            <div class="card-body p-4">
                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small">{{ __('Default Utility Bill') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-2">$</span>
                            <input type="number" step="0.01" name="default_utility_bill" value="{{ $utility_bill }}" class="form-control border-2" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small">{{ __('Default Internet Bill') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-2">$</span>
                            <input type="number" step="0.01" name="default_internet_bill" value="{{ $internet_bill }}" class="form-control border-2" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2" style="border-radius: 0.75rem;">
                        {{ __('Save Settings') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
