@extends('layouts.app')

@section('title', __('Property Attachments'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">{{ __('Property Attachments') }}</h1>
        <p class="text-muted small mb-0">{{ __('Manage and view documents property-wise.') }}</p>
    </div>
    <button class="btn btn-primary d-flex align-items-center fw-bold px-4 shadow-sm border-0" style="border-radius: 0.75rem;" data-bs-toggle="modal" data-bs-target="#uploadModal">
        <i class="fas fa-file-upload me-2"></i> {{ __('Upload New') }}
    </button>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 1rem;">
    <div class="card-body p-3">
        <form action="{{ route('attachments.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label smaller fw-bold text-muted mb-1 text-uppercase">{{ __('Property') }}</label>
                <select name="property_id" class="form-select border-2">
                    <option value="">{{ __('All Properties') }}</option>
                    @foreach($properties as $property)
                        <option value="{{ $property->id }}" {{ request('property_id') == $property->id ? 'selected' : '' }}>
                            {{ $property->property_code }} - {{ $property->address }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label smaller fw-bold text-muted mb-1 text-uppercase">{{ __('Upload Date') }}</label>
                <input type="date" name="date" value="{{ request('date') }}" class="form-control border-2">
            </div>
            <div class="col-12 col-md-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark fw-bold w-100">{{ __('Filter') }}</button>
                    <a href="{{ route('attachments.index') }}" class="btn btn-light border-2 fw-bold w-100">{{ __('Reset') }}</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Attachment List -->
<div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 1.25rem;">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 py-3 small text-uppercase fw-bold text-muted">{{ __('Document Name') }}</th>
                    <th class="py-3 small text-uppercase fw-bold text-muted">{{ __('Property') }}</th>
                    <th class="py-3 small text-uppercase fw-bold text-muted">{{ __('Upload Date') }}</th>
                    <th class="pe-4 py-3 small text-uppercase fw-bold text-muted text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($attachments as $attachment)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary me-3">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <span class="fw-bold text-dark">{{ $attachment->file_name }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            {{ $attachment->property->property_code }}
                        </span>
                    </td>
                    <td class="text-muted small">
                        {{ \Carbon\Carbon::parse($attachment->upload_date)->format('M d, Y') }}
                    </td>
                    <td class="pe-4 text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary fw-bold px-3">
                                <i class="fas fa-eye me-1"></i> {{ __('View') }}
                            </a>
                            <form action="{{ route('attachments.destroy', $attachment) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="text-muted fst-italic mb-3">{{ __('No attachments found.') }}</div>
                        <img src="https://illustrations.popsy.co/amber/no-results.svg" width="150" alt="No reports">
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($attachments->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $attachments->links() }}
    </div>
    @endif
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">{{ __('Upload Attachments') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('attachments.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">{{ __('Select Property') }}</label>
                        <select name="property_id" required class="form-select border-2">
                            <option value="">{{ __('Select...') }}</option>
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}">{{ $property->property_code }} - {{ $property->address }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted text-uppercase">{{ __('Choose Files') }}</label>
                        <input type="file" name="attachments[]" multiple required class="form-control border-2 shadow-sm">
                        <p class="smaller text-muted mt-2 mb-0">
                            <i class="fas fa-info-circle me-1"></i> {{ __('You can select multiple files. Max 5MB per file.') }}
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm" style="border-radius: 0.5rem;">{{ __('Upload Files') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
