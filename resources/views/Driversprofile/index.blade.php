@extends('layouts.log2home')

@section('content')
<style>
    /* Custom styling para sa stand-alone boxes */
    .driver-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: all 0.3s ease;
        background-color: #fff;
        border-left: 5px solid transparent; /* Placeholder para sa accent color */
    }

    .driver-card:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }

    /* Accent Colors para sa kaliwang border */
    .accent-blue { border-left-color: #0d6efd; }
    .accent-green { border-left-color: #198754; }
    .accent-yellow { border-left-color: #ffc107; }
    .accent-red { border-left-color: #dc3545; }

    /* Profile Box sa kanang bahagi */
    .profile-img-box {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        object-fit: cover;
    }
    
    .profile-placeholder {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        opacity: 0.3;
    }
</style>
<div class="container-fluid py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Driver Management</h2>
            <p class="text-muted small">Manage and optimize your active driver fleet</p>
        </div>
        <div class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 border border-primary border-opacity-25 uppercase">
            ACTIVE: {{ count($drivers) }}
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="row g-3">
                @forelse($drivers as $index => $driver)
                    @php
                        // Pag-ikot sa mga kulay para magmukhang dynamic
                        $accents = ['accent-blue', 'accent-green', 'accent-yellow', 'accent-red'];
                        $bgColors = ['bg-primary', 'bg-success', 'bg-warning', 'bg-danger'];
                        $currentAccent = $accents[$index % count($accents)];
                        $currentBg = $bgColors[$index % count($bgColors)];
                    @endphp

                    <div class="col-md-6">
                        <div class="card driver-card h-100 p-3 {{ $currentAccent }}">
                            <div class="d-flex justify-content-between">
                                <div class="driver-info">
                                    <h6 class="text-muted fw-bold mb-1" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                        DRIVER NAME
                                    </h6>
                                    <h4 class="fw-bold mb-0">{{ $driver->name }}</h4>
                                    <p class="text-muted small mb-3">@ {{ $driver->username }}</p>
                                    
                                    <div class="mt-2">
                                        <p class="mb-0 text-secondary small fw-medium">Contact: {{ $driver->phone ?? 'N/A' }}</p>
                                        <a href="{{ route('Driversprofile.edit', $driver->id) }}" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold mt-2" style="font-size: 0.7rem;">
                                            EDIT DETAILS →
                                        </a>
                                    </div>
                                </div>

                                <div class="ms-3">
                                    @if($driver->profile_picture)
                                        <img src="{{ asset('storage/' . $driver->profile_picture) }}" class="profile-img-box shadow-sm">
                                    @else
                                        <div class="profile-placeholder {{ $currentBg }} text-white">
                                            {{ substr($driver->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 border rounded-3 bg-light border-dashed">
                        <p class="text-muted mb-0">No driver profiles found.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px; border-radius: 12px;">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0">
                        {{ isset($driverToEdit) ? 'Update Driver Profile' : 'Selection Panel' }}
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if(isset($driverToEdit))
                        <form action="{{ route('Driversprofile.update', $driverToEdit->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small uppercase">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', $driverToEdit->name) }}" class="form-control bg-light border-0 py-2">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small uppercase">Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone', $driverToEdit->phone) }}" class="form-control bg-light border-0 py-2">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm uppercase" style="letter-spacing: 1px;">
                                Apply Changes
                            </button>
                        </form>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-cursor-fill display-4 d-block mb-3 opacity-25"></i>
                            <p class="small">Pumili ng isang driver card sa kaliwa para simulan ang pag-edit.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection