@extends('component.main')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
    <div class="pagetitle">
        <h1>Reservation Management</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Reservations</li>
                <li class="breadcrumb-item active">All Reservations</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="card-title mb-0">Reservation List</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('indexReservation') }}" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> New Booking
                        </a>
                        <form action="{{ route('indexReservationAdmin') }}" method="GET" class="d-flex gap-2">
                            @csrf
                            <input type="date" class="form-control" name="tanggal"
                                   value="{{ request('tanggal') }}" style="width: 180px;" placeholder="Date">
                            <select name="staff_id" class="form-select" style="width: 180px;">
                                <option value="">All Staff</option>
                                @foreach($staffList as $staff)
                                    <option value="{{ $staff->id }}" {{ (string)request('staff_id') === (string)$staff->id ? 'selected' : '' }}>
                                        {{ $staff->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Filter
                            </button>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 3%">#</th>
                                <th style="width: 10%">Booking #</th>
                                <th style="width: 12%">Customer</th>
                                <th style="width: 10%">Service</th>
                                <th style="width: 8%">Staff</th>
                                <th style="width: 8%">Date</th>
                                <th style="width: 8%">Time</th>
                                <th style="width: 10%">Location</th>
                                <th style="width: 8%">Payment</th>
                                <th class="text-center" style="width: 8%">Amount</th>
                                <th class="text-center" style="width: 8%">Status</th>
                                <th class="text-center" style="width: 7%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reservations as $reservation)
                                <tr>
                                    <td class="text-center align-middle">{{ $loop->iteration }}</td>
                                    <td class="align-middle">
                                        <strong class="text-primary">{{ $reservation->booking_number ?? '#' . $reservation->id }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar-event"></i>
                                            {{ \Carbon\Carbon::parse($reservation->created_at)->format('d M Y') }}
                                        </small>
                                    </td>
                                    <td class="align-middle">
                                        <strong>{{ $reservation->name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-envelope"></i> {{ $reservation->email ?? $reservation->users->email ?? 'N/A' }}
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-phone"></i> {{ $reservation->phone ?? $reservation->users->customers->phone ?? 'N/A' }}
                                        </small>
                                    </td>
                                    <td class="align-middle">
                                        @if ($reservation->service)
                                            <span class="badge bg-info">{{ $reservation->service->name }}</span>
                                            @if ($reservation->service->category)
                                                <br><small class="text-muted">{{ $reservation->service->category }}</small>
                                            @endif
                                        @elseif ($reservation->services && $reservation->services->count())
                                            @foreach ($reservation->services as $multiService)
                                                <span class="badge bg-info mb-1">{{ $multiService->name }}</span><br>
                                            @endforeach
                                        @else
                                            <small class="text-muted">N/A</small>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        {{ $reservation->staff->name ?? 'N/A' }}
                                    </td>
                                    <td class="align-middle">
                                        <i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($reservation->booking_date)->format('d M Y') }}
                                        @if($reservation->preferred_time_slot)
                                            <br><small class="badge bg-secondary">{{ $reservation->preferred_time_slot }}</small>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <i class="bi bi-clock"></i> {{ substr($reservation->start_time, 0, 5) }}
                                        <br>
                                        <i class="bi bi-clock-fill"></i> {{ substr($reservation->end_time, 0, 5) }}
                                    </td>
                                    <td class="align-middle">
                                        @if($reservation->address)
                                            <small title="{{ $reservation->address }}">
                                                <i class="bi bi-geo-alt"></i> {{ Str::limit($reservation->address, 20) }}
                                            </small>
                                            @if($reservation->floor_level)
                                                <br><small class="text-muted">Floor: {{ $reservation->floor_level }}</small>
                                            @endif
                                            @if($reservation->parking_available)
                                                <br><small class="text-muted">
                                                    <i class="bi bi-{{ $reservation->parking_available === 'Yes' ? 'check-circle text-success' : 'x-circle text-danger' }}"></i>
                                                    Parking
                                                </small>
                                            @endif
                                        @else
                                            <small class="text-muted">N/A</small>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex flex-column gap-1">
                                            <span class="badge bg-{{ $reservation->payment_method === 'Cash' ? 'success' : 'primary' }}">
                                                {{ $reservation->payment_method ?? 'Cash' }}
                                            </span>
                                            @php
                                                $paymentStatusColors = [
                                                    'paid' => 'success',
                                                    'pending' => 'warning',
                                                    'failed' => 'danger',
                                                    'refunded' => 'secondary'
                                                ];
                                                $paymentColor = $paymentStatusColors[$reservation->payment_status ?? 'pending'] ?? 'warning';
                                            @endphp
                                            <span class="badge bg-{{ $paymentColor }}">
                                                <i class="bi bi-{{ $reservation->payment_status === 'paid' ? 'check-circle' : 'clock' }}"></i>
                                                {{ ucfirst($reservation->payment_status ?? 'pending') }}
                                            </span>
                                            @if($reservation->frequency && $reservation->frequency !== 'One-time')
                                                <small class="badge bg-warning text-dark">{{ $reservation->frequency }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        <strong class="text-success">€{{ number_format($reservation->total_amount ?? $reservation->cost, 2) }}</strong>
                                        @if($reservation->travel_fee > 0)
                                            <br><small class="text-muted">+€{{ number_format($reservation->travel_fee, 2) }} travel</small>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @php
                                            $statusColors = [
                                                'verification' => 'warning',
                                                'upcoming' => 'info',
                                                'processing' => 'primary',
                                                'completed' => 'success',
                                                'canceled' => 'danger',
                                                'finished' => 'success',
                                                'en_route' => 'primary',
                                            ];
                                            $color = $statusColors[$reservation->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $color }} mb-1 d-block">
                                            {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                        </span>
                                        @if($reservation->emergency_level && $reservation->emergency_level !== 'Normal')
                                            <br><span class="badge bg-danger mt-1">{{ $reservation->emergency_level }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="d-flex flex-column align-items-stretch gap-1">
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-info"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#detailModal{{ $reservation->id }}"
                                                        title="View Details">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                @if($reservation->payment_status !== 'paid')
                                                    <button type="button" class="btn btn-sm btn-success"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#paymentModal{{ $reservation->id }}"
                                                            title="Mark as Paid">
                                                        <i class="bi bi-cash-coin"></i>
                                                    </button>
                                                @endif
                                                @if(!in_array($reservation->status, ['finished', 'canceled', 'completed']))
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#cancelModal{{ $reservation->id }}"
                                                            title="Cancel">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>
                                                @endif
                                            </div>
                                            <form method="POST" action="{{ route('reservation.updateStatus') }}" class="d-flex gap-1 justify-content-center mt-1">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $reservation->id }}">
                                                <select name="status" class="form-select form-select-sm" style="max-width: 140px;">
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
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div class="text-muted small">
                            Showing {{ $reservations->firstItem() }}–{{ $reservations->lastItem() }} of {{ $reservations->total() }} reservations
                        </div>
                        <div>
                            {{ $reservations->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Render modals outside the table to avoid layout issues with DataTables --}}
        @foreach ($reservations as $reservation)
            <!-- Detail Modal -->
            <div class="modal fade" id="detailModal{{ $reservation->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="bi bi-receipt"></i> Booking Details - {{ $reservation->booking_number ?? '#' . $reservation->id }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary"><i class="bi bi-person"></i> Customer Information</h6>
                                    <table class="table table-sm">
                                        <tr><td><strong>Name:</strong></td><td>{{ $reservation->name }}</td></tr>
                                        <tr><td><strong>Email:</strong></td><td>{{ $reservation->email ?? $reservation->users->email ?? 'N/A' }}</td></tr>
                                        <tr><td><strong>Phone:</strong></td><td>{{ $reservation->phone ?? $reservation->users->customers->phone ?? 'N/A' }}</td></tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary"><i class="bi bi-calendar-check"></i> Booking Information</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>Service:</strong></td>
                                            <td>
                                                @if ($reservation->service)
                                                    {{ $reservation->service->name }}
                                                @elseif ($reservation->services && $reservation->services->count())
                                                    @foreach ($reservation->services as $multiService)
                                                        <span class="badge bg-info mb-1">{{ $multiService->name }}</span>
                                                    @endforeach
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                        @php
                                            $addOnLines = [];
                                            if ($reservation->services && $reservation->services->count()) {
                                                foreach ($reservation->services as $srv) {
                                                    if (! empty($srv->pivot->selected_options)) {
                                                        $decoded = json_decode($srv->pivot->selected_options, true) ?: [];
                                                        foreach ($decoded as $opt) {
                                                            if (! empty($opt['option_name']) && ! empty($opt['option_value'])) {
                                                                $addOnLines[] = $opt['option_name'] . ': ' . $opt['option_value'];
                                                            }
                                                        }
                                                    }
                                                }
                                                $addOnLines = array_values(array_unique($addOnLines));
                                            }
                                        @endphp
                                        @if (!empty($addOnLines))
                                            <tr>
                                                <td><strong>Add-ons:</strong></td>
                                                <td>{{ implode(', ', $addOnLines) }}</td>
                                            </tr>
                                        @endif
                                        <tr><td><strong>Staff:</strong></td><td>{{ $reservation->staff->name ?? 'N/A' }}</td></tr>
                                        <tr><td><strong>Date:</strong></td><td>{{ $reservation->booking_date }}</td></tr>
                                        <tr><td><strong>Time:</strong></td><td>{{ $reservation->start_time }} - {{ $reservation->end_time }}</td></tr>
                                        <tr><td><strong>Time Slot:</strong></td><td>{{ $reservation->preferred_time_slot ?? 'N/A' }}</td></tr>
                                    </table>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary"><i class="bi bi-geo-alt"></i> Location Details</h6>
                                    <table class="table table-sm">
                                        <tr><td><strong>Address:</strong></td><td>{{ $reservation->address ?? 'N/A' }}</td></tr>
                                        <tr><td><strong>Floor:</strong></td><td>{{ $reservation->floor_level ?? 'N/A' }}</td></tr>
                                        <tr><td><strong>Parking:</strong></td><td>{{ $reservation->parking_available ?? 'N/A' }}</td></tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary"><i class="bi bi-cash-coin"></i> Payment Details</h6>
                                    <table class="table table-sm">
                                        <tr><td><strong>Method:</strong></td><td>{{ $reservation->payment_method ?? 'Cash' }}</td></tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                @php
                                                    $paymentStatusColors = [
                                                        'paid' => 'success',
                                                        'pending' => 'warning',
                                                        'failed' => 'danger',
                                                        'refunded' => 'secondary'
                                                    ];
                                                    $paymentColor = $paymentStatusColors[$reservation->payment_status ?? 'pending'] ?? 'warning';
                                                @endphp
                                                <span class="badge bg-{{ $paymentColor }}">
                                                    {{ ucfirst($reservation->payment_status ?? 'pending') }}
                                                </span>
                                            </td>
                                        </tr>
                                        @if($reservation->payment_transaction_id)
                                            <tr><td><strong>Transaction ID:</strong></td><td><code>{{ $reservation->payment_transaction_id }}</code></td></tr>
                                        @endif
                                        @if($reservation->payment_completed_at)
                                            <tr><td><strong>Paid At:</strong></td><td>{{ \Carbon\Carbon::parse($reservation->payment_completed_at)->format('d M Y, h:i A') }}</td></tr>
                                        @endif
                                        <tr><td><strong>Service Cost:</strong></td><td>€{{ number_format($reservation->cost, 2) }}</td></tr>
                                        <tr><td><strong>Travel Fee:</strong></td><td>€{{ number_format($reservation->travel_fee ?? 0, 2) }}</td></tr>
                                        <tr><td><strong>Total:</strong></td><td><strong class="text-success">€{{ number_format($reservation->total_amount ?? $reservation->cost, 2) }}</strong></td></tr>
                                        @if($reservation->coupon_code)
                                            <tr><td><strong>Coupon:</strong></td><td><span class="badge bg-warning">{{ $reservation->coupon_code }}</span></td></tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                            @if($reservation->service_notes)
                                <hr>
                                <h6 class="text-primary"><i class="bi bi-sticky"></i> Service Notes</h6>
                                <p class="text-muted">{{ $reservation->service_notes }}</p>
                            @endif
                            @if($reservation->service_photos && count($reservation->service_photos) > 0)
                                <hr>
                                <h6 class="text-primary"><i class="bi bi-images"></i> Service Photos</h6>
                                <div class="row">
                                    @foreach($reservation->service_photos as $photo)
                                        <div class="col-md-3 mb-2">
                                            <img src="{{ asset($photo) }}" class="img-fluid rounded" alt="Service Photo">
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cancel Modal -->
            <div class="modal fade" id="cancelModal{{ $reservation->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Cancel Reservation</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to cancel this reservation?</p>
                            <p><strong>Booking:</strong> {{ $reservation->booking_number ?? '#' . $reservation->id }}</p>
                            <p><strong>Customer:</strong> {{ $reservation->name }}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                            <form method="POST" action="{{ route('reservation.updateStatus') }}" style="display: inline;">
                                @csrf
                                <input type="hidden" name="id" value="{{ $reservation->id }}">
                                <input type="hidden" name="status" value="canceled">
                                <button type="submit" class="btn btn-danger">Yes, Cancel</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Modal -->
            <div class="modal fade" id="paymentModal{{ $reservation->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title">
                                <i class="bi bi-cash-coin"></i> Mark as Paid
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="{{ route('reservation.updateStatus') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{ $reservation->id }}">
                            <input type="hidden" name="action" value="mark_paid">
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i>
                                    This will manually mark the payment as received.
                                </div>
                                <p><strong>Booking:</strong> {{ $reservation->booking_number ?? '#' . $reservation->id }}</p>
                                <p><strong>Customer:</strong> {{ $reservation->name }}</p>
                                <p><strong>Amount:</strong> <span class="text-success fw-bold">€{{ number_format($reservation->total_amount ?? $reservation->cost, 2) }}</span></p>

                                <div class="mb-3">
                                    <label for="payment_method{{ $reservation->id }}" class="form-label">Payment Method</label>
                                    <select class="form-select" name="payment_method" id="payment_method{{ $reservation->id }}">
                                        <option value="Cash" {{ $reservation->payment_method === 'Cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="Card" {{ $reservation->payment_method === 'Card' ? 'selected' : '' }}>Card</option>
                                        <option value="Online" {{ $reservation->payment_method === 'Online' ? 'selected' : '' }}>Online Transfer</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="transaction_id{{ $reservation->id }}" class="form-label">Transaction ID (Optional)</label>
                                    <input type="text" class="form-control" name="transaction_id"
                                           id="transaction_id{{ $reservation->id }}"
                                           placeholder="Enter transaction reference">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Confirm Payment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </section>
@endsection
