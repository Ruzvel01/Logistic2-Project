@extends('layouts.log2home')
@section('title', 'Dispatch Optimization')

@section('content')
<style>
    .btn-light-custom {
        transition: all 0.3s ease;
        border: none !important;
    }
    /* Hover para sa System Live (Blue) */
    .bg-primary-subtle:hover {
        background-color: #0d6efd !important;
        color: white !important;
        transform: translateY(-2px);
    }
    /* Hover para sa Generate Report (Cyan) */
    .bg-info-subtle:hover {
        background-color: #0dcaf0 !important;
        color: white !important;
        transform: translateY(-2px);
    }
</style>
<div class="container-fluid">
 <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 text-dark">Optimization</h4>
    <div class="d-flex gap-2"> 
        <div class="badge bg-primary-subtle text-primary px-3 py-2 shadow-sm d-flex align-items-center btn-light-custom" 
             style="cursor: default;">
            <i class="fas fa-check-circle me-2"></i> System Live
        </div>
        
        <button class="badge bg-info-subtle text-info px-3 py-2 shadow-sm d-flex align-items-center btn-light-custom" 
                style="cursor: pointer;">
            <i class="fas fa-chart-line me-2"></i> AI Generate Report
        </button>
    </div>
</div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #dc3545 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small uppercase mb-1 fw-bold">Maintenance</p>
                            <h4 class="fw-bold text-danger">4 Units</h4>
                        </div>
                        <div class="icon-box bg-danger-subtle p-2 rounded">
                            <i class="fas fa-tools text-danger"></i>
                        </div>
                    </div>
                    <small class="text-muted">Due for service today</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #0d6efd !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small uppercase mb-1 fw-bold">Active Drivers</p>
                            <h4 class="fw-bold text-primary">12 / 15</h4>
                        </div>
                        <div class="icon-box bg-primary-subtle p-2 rounded">
                            <i class="fas fa-user-tie text-primary"></i>
                        </div>
                    </div>
                    <small class="text-muted">80% Utilization rate</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #198754 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small uppercase mb-1 fw-bold">Vehicles Ready</p>
                            <h4 class="fw-bold text-success">18 Units</h4>
                        </div>
                        <div class="icon-box bg-success-subtle p-2 rounded">
                            <i class="fas fa-truck text-success"></i>
                        </div>
                    </div>
                    <small class="text-muted">Available for dispatch</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #ffc107 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small uppercase mb-1 fw-bold">Pending Dispatch</p>
                            <h4 class="fw-bold text-warning">7 Orders</h4>
                        </div>
                        <div class="icon-box bg-warning-subtle p-2 rounded">
                            <i class="fas fa-shipping-fast text-warning"></i>
                        </div>
                    </div>
                    <small class="text-muted">Awaiting assignment</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-lightbulb text-warning me-2"></i>Smart Optimization Suggestions
                    </h6>
                </div>
                <div class="card-body pt-0">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="small fw-bold text-danger"><i class="fas fa-tools me-2"></i>Maintenance Savings</h6>
                                <p class="small mb-0 text-muted">
                                    Base sa 4 units na due, i-group ang service sa iisang provider para makakuha ng <strong>10% bulk discount</strong>.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="small fw-bold text-primary"><i class="fas fa-gas-pump me-2"></i>Cost Efficiency</h6>
                                <p class="small mb-0 text-muted">
                                    I-optimize ang Route Planning sa 7 pending orders. Maaaring mabawasan ang fuel cost ng <strong>15%</strong> sa pamamagitan ng route batching.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="small fw-bold text-success"><i class="fas fa-truck-loading me-2"></i>Vehicle Optimization</h6>
                                <p class="small mb-0 text-muted">
                                    Gamitin ang 18 ready units para sa back-to-back trips. Iwasan ang empty backhauls para ma-maximize ang revenue per km.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4 border-0 shadow-sm p-4">
        <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-plus-circle me-2"></i>Add New Optimization Plan</h6>
        <form action="{{ route('optimizations.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Optimization Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Fuel Efficiency" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Type</label>
                    <select name="type" class="form-select" required>
                        <option value="cost">Cost Optimization</option>
                        <option value="driver">Driver Allocation</option>
                        <option value="maintenance">Maintenance Logic</option>
                        <option value="vehicle">Vehicle Capacity</option>
                        <option value="trip">Route Planning</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold">Savings Target (%)</label>
                    <div class="input-group">
                        <input type="number" step="0.01" name="value" class="form-control" placeholder="0">
                        <span class="input-group-text small">%</span>
                    </div>
                    <small class="text-muted" style="font-size: 10px;">Target reduction amount</small>
                </div>

                <div class="col-md-5">
                    <label class="form-label small fw-bold">Remarks / Notes</label>
                    <input type="text" name="description" class="form-control" placeholder="Optional details...">
                </div>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary px-4 shadow-sm">
                    <i class="fas fa-save me-2"></i>Save Optimization
                </button>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-center mb-3 px-2">
            <h6 class="fw-bold mb-0 text-secondary">Active Optimization Records</h6>
            <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-download me-1"></i> Export</button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0">Title</th>
                        <th class="border-0">Type</th>
                        <th class="border-0 text-center">Value (%)</th>
                        <th class="border-0">Status</th>
                        <th class="border-0">Created Date</th>
                        <th class="border-0 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($optimizations as $opt)
                    <tr>
                        <td><span class="fw-bold">{{ $opt->title }}</span></td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ ucfirst($opt->type) }}</span>
                        </td>
                        <td class="text-center fw-bold text-success">{{ $opt->value ? $opt->value . '%' : 'N/A' }}</td>
                        <td>
                            @if($opt->status)
                                <span class="badge bg-success-subtle text-success">● Active</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">○ Inactive</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $opt->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <form action="{{ route('optimizations.destroy', $opt->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-link text-danger p-0 ms-2" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-folder-open fa-2x mb-3 d-block"></i>
                            No optimization records found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection