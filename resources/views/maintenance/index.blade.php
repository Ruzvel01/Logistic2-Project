@extends('layouts.log2home')
@section('title', 'Vehicle Maintenance')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h4 class="fw-bold mb-0 text-uppercase tracking-wide">🔧 Maintenance Records</h4>
            <small class="text-muted">Manage and track your vehicle health history</small>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#addMaintenanceModal">
                <i class="fas fa-plus-circle me-1"></i> Add Maintenance
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4">Vehicle</th>
                            <th>Description</th>
                            <th>Cost</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($maintenances as $m)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $m->vehicle->plate_no }}</div>
                                <small class="text-muted">{{ $m->vehicle->model }}</small>
                            </td>
                            <td><span class="text-truncate d-inline-block" style="max-width: 200px;">{{ $m->description }}</span></td>
                            <td class="fw-semibold">{{ $m->cost ? '₱'.number_format($m->cost,2) : '-' }}</td>
                            <td>
                                <span class="badge-status {{ strtolower($m->status) }}">
                                    {{ $m->status }}
                                </span>
                            </td>
                            <td>{{ $m->maintenance_date?->format('M d, Y') ?? '-' }}</td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    @if($m->status == 'Pending')
                                    <form action="{{ route('maintenance.status', $m->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success rounded-pill px-3">Complete</button>
                                    </form>
                                    @endif
                                    <form action="{{ route('maintenance.destroy', $m->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Delete this record?')">
                                           <i class='bx bx-trash'></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="mb-2">📭</div>
                                No maintenance records found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addMaintenanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('maintenance.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 bg-light">
                    <h5 class="modal-title fw-bold">Add New Maintenance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Vehicle</label>
                        <select name="vehicle_id" class="form-select custom-input" required>
                            <option value="">-- Select Vehicle --</option>
                            @foreach($vehicles as $v)
                                <option value="{{ $v->id }}">{{ $v->plate_no }} - {{ $v->model }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <input type="text" name="description" class="form-control custom-input" required placeholder="e.g. Change Oil, Brake Check">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Cost (PHP)</label>
                            <input type="number" step="0.01" name="cost" class="form-control custom-input" placeholder="0.00">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Date</label>
                            <input type="date" name="maintenance_date" class="form-control custom-input">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4">Save Record</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection