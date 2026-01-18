@extends('layouts.log2home')
@section('title', 'Reservations')

@section('content')
<style>
    .bg-success-soft { background-color: #e8fadf; }
    .bg-info-soft { background-color: #e0f7fa; }
    .nav-tabs-custom .nav-link { color: #6c757d; border: none; border-bottom: 2px solid transparent; font-weight: 600; padding: 10px 20px; }
    .nav-tabs-custom .nav-link.active { color: #0d6efd; border-bottom: 2px solid #0d6efd; background: none; }
    .table thead th { border-top: none; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; }
    .avatar-circle { width: 32px; height: 32px; background-color: #0d6efd; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 0.8rem; fw-bold; }
</style>

<div class="container-fluid reservation-container py-4">
    {{-- Alerts --}}
    @if(session('success')) <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert"><i class="fas fa-check-circle me-2"></i> {{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> @endif
    @if(session('error')) <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert"><i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> @endif

    {{-- TOP: AVAILABLE VEHICLES --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
            <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-car me-2 text-primary"></i> Available Vehicles</h5>
            <span class="badge bg-primary rounded-pill">{{ count($activeVehicles) }} Active</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Plate No</th><th>Model / Type</th><th>Status</th><th class="text-center">Action</th></tr>
                </thead>
                <tbody>
                    @forelse($activeVehicles as $vehicle)
                    <tr>
                        <td class="fw-bold">{{ $vehicle->plate_no }}</td>
                        <td><div class="fw-bold">{{ $vehicle->model }}</div><small class="text-muted">{{ $vehicle->type }}</small></td>
                        <td>
    @if($vehicle->status == 'In-Use')
        <span class="badge bg-warning text-dark">Dispatched / Available for Booking</span>
    @else
        <span class="badge bg-success-soft text-success">Available</span>
    @endif
</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-primary px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#reserveModal{{ $vehicle->id }}"><i class="fas fa-calendar-plus me-1"></i> Book Now</button>
                            @include('reservations.reserve_modal', ['vehicle' => $vehicle])
                        </td>
                    </tr>
                    @empty <tr><td colspan="4" class="text-center py-4 text-muted">No vehicles found.</td></tr> @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- BOTTOM: LOGS (Dito ang Focus ng Search) --}}
    <div class="card shadow-sm border-0" id="managementSection">
        <div class="card-header bg-white pt-3 border-0">
            <h5 class="fw-bold mb-3"><i class="fas fa-history me-2 text-primary"></i> Reservation Management</h5>
            <ul class="nav nav-tabs nav-tabs-custom" id="logTabs" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#all-logs" type="button">All Records</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#active-logs" type="button">Active Reservations</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#request-logs" type="button">Pending Requests</button></li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="all-logs" role="tabpanel">
                    {{-- Search Form with Anchor --}}
                    <form method="GET" action="{{ route('reservations.index') }}#managementSection" class="row g-2 mb-3">
                        <div class="col-md-9">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search records..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-sm btn-dark w-100">Search</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="table-light">
                                <tr><th>Date</th><th>Vehicle</th><th>Reserved By</th><th>Schedule</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @forelse($reservations as $r)
                                <tr>
                                    <td class="small">{{ $r->created_at->format('M d, Y') }}</td>
                                    <td><div class="fw-bold">{{ $r->vehicle->model }}</div><small class="text-muted">{{ $r->vehicle->plate_no }}</small></td>
                                    <td><div class="d-flex align-items-center"><div class="avatar-circle me-2">{{ substr($r->reserved_by, 0, 1) }}</div><span class="small fw-bold">{{ $r->reserved_by }}</span></div></td>
                                    <td class="small">
                                        <div><strong>In:</strong> {{ \Carbon\Carbon::parse($r->start_time)->format('M d, g:i A') }}</div>
                                        <div><strong>Out:</strong> {{ \Carbon\Carbon::parse($r->end_time)->format('M d, g:i A') }}</div>
                                    </td>
                                    <td>
                                        @php $badgeColor = ['Reserved' => 'warning text-dark', 'Dispatched' => 'info text-white', 'Completed' => 'success', 'Cancelled' => 'danger'][$r->status] ?? 'secondary'; @endphp
                                        <span class="badge bg-{{ $badgeColor }}">{{ $r->status }}</span>
                                    </td>
                                </tr>
                                @empty <tr><td colspan="5" class="text-center py-4">No records found.</td></tr> @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                {{-- TAB 2: ACTIVE ONLY --}}
                <div class="tab-pane fade" id="active-logs" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light"><tr><th>Vehicle</th><th>Schedule</th><th>User</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($reservations->whereIn('status', ['Reserved', 'Dispatched']) as $r)
                                <tr><td>{{ $r->vehicle->plate_no }}</td><td>{{ \Carbon\Carbon::parse($r->start_time)->format('M d, h:i A') }}</td><td>{{ $r->reserved_by }}</td><td><span class="badge bg-primary">{{ $r->status }}</span></td></tr>
                                @empty <tr><td colspan="4" class="text-center py-4 text-muted">No active reservations.</td></tr> @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>


                <div class="tab-pane fade" id="request-logs" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>Requester</th><th>Vehicle Type</th><th>Purpose</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            @forelse($pendingRequests as $req)
                            <tr>
                                <td>{{ $req->reserved_by }}</td>
                                <td>{{ $req->vehicle->model }}</td>
                                <td>{{ $req->purpose }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#reserveModal{{ $req->vehicle_id }}">
                                            <i class="fas fa-check me-1"></i> Process
                                        </button>
                                        <form action="{{ route('reservations.destroy', $req->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger rounded-pill"><i class="fas fa-times"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty <tr><td colspan="4" class="text-center py-4 text-muted">No pending requests.</td></tr> @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Scroll Fix: Pag may search, i-focus sa management card
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('search')) {
        const target = document.getElementById("managementSection");
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // Date Checker (Dati mong logic)
    document.querySelectorAll('.date-checker').forEach(input => {
        input.addEventListener('change', function () {
            const vehicleId = this.dataset.vehicleId;
            const selectedDate = this.value.split('T')[0];
            const reservedDates = JSON.parse(this.dataset.reserved || '[]');
            const alertBox = document.getElementById(alert${vehicleId});
            const submitBtn = document.getElementById(submitBtn${vehicleId});

            if (reservedDates.includes(selectedDate)) {
                alertBox.classList.remove('d-none');
                submitBtn.disabled = true;
                submitBtn.classList.replace('btn-primary', 'btn-secondary');
            } else {
                alertBox.classList.add('d-none');
                submitBtn.disabled = false;
                submitBtn.classList.replace('btn-secondary', 'btn-primary');
            }
        });
    });
});
</script>
@endsection