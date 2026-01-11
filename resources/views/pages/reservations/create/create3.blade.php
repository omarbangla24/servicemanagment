@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>Confirm Reservation</h1>
        <nav>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item">Reservations</li>
                <li class="breadcrumb-item"><a href="{{ route('indexReservation') }}">Choose Service</a></li>
                <li class="breadcrumb-item active">Confirm Details</li>
            </ol>
        </nav>
        <p class="text-muted small mb-0">Step 4 of 4 &mdash; Review your selection and confirm your booking.</p>
    </div>

    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-xxl-12 col-md-12 position-relative">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Reservation Summary</h5>

                                <form action="{{ route('store3Reservation') }}" method="POST" enctype="multipart/form-data"
                                    class="row g-3">
                                    @csrf
                                    <input type="hidden" name="staff_id" value="{{ $staff->id }}">
                                    <input type="hidden" name="service_id" value="{{ $service->id }}">
                                    <input type="hidden" name="start_time" value="{{ $slot['start_time'] }}">
                                    <input type="hidden" name="booking_date" value="{{ $date }}">

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6 d-flex align-items-center">
                                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <img src="{{ asset('img/DataService/' . $service->photo) }}" alt="Service"
                                                class="rounded-circle" style="max-width: 60px; object-fit: cover;">
                                        </div>
                                        <div class="ps-3">
                                            <div class="fw-semibold small">Service</div>
                                            <h6 class="small mb-1">{{ $service->name }}</h6>
                                            <span class="text-muted small">{{ $service->formatted_time ?? $service->formatted_waktu ?? '' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-center">
                                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <img src="{{ asset('img/DataStaff/' . $staff->photo) }}" alt="Staff"
                                                class="rounded-circle" style="max-width: 60px; object-fit: cover;">
                                        </div>
                                        <div class="ps-3">
                                            <div class="fw-semibold small">Staff</div>
                                            <h6 class="small mb-1">{{ $staff->name }}</h6>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="fw-semibold small mb-1">Time</div>
                                    <h6 class="card-subtitle mb-2 text-muted">{{ $slot['start_time'] }} - {{ $slot['end_time'] }}</h6>
                                </div>

                                @php
                                    $baseDurationMinutes = (int) \Carbon\Carbon::parse($service->duration)->format('H') * 60 + (int) \Carbon\Carbon::parse($service->duration)->format('i');
                                @endphp

                                <div class="mb-3">
                                    <div class="fw-semibold small mb-1">Add-on Services</div>
                                    @if ($service->options && $service->options->count())
                                        @foreach ($service->options->groupBy('option_name') as $groupName => $options)
                                            <div class="mb-2">
                                                <div class="small fw-semibold mb-1">{{ $groupName }}</div>
                                                @foreach ($options as $option)
                                                    <div class="form-check">
                                                        <input class="form-check-input service-option" type="checkbox"
                                                            id="option_{{ $option->id }}" name="option_ids[]"
                                                            value="{{ $option->id }}"
                                                            data-price-modifier="{{ $option->price_modifier }}"
                                                            data-duration-modifier="{{ $option->duration_modifier }}">
                                                        <label class="form-check-label" for="option_{{ $option->id }}">
                                                            {{ $option->option_value }}
                                                            @if ($option->price_modifier != 0)
                                                                <span class="text-muted small">
                                                                    ({{ $option->price_modifier > 0 ? '+' : '' }}{{ $systems->currency ?? 'Rp' }}{{ number_format($option->price_modifier, 0, ',', '.') }})
                                                                </span>
                                                            @endif
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    @else
                                        <p class="text-muted small mb-0">No add-on services available for this service.</p>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <div class="fw-semibold small mb-1">Total Price</div>
                                    <h6 class="mb-0" id="total_price_text">
                                        {{ $systems->currency ?? 'Rp' }}{{ number_format($service->price, 0, ',', '.') }}
                                    </h6>
                                    <input type="hidden" id="base_price" value="{{ $service->price }}">
                                    <input type="hidden" id="base_duration" value="{{ $baseDurationMinutes }}">
                                    <input type="hidden" id="total_price" name="total_price" value="{{ $service->price }}">
                                    <input type="hidden" id="total_duration" name="total_duration" value="{{ $baseDurationMinutes }}">
                                </div>

                                <div class="mb-3">
                                    <div class="fw-semibold small mb-1">Estimated Duration</div>
                                    <h6 class="mb-0" id="total_duration_text">{{ $service->formatted_time ?? $service->formatted_waktu ?? '' }}</h6>
                                </div>

                                <hr>

                                <h5 class="card-title mb-3">Your Details</h5>

                                    <div class="col-md-4">
                                        <label for="name" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ old('name', auth()->user()->name ?? '') }}" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label for="phone" class="form-label">Phone / WhatsApp</label>
                                        <input type="text" class="form-control" id="phone" name="phone"
                                            value="{{ old('phone') }}" placeholder="e.g. +49 171 2345678">
                                    </div>

                                    <div class="col-md-4">
                                        <label for="email" class="form-label">Email (optional)</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="you@example.com">
                                    </div>

                                    <div class="col-12 mt-3">
                                        <h5 class="card-title mb-2">Location</h5>
                                    </div>
                                    <div class="col-md-8">
                                        <label for="address" class="form-label">Service Address</label>
                                        <textarea class="form-control" id="address" name="address" rows="2" placeholder="Street, house number, postcode, city">{{ old('address') }}</textarea>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="floor_level" class="form-label">Floor level / Access instructions</label>
                                        <input type="text" class="form-control" id="floor_level" name="floor_level"
                                            value="{{ old('floor_level') }}" placeholder="e.g. 3rd floor, code 1234">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Parking available?</label>
                                        <select name="parking_available" id="parking_available" class="form-select">
                                            <option value="Yes" {{ old('parking_available') === 'Yes' ? 'selected' : '' }}>Yes</option>
                                            <option value="No" {{ old('parking_available', 'No') === 'No' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>

                                    <div class="col-12 mt-3">
                                        <h5 class="card-title mb-2">Appointment</h5>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="frequency" class="form-label">Frequency</label>
                                        <select name="frequency" id="frequency" class="form-select">
                                            <option value="One-time" {{ old('frequency', 'One-time') === 'One-time' ? 'selected' : '' }}>One-time</option>
                                            <option value="Weekly" {{ old('frequency') === 'Weekly' ? 'selected' : '' }}>Weekly</option>
                                            <option value="Monthly" {{ old('frequency') === 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                        </select>
                                    </div>

                                    <div class="col-12 d-flex justify-content-between mt-2">
                                        <a href="{{ route('indexReservation') }}" class="btn btn-outline-secondary">Back</a>
                                        <button type="submit" class="btn btn-primary">Confirm Reservation</button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div><!-- End Summary Card -->
                </div>
            </div>

        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function formatDuration(minutes) {
            var hours = Math.floor(minutes / 60);
            var mins = minutes % 60;
            if (hours > 0 && mins > 0) {
                return hours + ' hours ' + mins + ' minutes';
            } else if (hours > 0) {
                return hours + ' hours';
            } else {
                return mins + ' minutes';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            var basePrice = parseFloat(document.getElementById('base_price').value || '0');
            var baseDuration = parseInt(document.getElementById('base_duration').value || '0', 10);
            var totalPriceInput = document.getElementById('total_price');
            var totalDurationInput = document.getElementById('total_duration');

            function recalcTotal() {
                var extraPrice = 0;
                var extraDuration = 0;

                document.querySelectorAll('.service-option:checked').forEach(function(cb) {
                    extraPrice += parseFloat(cb.getAttribute('data-price-modifier') || '0');
                    extraDuration += parseInt(cb.getAttribute('data-duration-modifier') || '0', 10);
                });

                var totalPrice = basePrice + extraPrice;
                var totalDuration = baseDuration + extraDuration;

                var priceText = '{{ $systems->currency ?? 'Rp' }}' + totalPrice.toLocaleString('de-DE', {
                    minimumFractionDigits: 0
                });

                document.getElementById('total_price_text').textContent = priceText;
                document.getElementById('total_duration_text').textContent = formatDuration(totalDuration);

                if (totalPriceInput) {
                    totalPriceInput.value = totalPrice;
                }
                if (totalDurationInput) {
                    totalDurationInput.value = totalDuration;
                }
            }

            document.querySelectorAll('.service-option').forEach(function(cb) {
                cb.addEventListener('change', recalcTotal);
            });

            recalcTotal();
        });
    </script>
@endpush
