@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>My Reservations</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Reservations</li>
                <li class="breadcrumb-item active">Today</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Reservation List</h5>
                    <form action="{{ route('indexReservationStaff') }}" method="GET" class="d-flex gap-2">
                        @csrf
                        <input type="date" class="form-control" name="tanggal"
                               value="{{ request('tanggal', $date) }}" style="width: 200px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 3%" class="text-center">#</th>
                                <th style="width: 20%">Customer</th>
                                <th style="width: 15%">Service</th>
                                <th style="width: 10%">Date</th>
                                <th style="width: 10%">Time</th>
                                <th style="width: 10%" class="text-center">Status</th>
                                <th style="width: 12%" class="text-center">Change Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservations as $reservation)
                                <tr>
                                    <td class="text-center align-middle">{{ $loop->iteration }}</td>
                                    <td class="align-middle">
                                        <strong>{{ $reservation->name }}</strong><br>
                                        <small class="text-muted">{{ $reservation->users->email ?? 'N/A' }}</small>
                                    </td>
                                    <td class="align-middle">
                                        {{ $reservation->service->name ?? 'N/A' }}
                                    </td>
                                    <td class="align-middle">
                                        {{ \Carbon\Carbon::parse($reservation->booking_date)->format('d M Y') }}
                                    </td>
                                    <td class="align-middle">
                                        {{ substr($reservation->start_time, 0, 5) }} - {{ substr($reservation->end_time, 0, 5) }}
                                    </td>
                                    <td class="text-center align-middle">
                                        @php
                                            $statusColors = [
                                                'verification' => 'warning',
                                                'upcoming' => 'info',
                                                'processing' => 'primary',
                                                'finished' => 'success',
                                                'completed' => 'success',
                                                'canceled' => 'danger',
                                            ];
                                            $color = $statusColors[$reservation->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $color }}">{{ ucfirst($reservation->status) }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <form method="POST" action="{{ route('reservation.updateStatus') }}" class="d-flex gap-1 justify-content-center">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $reservation->id }}">
                                            <select name="status" class="form-select form-select-sm" style="max-width: 130px;">
                                                <option value="verification" @selected($reservation->status === 'verification')>Verification</option>
                                                <option value="upcoming" @selected($reservation->status === 'upcoming')>Upcoming</option>
                                                <option value="processing" @selected($reservation->status === 'processing')>Processing</option>
                                                <option value="en_route" @selected($reservation->status === 'en_route')>En Route</option>
                                                <option value="finished" @selected($reservation->status === 'finished')>Finished</option>
                                                <option value="canceled" @selected($reservation->status === 'canceled')>Canceled</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No reservations found for this date.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
