@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>Reservations</h1>
        <nav>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item">Reservations</li>
                <li class="breadcrumb-item active">Choose Service</li>
            </ol>
        </nav>
        <p class="text-muted small mb-0">Step 1 of 4 &mdash; Select the service you want to book.</p>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row g-3 align-items-stretch">
            @forelse ($services as $service)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0 me-3 d-flex align-items-center">
                                    <img src="{{ asset('img/DataService/' . $service->photo) }}" alt="Service Photo"
                                        class="rounded" style="width: 90px; height: 90px; object-fit: cover;">
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-1">{{ $service->name }}</h5>
                                    <div class="mb-1">
                                        <span class="badge bg-light text-dark me-1">
                                            {{ $service->formatted_time ?? $service->formatted_waktu ?? '' }}
                                        </span>
                                        <span class="badge bg-primary">
                                            {{ $systems->currency ?? 'Rp' }}{{ number_format($service->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <p class="small text-muted flex-grow-1">
                                {{ $service->description }}
                            </p>

                            <div class="d-flex justify-content-end mt-2">
                                <a href="{{ route('create1Reservation', $service->id) }}" class="btn btn-primary">
                                    Continue &raquo;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">No services are available at the moment.</div>
                </div>
            @endforelse
        </div>
    </section>
@endsection
