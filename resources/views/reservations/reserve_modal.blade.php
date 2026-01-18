<div class="modal fade" id="reserveModal{{ $vehicle->id }}" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <form method="POST" action="{{ route('reservations.store') }}">
                @csrf
                <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                <div class="modal-header">
                    <h5 class="modal-title">Reserve Vehicle: {{ $vehicle->plate_no }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="alert{{ $vehicle->id }}" class="alert alert-danger d-none small p-2" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> 
                       Warning: Someone already has a reservation for this date. The reservation will not be pushed.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Reserved By</label>
                        <input type="text" name="reserved_by" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Start Date & Time</label>
                        <input type="datetime-local" 
                               name="start_time" 
                               class="form-control date-checker" 
                               data-vehicle-id="{{ $vehicle->id }}"
                               data-reserved='@json($reservedDates[$vehicle->id] ?? [])' 
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">End Date & Time</label>
                        <input type="datetime-local" 
                               name="end_time" 
                               class="form-control date-checker" 
                               data-vehicle-id="{{ $vehicle->id }}"
                               data-reserved='@json($reservedDates[$vehicle->id] ?? [])' 
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Purpose</label>
                        <textarea name="purpose" class="form-control" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="submitBtn{{ $vehicle->id }}" class="btn btn-primary">Confirm Reservation</button>
                </div>
            </form>
        </div>
    </div>
</div>