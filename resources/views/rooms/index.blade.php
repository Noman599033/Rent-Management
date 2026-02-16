@extends('layouts.app')

@section('title', 'Manage Rooms')

@push('styles')
<style>
    .table-container { border-radius: 1rem; overflow: hidden; border: none; }
    .table thead th { background: #f8f9fa; color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05rem; }
    .btn-rounded { border-radius: 0.75rem; }
    .modal-content { border-radius: 1.25rem; border: none; }
    .w-fit { width: fit-content; }
</style>
@endpush

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-12 col-sm-auto me-auto">
        <h1 class="h3 fw-bold text-dark mb-0">{{ __('Room Setup') }}</h1>
    </div>
    <div class="col-12 col-sm-auto">
        <button class="btn btn-primary btn-rounded fw-bold px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i> {{ __('Add Room') }}
        </button>
    </div>
</div>

<div class="card table-container shadow-sm mt-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">{{ __('Property') }}</th>
                    <th>{{ __('Room Name') }}</th>
                    <th>{{ __('Rent') }}</th>
                    <th>{{ __('Utility') }}</th>
                    <th class="text-primary fw-bold">{{ __('Room Rent') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th class="pe-4 text-end">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                <tr>
                    <td class="ps-4">
                        <span class="fw-bold text-primary">{{ $room->property->property_code }}</span>
                    </td>
                    <td>
                        <span class="fw-semibold text-dark">{{ $room->room_name }}</span>
                    </td>
                    <td class="text-muted small">${{ number_format($room->rent_amount, 2) }}</td>
                    <td class="text-muted small">${{ number_format($room->utility_bill, 2) }}</td>
                    <td class="text-primary fw-bold">${{ number_format($room->rent_amount + $room->utility_bill, 2) }}</td>
                    <td>
                        @if(($room->active_yn ?? 'Y') == 'N')
                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3">{{ __('Inactive') }}</span>
                        @elseif($room->tenant_id)
                            <div class="d-flex flex-column">
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 mb-1 w-fit">{{ __('Occupied') }}</span>
                                
                            </div>
                        @else
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">{{ __('Free') }}</span>
                        @endif
                    </td>
                    <td class="pe-4 text-end">
                        <div class="btn-group shadow-sm rounded-pill overflow-hidden border">
                            <button onclick="editRoom({{ $room }})" class="btn btn-white btn-sm px-3">
                                <i class="fas fa-edit text-primary"></i>
                            </button>
                            <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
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
                <h5 class="modal-title fw-bold">{{ __('Add New Room') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('rooms.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">{{ __('Select Property') }}</label>
                        <select name="property_id" required class="form-select border-2">
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}">{{ $property->property_code }} - {{ $property->address }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">{{ __('Room Name / Number') }}</label>
                        <input type="text" name="room_name" required class="form-control border-2" placeholder="{{ __('e.g. Room 101, Shop A') }}">
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('Base Rent') }}</label>
                            <input type="number" step="0.01" name="rent_amount" required class="form-control border-2">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('Utility') }}</label>
                            <input type="number" step="0.01" name="utility_bill" value="{{ $default_utility }}" required class="form-control border-2">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label small fw-bold">{{ __('Status') }}</label>
                        <select name="active_yn" class="form-select border-2">
                            <option value="Y">{{ __('Active') }}</option>
                            <option value="N">{{ __('Inactive') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">{{ __('Save Room') }}</button>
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
                <h5 class="modal-title fw-bold">{{ __('Edit Room') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">{{ __('Select Property') }}</label>
                        <select name="property_id" id="edit_property_id" required class="form-select border-2">
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}">{{ $property->property_code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">{{ __('Room Name') }}</label>
                        <input type="text" name="room_name" id="edit_room_name" required class="form-control border-2">
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('Rent') }}</label>
                            <input type="number" step="0.01" name="rent_amount" id="edit_rent" required class="form-control border-2">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">{{ __('Utility') }}</label>
                            <input type="number" step="0.01" name="utility_bill" id="edit_utility" required class="form-control border-2">
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label small fw-bold">{{ __('Status') }}</label>
                        <select name="active_yn" id="edit_active_yn" class="form-select border-2">
                            <option value="Y">{{ __('Active') }}</option>
                            <option value="N">{{ __('Inactive') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">{{ __('Update Room') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function editRoom(room) {
        $('#editForm').attr('action', '/rooms/' + room.id);
        $('#edit_property_id').val(room.property_id);
        $('#edit_room_name').val(room.room_name);
        $('#edit_rent').val(room.rent_amount);
        $('#edit_utility').val(room.utility_bill);
        $('#edit_active_yn').val(room.active_yn);
        
        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }
</script>
@endpush
@endsection
