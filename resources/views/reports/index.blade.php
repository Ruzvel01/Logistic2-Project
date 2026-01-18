@extends('layouts.log2home')

@section('content')
<style>
    /* Custom hover effect */
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.03);
        transition: 0.3s;
    }
    .card {
        border-radius: 12px;
    }
    thead th {
        border-top: none !important;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
</style>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-primary">
               <i class='bx bxs-file-doc' ></i>Driver Reports
            </h3>
            <p class="text-muted small mb-0">Manage and monitor all submitted driver expenses and reports.</p>
        </div>
        <button class="btn btn-primary btn-sm shadow-sm">
            <i class='bx bxs-download'></i> Export PDF
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
            <i class='bx bx-check-circle' ></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- TABLE CARD --}}
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 text-uppercase text-secondary small fw-bolder">Type</th>
                        <th class="text-uppercase text-secondary small fw-bolder">Trip / Driver</th>
                        <th class="text-uppercase text-secondary small fw-bolder">Amount</th>
                        <th class="text-uppercase text-secondary small fw-bolder">Location</th>
                        <th class="text-uppercase text-secondary small fw-bolder">Date</th>
                        <th class="text-uppercase text-secondary small fw-bolder">Description</th>
                        <th class="text-uppercase text-secondary small fw-bolder text-center">Proof</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                    <tr>
                        <td class="ps-4">
                            <span class="badge rounded-pill {{ $report->report_type == 'Gas' ? 'bg-info' : 'bg-warning' }} px-3">
                                {{ $report->report_type }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-dark">ID: {{ $report->trip_id ?? 'N/A' }}</span>
                                <small class="text-muted"><i class="fas fa-user-circle me-1"></i>{{ $report->driver_id ?? 'No Driver' }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="fw-bold text-success">₱{{ number_format($report->amount ?? 0, 2) }}</span>
                        </td>
                        <td>
                            <span class="small text-muted"><i class="fas fa-map-marker-alt me-1 text-danger"></i>{{ $report->location ?? '-' }}</span>
                        </td>
                        <td>
                            <div class="small">
                                <div>{{ \Carbon\Carbon::parse($report->report_datetime)->format('M d, Y') }}</div>
                                <div class="text-muted small">{{ \Carbon\Carbon::parse($report->report_datetime)->format('h:i A') }}</div>
                            </div>
                        </td>
                        <td>
                            <p class="text-truncate mb-0 small" style="max-width: 180px;" title="{{ $report->description }}">
                                {{ $report->description ?? '-' }}
                            </p>
                        </td>
                        <td class="text-center">
                            @if($report->proof)
                                <a href="{{ asset('storage/' . $report->proof) }}" target="_blank" class="btn btn-sm btn-light border shadow-sm">
                                    <i class="fas fa-eye text-primary"></i>
                                </a>
                            @else
                                <span class="badge bg-light text-dark border">No File</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                           <i class='bx bxs-folder' ></i>
                            <h5 class="text-muted">No reports found</h5>
                            <p class="small text-secondary">New reports will appear here once submitted.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection