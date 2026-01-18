@extends('layouts.log2home')
@section('title', 'Cost Analysis')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    .custom-card {
        border: none;
        border-radius: 15px;
        transition: transform 0.3s ease;
        background-color: #ffffff;
    }
    .custom-card:hover {
        transform: translateY(-5px);
    }
    
    /* Pastel Icon Backgrounds */
    .icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 12px; /* Soft rounded square look */
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
    }
    .bg-light-blue { background-color: #e7f1ff; color: #0d6efd; }
    .bg-light-green { background-color: #e8f5e9; color: #2e7d32; }
    .bg-light-orange { background-color: #fff3e0; color: #ef6c00; }

    .cost-item {
        border-bottom: 1px solid #f8f9fa;
        padding: 10px 0;
    }
    .cost-item:last-child {
        border-bottom: none;
    }

    /* Custom Form Header Color */
    .form-header-custom {
        background: linear-gradient(45deg, #4e73df, #224abe); /* Soft Professional Blue */
        color: white;
        border: none;
    }
    
    .form-section {
        border-radius: 15px;
        overflow: hidden;
    }
    .badge.bg-light-blue { color: #0d6efd; border: 1px solid #cfe2ff; }
    .badge.bg-light-green { color: #198754; border: 1px solid #d1e7dd; }
    .badge.bg-light-orange { color: #fd7e14; border: 1px solid #ffe5d0; }

    .table thead th {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
</style>

<div class="container-fluid px-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Cost Analysis</h3>
            <p class="text-muted small">Monitoring your vehicle expenses</p>
        </div>
        <span class="badge bg-white text-dark border shadow-sm p-2 px-3 rounded-pill">
            <i class="far fa-calendar-alt me-1 text-primary"></i> {{ now()->format('F d, Y') }}
        </span>
    </div>

    <div class="row g-4">
        {{-- TOLL --}}
        <div class="col-md-4">
            <div class="card custom-card shadow-sm h-100">
                <div class="card-body">
                    <div class="icon-circle bg-light-blue">
                        <i class="fas fa-road fa-lg"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Toll Fees</h5>
                    <div class="list-container" style="max-height: 250px; overflow-y: auto;">
                        @forelse($tolls as $toll)
                            <div class="d-flex justify-content-between align-items-center cost-item">
                                <span class="text-secondary small">{{ $toll->description }}</span>
                                <span class="fw-bold text-dark">₱{{ number_format($toll->amount, 2) }}</span>
                            </div>
                        @empty
                            <p class="text-center text-muted py-3 small">No toll records</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- PARKING --}}
        <div class="col-md-4">
            <div class="card custom-card shadow-sm h-100">
                <div class="card-body">
                    <div class="icon-circle bg-light-green">
                        <i class="fas fa-parking fa-lg"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Parking Fees</h5>
                    <div class="list-container" style="max-height: 250px; overflow-y: auto;">
                        @forelse($parks as $park)
                            <div class="d-flex justify-content-between align-items-center cost-item">
                                <span class="text-secondary small">{{ $park->description }}</span>
                                <span class="fw-bold text-dark">₱{{ number_format($park->amount, 2) }}</span>
                            </div>
                        @empty
                            <p class="text-center text-muted py-3 small">No parking records</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- MAINTENANCE --}}
        <div class="col-md-4">
            <div class="card custom-card shadow-sm h-100">
                <div class="card-body">
                    <div class="icon-circle bg-light-orange">
                        <i class="fas fa-tools fa-lg"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Maintenance</h5>
                    <div class="list-container" style="max-height: 250px; overflow-y: auto;">
                        @forelse($maintenance as $main)
                            <div class="d-flex justify-content-between align-items-center cost-item">
                                <span class="text-secondary small">{{ $main->description }}</span>
                                <span class="fw-bold text-dark">₱{{ number_format($main->amount, 2) }}</span>
                            </div>
                        @empty
                            <p class="text-center text-muted py-3 small">No maintenance records</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ADD COST FORM --}}
    <div class="card mt-5 border-0 shadow-sm form-section">
        <div class="card-header form-header-custom p-3">
            <h5 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2"></i>Add New Transaction</h5>
        </div>
        <div class="card-body p-4 bg-white">
            <form method="POST" action="{{ route('costs.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="small fw-bold text-muted mb-1">Category</label>
                        <select name="type" class="form-select border-0 bg-light shadow-none" required style="height: 45px;">
                            <option value="">Select Type</option>
                            <option value="toll">Toll</option>
                            <option value="parking">Parking</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="small fw-bold text-muted mb-1">Description</label>
                        <input type="text" name="description" class="form-control border-0 bg-light shadow-none" placeholder="e.g. SLEX Skyway" style="height: 45px;">
                    </div>

                    <div class="col-md-2">
                        <label class="small fw-bold text-muted mb-1">Amount</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light">₱</span>
                            <input type="number" name="amount" class="form-control border-0 bg-light shadow-none" placeholder="0.00" step="0.01" style="height: 45px;">
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label class="small fw-bold text-muted mb-1">Date</label>
                        <input type="date" name="cost_date" class="form-control border-0 bg-light shadow-none" style="height: 45px;">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100 fw-bold shadow-sm border-0" style="height: 45px; background-color: #4e73df;">
                            Save Record
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-5 border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white p-3 border-0">
            <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-history me-2 text-secondary"></i>Recent Cost Records</h5>
        </div>
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="border-0 px-3">Date</th>
                        <th class="border-0">Category</th>
                        <th class="border-0">Description</th>
                        <th class="border-0 text-end">Amount</th>
                        <th class="border-0 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($all_costs as $record)
                        <tr>
                            <td class="px-3">{{ \Carbon\Carbon::parse($record->cost_date)->format('M d, Y') }}</td>
                            <td>
                                @if($record->type == 'toll')
                                    <span class="badge bg-light-blue px-3 py-2 rounded-pill small">Toll</span>
                                @elseif($record->type == 'parking')
                                    <span class="badge bg-light-green px-3 py-2 rounded-pill small">Parking</span>
                                @else
                                    <span class="badge bg-light-orange px-3 py-2 rounded-pill small">Maintenance</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $record->description ?? '---' }}</td>
                            <td class="fw-bold text-end">₱{{ number_format($record->amount, 2) }}</td>
                            <td class="text-center">
                                {{-- Simple Delete Button --}}
                                <form action="{{ route('costs.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Sigurado ka bang gusto mong burahin ito?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-link text-danger p-0">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No transactions recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection