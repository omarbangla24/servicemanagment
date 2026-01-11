@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>Choose Time Slot</h1>
        <nav>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item">Reservations</li>
                <li class="breadcrumb-item"><a href="{{ route('indexReservation') }}">Choose Service</a></li>
                <li class="breadcrumb-item active">Choose Time</li>
            </ol>
        </nav>
        <p class="text-muted small mb-0">Step 3 of 4 &mdash; Pick an available time slot for your reservation.</p>
    </div>

    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-xxl-12 col-md-12 mb-3">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Selected Service &amp; Staff</h5>
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-6 d-flex align-items-center">
                                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <img src="{{ asset('img/DataService/' . $services->photo) }}" alt="Service"
                                                class="rounded-circle" style="max-width: 60px; object-fit: cover;">
                                        </div>
                                        <div class="ps-3">
                                            <h6 class="small mb-1">{{ $services->name }}</h6>
                                            <span class="text-muted small">{{ $services->formatted_time ?? $services->formatted_waktu ?? '' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-center">
                                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <img src="{{ asset('img/DataStaff/' . $staffMember->photo) }}" alt="Staff"
                                                class="rounded-circle" style="max-width: 60px; object-fit: cover;">
                                        </div>
                                        <div class="ps-3">
                                            <h6 class="small mb-1">{{ $staffMember->name }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Selected Summary Card -->

                    <div class="col-12">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="card-title mb-0">Available Time Slots for {{ $date ?? now()->toDateString() }}</h5>
                                    <form method="GET" action="{{ route('create2Reservation') }}" class="d-flex align-items-center gap-2">
                                        <input type="date" name="tanggal" class="form-control form-control-sm"
                                            value="{{ $date ?? now()->toDateString() }}" min="{{ now()->toDateString() }}">
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Change Date</button>
                                    </form>
                                </div>

                                <div class="row g-3 align-items-stretch">
                                    @forelse ($availableSlots as $slot)
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="card h-100 border-0 shadow-sm">
                                                <div class="card-body d-flex flex-column justify-content-between">
                                                    <div class="mb-2">
                                                        <strong>{{ $slot['start_time'] }} - {{ $slot['end_time'] }}</strong>
                                                    </div>
                                                    <form action="{{ route('store2Reservation') }}" method="POST" class="mt-auto">
                                                        @csrf
                                                        <input type="hidden" name="staff_id" value="{{ $staffMember->id }}">
                                                        <input type="hidden" name="service_id" value="{{ $services->id }}">
                                                        <input type="hidden" name="date" value="{{ $date }}">
                                                        <input type="hidden" name="availableSlots" value="{{ json_encode($slot) }}">
                                                        <button type="submit" class="btn btn-primary btn-sm w-100">Select this time</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <div class="alert alert-warning mb-0">No available time slots for the selected date.</div>
                                        </div>
                                    @endforelse
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
