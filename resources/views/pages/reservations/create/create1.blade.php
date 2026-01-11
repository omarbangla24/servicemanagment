@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>Choose Staff</h1>
        <nav>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item">Reservations</li>
                <li class="breadcrumb-item"><a href="{{ route('indexReservation') }}">Choose Service</a></li>
                <li class="breadcrumb-item active">Choose Staff</li>
            </ol>
        </nav>
        <p class="text-muted small mb-0">Step 2 of 4 &mdash; Select a staff member for your service.</p>
    </div>

    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-xxl-12 col-md-12 mb-3">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Selected Service</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <img src="{{ asset('img/DataService/' . $services->photo) }}" alt="Service"
                                            class="rounded-circle" style="max-width: 70px; object-fit: cover;">
                                    </div>
                                    <div class="ps-3">
                                        <h6 class="small mb-1">{{ $services->name }}</h6>
                                        <span class="text-muted small">{{ $services->formatted_time ?? $services->formatted_waktu ?? '' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Selected Service Card -->

                    <div class="col-12">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title">Available Staff for {{ $date ?? ($tanggal ?? now()->toDateString()) }}</h5>

                                <div class="row g-3 align-items-stretch">
                                    @forelse ($staff as $staffMember)
                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="card h-100 border-0 shadow-sm">
                                                <div class="card-body d-flex flex-column">
                                                    <div class="d-flex mb-3 align-items-center">
                                                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center me-3">
                                                            <img src="{{ asset('img/DataStaff/' . $staffMember->photo) }}"
                                                                alt="Staff" class="rounded-circle"
                                                                style="width: 60px; height: 60px; object-fit: cover;">
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0">{{ $staffMember->name }}</h6>
                                                        </div>
                                                    </div>
                                                    <div class="mt-auto d-flex justify-content-end">
                                                        <form action="{{ route('store1Reservation') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="staff_id" value="{{ $staffMember->id }}">
                                                            <input type="hidden" name="service_id" value="{{ $services->id }}">
                                                            <button type="submit" class="btn btn-primary btn-sm">
                                                                Select &raquo;
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <div class="alert alert-warning mb-0">
                                                No staff are available for this date.
                                            </div>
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
