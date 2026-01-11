@extends('component.main')

@section('content')
    @if (auth()->user()->roles === 'admin')
        <div class="pagetitle">
            <h1>Dashboard</h1>
            <p class="text-secondary">Welcome <b>{{ $myData->name }}</b></p>
        </div>
        <section class="section dashboard">
            <div class="row">

                <!-- Left side columns -->
                <div class="col-lg-12">
                    <div class="row">

                        <!-- Sales Card -->
                        <div class="col-xxl-4 col-md-6">
                            <div class="card info-card sales-card">

                                <div class="card-body">
                                    <h5 class="card-title">Reservations <span>| Today</span></h5>

                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-cart"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ $countReservations }}</h6>
                                            <span class="text-muted small pt-2 ps-1">reservations today</span>
                                            <span class="text-muted small pt-1 ps-1 d-block">Total: {{ $totalReservations }} reservations</span>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div><!-- End Sales Card -->

                        <!-- Revenue Card -->
                        <div class="col-xxl-4 col-md-6">
                            <div class="card info-card revenue-card">

                                <div class="card-body">
                                    <h5 class="card-title">Revenue <span>| This Month</span></h5>

                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-coin"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ $systems->currency ?? 'Rp' }}{{ number_format($pendapatan, 0, ',', '.') }}</h6><span
                                                class="text-muted small pt-2 ps-1">{{ $systems->currency ?? 'IDR' }}</span>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div><!-- End Revenue Card -->

                        <!-- Customers Card -->
                        <div class="col-xxl-4 col-xl-12">

                            <div class="card info-card customers-card">

                                <div class="card-body">
                                    <h5 class="card-title">Registered Customers<span></h5>

                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-people"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ $countCustomer }}</h6><span
                                                class="text-muted small pt-2 ps-1">customers</span>

                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div><!-- End Customers Card -->

                    </div>
                </div><!-- End Left side columns -->

            </div>
        </section>
    @elseif (auth()->user()->roles === 'staff')
        <div class="pagetitle">
            <h1>Dashboard</h1>
            <p class="text-secondary">Welcome <b>{{ $myData->name }}</b></p>
        </div>
        <section class="section dashboard">
            <div class="row">

                <!-- Left side columns -->
                <div class="col-lg-12">
                    <div class="row">

                        <!-- Sales Card -->
                        <div class="col-xxl-4 col-md-6">
                            <div class="card info-card sales-card">

                                <div class="card-body">
                                    <h5 class="card-title">Reservations <span>| Today</span></h5>

                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-cart"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ $countReservations }}</h6> <span
                                                class="text-muted small pt-2 ps-1">reservations</span>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div><!-- End Sales Card -->

                    </div>
                </div><!-- End Left side columns -->

            </div>
        </section>
    @elseif (auth()->user()->roles === 'customer')
        <div class="pagetitle">
            <h1>Dashboard</h1>
            <p class="text-secondary">Welcome <b>{{ $myData->name }}</b></p>
        </div>
        <section class="section dashboard">
            <div class="row">

                <!-- Left side columns -->
                <div class="col-12">
                    <div class="row">

                        <!-- Revenue Card -->
                        <div class="col-4 col-6">
                            <div class="card info-card revenue-card">

                                <div class="card-body">
                                    <h5 class="card-title">Point</h5>

                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-coin"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ $myData->points }}</h6><span class="text-muted small pt-2 ps-1">points</span>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div><!-- End Revenue Card -->

                        <!-- Sales Card -->
                        <div class="col-4 col-6">
                            <div class="card info-card sales-card">

                                <div class="card-body">
                                    <h5 class="card-title">Reservations <span>| Upcoming</span></h5>

                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-cart"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ $countReservations }}</h6> <span class="text-muted small pt-2 ps-1">reservations</span>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div><!-- End Sales Card -->

                    </div>
                </div><!-- End Left side columns -->

            </div>
        </section>
    @endif
@endsection
