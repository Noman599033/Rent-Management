@extends('layouts.app')

@section('title', 'Manage Properties')

@push('styles')
<style>
    .table-container { border-radius: 1rem; overflow: hidden; border: none; }
    .table thead th { background: #f8f9fa; color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05rem; }
    .btn-rounded { border-radius: 0.75rem; }
    .modal-content { border-radius: 1.25rem; border: none; }
</style>
@endpush

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-12 col-sm-auto me-auto">
        <h1 class="h3 fw-bold text-dark mb-0">{{ __('Properties') }}</h1>
    </div>
    <div class="col-12 col-sm-auto">
        <button class="btn btn-primary btn-rounded fw-bold px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-house-user me-2"></i> {{ __('Add Property') }}
        </button>
    </div>
</div>

<div class="card table-container shadow-sm mt-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">{{ __('Code') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Address') }}</th>
                    <th class="pe-4 text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($properties as $property)
                <tr>
                    <td class="ps-4">
                        <span class="fw-bold text-dark">{{ $property->property_code }}</span>
                    </td>
                    <td>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                            {{ $property->propertyType->name }}
                        </span>
                    </td>
                    <td>
                        <span class="text-muted small">{{ $property->address }}</span>
                    </td>
                    <td class="pe-4 text-end">
                        <div class="btn-group shadow-sm rounded-pill overflow-hidden border">
                            <button onclick="editProperty({{ $property }})" class="btn btn-white btn-sm px-3">
                                <i class="fas fa-edit text-primary"></i>
                            </button>
                            <form action="{{ route('properties.destroy', $property) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-white btn-sm px-3 border-start">
                                    <i class="fas fa-trash text-danger"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">{{ __('Add New Property') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('properties.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">{{ __('Property Type') }}</label>
                        <select name="property_type_id" required class="form-select border-2">
                            @foreach($types as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">{{ __('Property Code') }}</label>
                        <input type="text" name="property_code" required class="form-control border-2" placeholder="{{ __('e.g. H01, S01') }}">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">{{ __('Address') }}</label>
                        <textarea name="address" required class="form-control border-2" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">{{ __('Save Property') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">{{ __('Edit Property') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">{{ __('Property Type') }}</label>
                        <select name="property_type_id" id="edit_type" required class="form-select border-2">
                            @foreach($types as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">{{ __('Property Code') }}</label>
                        <input type="text" name="property_code" id="edit_code" required class="form-control border-2">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">{{ __('Address') }}</label>
                        <textarea name="address" id="edit_address" required class="form-control border-2" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">{{ __('Update Property') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function editProperty(property) {
        $('#editForm').attr('action', '/properties/' + property.id);
        $('#edit_type').val(property.property_type_id);
        $('#edit_code').val(property.property_code);
        $('#edit_address').val(property.address);
        
        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }
</script>
@endpush
@endsection
