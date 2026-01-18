@extends('layouts.log2home')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-card card-drivers">
        <div class="card-info">
            <h3>Total Drivers</h3>
            <p>{{ $drivertables->count() }}</p>
        </div>
        <div class="card-icon"><i class='bx bxs-user-circle'></i></div>
    </div>

    <div class="dashboard-card card-vehicles">
        <div class="card-info">
            <h3>Total Vehicles</h3>
            <p id="orders">{{ $totalVehicles }}</p>
        </div>
        <div class="card-icon"><i class='bx bxs-truck'></i></div>
    </div>

    <div class="dashboard-card card-reports">
        <div class="card-info">
            <h3>Monthly Reports</h3>
            <p>₱0</p>
        </div>
        <div class="card-icon"><i class='bx bx-trending-up'></i></div>
    </div>

   <div class="dashboard-card card-cost">
    <div class="card-info">
        <h3>Overall Cost</h3>
       <p id="overallCost"
   data-parking="{{ $parkingTotal }}"
   data-toll="{{ $tollTotal }}"
   data-maintenance="{{ $maintenanceTotal }}">
   ₱0
</p>
    </div>
    <div class="card-icon"><i class='bx bxs-report'></i></div>
</div>

</div>

<div class="main-dashboard-grid">
    <div class="charts-section">
        <div class="chart-card shadow-sm">
            <h3>Expected Cost </h3>
          <canvas id="salesChart" 
    data-parking="{{ $parkingTotal ?? 0 }}" 
    data-toll="{{ $tollTotal ?? 0 }}" 
    data-maintenance="{{ $maintenanceTotal ?? 0 }}">
</canvas>
        </div>
      <div class="chart-card shadow-sm">
    <h3>Page Activities</h3>
    <div class="material-pages-container">
        <a href="{{ route('optimizations.index') }}" class="page-item page-optimize">
            <div class="page-icon"><i class='bx bxs-zap'></i></div>
            <span class="page-label">Optimizations</span>
        </a>

        <a href="{{ route('vehicles.status') }}" class="page-item page-status">
            <div class="page-icon"><i class='bx bxs-check-shield'></i></div>
            <span class="page-label">Vehicles Status</span>
        </a>

        <a href="{{ route('dispatch.index') }}" class="page-item page-dispatch">
            <div class="page-icon"><i class='bx bxs-paper-plane'></i></div>
            <span class="page-label">Dispatched</span>
        </a>
    </div>
</div>
    </div>

    <div class="driver-status-section shadow-sm">
    <div class="section-header">
        <h3>Driver Status 
            <span class="count-pill online-bg">{{ $onlineCount }} Online</span>
            <span class="count-pill offline-bg">{{ $offlineCount }} Offline</span>
        </h3>
        <a href="#" class="view-all-link">View All</a>
    </div>
    
    <div class="driver-grid">
        @forelse($drivertables as $Drivertable)
            <div class="driver-item-card {{ $Drivertable->is_active ? 'is-online-bg' : 'is-offline-bg' }}">
                <div class="driver-avatar-wrapper">
                    <div class="driver-avatar-circle">
                        <i class='bx bxs-user'></i>
                    </div>
                    <span class="status-dot {{ $Drivertable->is_active ? 'online' : 'offline' }}"></span>
                </div>

                <div class="driver-details">
                    <h4>{{ $Drivertable->name }}</h4>
                    <small>ID: #{{ $Drivertable->id }}</small>
                </div>

                <div class="status-badge {{ $Drivertable->is_active ? 'online-badge' : 'offline-badge' }}">
                    {{ $Drivertable->is_active ? 'Online' : 'Offline' }}
                </div>
            </div>
        @empty
            <div class="no-drivers">
                <i class='bx bx-info-circle'></i>
                <p>No drivers found.</p>
            </div>
        @endforelse
    </div>
</div>
<div class="driver-status-section shadow-sm" style="margin-top: 20px;">
    <div class="section-header">
        <h3>Recent Reports 
            <span class="count-pill reports-bg">Recent 3</span>
        </h3>
        <a href="#" class="view-all-link">View Reports</a>
    </div>
    
    <div class="driver-grid">
        <div class="driver-item-card is-report-bg">
            <div class="driver-avatar-wrapper">
                <div class="driver-avatar-circle report-icon-circle">
                    <i class='bx bxs-file-pdf'></i>
                </div>
            </div>

            <div class="driver-details">
                <h4>Fuel Consumption Report</h4>
                <small>Generated: Jan 13, 2026</small>
            </div>

            <div class="status-badge report-badge">
                Completed
            </div>
        </div>

        <div class="driver-item-card is-report-bg">
            <div class="driver-avatar-wrapper">
                <div class="driver-avatar-circle report-icon-circle">
                    <i class='bx bxs- spreadsheet'></i>
                </div>
            </div>

            <div class="driver-details">
                <h4>Driver Attendance Log</h4>
                <small>Generated: Jan 12, 2026</small>
            </div>

            <div class="status-badge report-badge">
                Completed
            </div>
        </div>

        <div class="driver-item-card is-report-bg">
            <div class="driver-avatar-wrapper">
                <div class="driver-avatar-circle report-icon-circle">
                    <i class='bx bxs-pie-chart-alt-2'></i>
                </div>
            </div>

            <div class="driver-details">
                <h4>Maintenance Expenses</h4>
                <small>Generated: Jan 10, 2026</small>
            </div>

            <div class="status-badge report-badge">
                Completed
            </div>
        </div>
    </div>
</div>
</div>
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {

    /* ======================
       OVERALL COST COUNT UP
    ====================== */
    const costEl = document.getElementById("overallCost");

    if (costEl) {
        const parking = Number(costEl.dataset.parking) || 0;
        const toll = Number(costEl.dataset.toll) || 0;
        const maintenance = Number(costEl.dataset.maintenance) || 0;

        const target = parking + toll + maintenance;
        let current = 0;

        const counter = setInterval(() => {
            current += Math.ceil(target / 60);
            if (current >= target) {
                current = target;
                clearInterval(counter);
            }
            costEl.innerText = "₱" + current.toLocaleString();
        }, 20);
    }

    /* ======================
       COST ANALYSIS CHART
    ====================== */
    const ctx = document.getElementById('salesChart');

    if (ctx && window.Chart) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Parking', 'Toll', 'Maintenance'],
                datasets: [{
                    label: 'Expenses (₱)',
                    data: [
                        Number(ctx.dataset.parking),
                        Number(ctx.dataset.toll),
                        Number(ctx.dataset.maintenance)
                    ],
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
});

</script>
@endpush

@endsection