@extends('layouts.app')

@section('title', 'Manage Tenants')

@push('styles')
<style>
    .table-container { border-radius: 1rem; overflow: hidden; border: none; }
    .table thead th { background: #f8f9fa; border-bottom: 2px solid #eef2f7; color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.025em; }
    .btn-rounded { border-radius: 0.75rem; }
    .modal-content { border-radius: 1.25rem; border: none; }
</style>
@endpush

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-12 col-sm-auto me-auto">
        <h1 class="h3 fw-bold text-dark mb-0">{{ __('Manage Tenants') }}</h1>
    </div>
    <div class="col-12 col-sm-auto">
        <button class="btn btn-primary btn-rounded fw-bold px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-user-plus me-2"></i> {{ __('Add Tenant') }}
        </button>
    </div>
</div>

<div class="card table-container shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">{{ __('Tenant') }}</th>
                    <th>{{ __('Rooms / Units') }}</th>
                    <th>{{ __('Monthly Rent') }}</th>
                    <th>{{ __('Phone') }}</th>
                    <th>{{ __('Internet') }}</th>
                    <th>{{ __('Advance') }}</th>
                    <th>{{ __('Prev. Due') }}</th>
                    <th>{{ __('Move In') }}</th>
                    <th class="pe-4 text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tenants as $tenant)
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold text-dark">{{ $tenant->name }}</div>
                        @if($tenant->nid_path)
                            <a href="{{ asset('storage/' . $tenant->nid_path) }}" target="_blank" class="smaller text-primary text-decoration-none">{{ __('View NID') }}</a>
                        @endif
                    </td>
                    <td>
                        @foreach($tenant->rooms as $room)
                            <div class="d-flex align-items-center mb-1">
                                <span class="badge bg-primary bg-opacity-10 text-primary me-2">{{ $room->room_name }}</span>
                                <span class="smaller text-muted">{{ $room->property->property_code }}</span>
                            </div>
                        @endforeach
                    </td>
                    <td>
                        <div class="fw-bold text-dark">${{ number_format($tenant->rooms->sum('rent_amount') + $tenant->rooms->sum('utility_bill') + $tenant->internet_bill, 2) }}</div>
                        <div class="smaller text-muted">Incl. Utilities @if($tenant->use_internet) + Internet @endif</div>
                    </td>
                    <td class="text-muted small">{{ $tenant->phone ?? __('N/A') }}</td>
                    <td>
                        @if($tenant->use_internet)
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2">{{ __('Enabled') }}</span>
                        @else
                            <span class="badge bg-light text-muted border rounded-pill px-2">{{ __('Disabled') }}</span>
                        @endif
                    </td>
                    <td class="text-success fw-bold">${{ number_format($tenant->advance_amount, 2) }}</td>
                    <td class="text-danger fw-bold">${{ number_format($tenant->previous_due, 2) }}</td>
                    <td class="text-muted small">{{ \Carbon\Carbon::parse($tenant->move_in_date)->translatedFormat('M d, Y') }}</td>
                    <td class="pe-4 text-end">
                        <div class="btn-group shadow-sm rounded-pill overflow-hidden border">
                            <a href="{{ route('tenants.report', $tenant) }}" class="btn btn-white btn-sm px-3" title="{{ __('History') }}">
                                <i class="fas fa-history text-indigo"></i>
                            </a>
                            <button onclick="editTenant({{ $tenant }})" class="btn btn-white btn-sm px-3 border-start">
                                <i class="fas fa-edit text-primary"></i>
                            </button>
                            <form action="{{ route('tenants.destroy', $tenant) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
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
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">{{ __('Add New Tenant') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tenants.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Select Rooms / Units') }}</label>
                            <select name="room_ids[]" required multiple class="form-select border-2" style="height: 120px;">
                                @foreach($activeRooms as $room)
                                    <option value="{{ $room->id }}">{{ $room->property->property_code }} - {{ $room->room_name }}</option>
                                @endforeach
                            </select>
                            <div class="smaller text-muted mt-1">Hold Ctrl (Cmd) to select multiple</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Tenant Name') }}</label>
                            <input type="text" name="name" required class="form-control border-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Phone Number') }}</label>
                            <input type="text" name="phone" class="form-control border-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Move In Date') }}</label>
                            <input type="date" name="move_in_date" required class="form-control border-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Advance Amount ($)') }}</label>
                            <input type="number" step="0.01" name="advance_amount" required class="form-control border-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Previous Year Due ($)') }}</label>
                            <input type="number" step="0.01" name="previous_due" required class="form-control border-2">
                        </div>
                        <div class="col-12">
                            <div class="form-check p-3 bg-light rounded border border-secondary border-opacity-10">
                                <input type="checkbox" name="use_internet" id="add_use_internet" class="form-check-input ms-0 me-3">
                                <label for="add_use_internet" class="form-check-label fw-bold text-primary">{{ __('Include Internet Service in monthly bill') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">{{ __('NID Attachment (Image/PDF)') }}</label>
                            <input type="file" name="nid_attachment" class="form-control border-2">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">{{ __('Save Tenant') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">{{ __('Edit Tenant') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Select Rooms / Units') }}</label>
                            <select name="room_ids[]" id="edit_room_ids" required multiple class="form-select border-2" style="height: 120px;">
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" class="{{ $room->active_yn == 'N' ? 'text-danger' : '' }}">
                                        {{ $room->property->property_code }} - {{ $room->room_name }} {{ $room->active_yn == 'N' ? '(' . __('Inactive') . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Tenant Name') }}</label>
                            <input type="text" name="name" id="edit_name" required class="form-control border-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Phone Number') }}</label>
                            <input type="text" name="phone" id="edit_phone" class="form-control border-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Move In Date') }}</label>
                            <input type="date" name="move_in_date" id="edit_move_in" required class="form-control border-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Advance Amount ($)') }}</label>
                            <input type="number" step="0.01" name="advance_amount" id="edit_advance" required class="form-control border-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">{{ __('Previous Year Due ($)') }}</label>
                            <input type="number" step="0.01" name="previous_due" id="edit_due" required class="form-control border-2">
                        </div>
                        <div class="col-12">
                            <div class="form-check p-3 bg-light rounded border border-secondary border-opacity-10">
                                <input type="checkbox" name="use_internet" id="edit_use_internet" class="form-check-input ms-0 me-3">
                                <label for="edit_use_internet" class="form-check-label fw-bold text-primary">{{ __('Include Internet Service in monthly bill') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">{{ __('NID Attachment (Leave blank to keep current)') }}</label>
                            <input type="file" name="nid_attachment" class="form-control border-2">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">{{ __('Update Tenant') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function editTenant(tenant) {
        $('#editForm').attr('action', '/tenants/' + tenant.id);
        
        // Select multiple room IDs
        const roomIds = tenant.rooms.map(r => r.id);
        $('#edit_room_ids').val(roomIds);
        
        $('#edit_name').val(tenant.name);
        $('#edit_phone').val(tenant.phone);
        $('#edit_move_in').val(tenant.move_in_date);
        $('#edit_advance').val(tenant.advance_amount);
        $('#edit_due').val(tenant.previous_due);
        $('#edit_use_internet').prop('checked', tenant.use_internet == 1);
        
        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }
</script>
@endpush
@endsection
