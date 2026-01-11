@extends('component.main')

@section('content')
    <div class="pagetitle">
        <h1>Developer Zone</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item active">Developer Zone</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">API Endpoints Status</h5>
                <p>List of all registered API routes and their current status.</p>

                <div class="table-responsive">
                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>URI</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($routes as $route)
                                <tr>
                                    <td>
                                        @foreach ($route['methods'] as $method)
                                            @if ($method !== 'HEAD')
                                                <span class="badge bg-{{ $method === 'GET' ? 'success' : ($method === 'POST' ? 'primary' : ($method === 'PUT' ? 'warning' : 'danger')) }}">
                                                    {{ $method }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        <code id="uri-{{ $loop->index }}">{{ $route['uri'] }}</code>
                                    </td>
                                    <td>{{ $route['name'] ?? 'N/A' }}</td>
                                    <td id="status-{{ $loop->index }}">
                                        <span class="badge bg-secondary">Unknown</span>
                                    </td>
                                    <td>
                                        @if (in_array('GET', $route['methods']) && !str_contains($route['uri'], '{'))
                                            <button class="btn btn-sm btn-outline-primary check-status-btn"
                                                data-index="{{ $loop->index }}"
                                                data-uri="{{ url($route['uri']) }}">
                                                Check Status
                                            </button>
                                        @else
                                            <span class="text-muted small">Params required / Non-GET</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <button id="check-all" class="btn btn-primary">Check All Available</button>
                    <div id="response-log" class="mt-3 p-3 bg-light border rounded" style="display:none; max-height: 300px; overflow-y: auto;">
                        <h6>Response Log:</h6>
                        <pre id="log-content" style="font-size: 0.8rem;"></pre>
                    </div>
                </div>
            </div>
        </div>
    </section>
        {{-- Booking API Documentation --}}
        <section class="section mt-4">
                <div class="card">
                        <div class="card-body">
                                <h5 class="card-title">All-in-One Booking API</h5>
                                <p>
                                        This section documents the new booking endpoints used by the mobile app and website.
                                        For full Markdown documentation, see the file
                                        <code>API_BOOKING_DOCUMENTATION.md</code> in the project root.
                                </p>

                                <h6>1. GET /api/booking/services</h6>
                                <ul>
                                        <li><strong>Auth:</strong> None</li>
                                        <li><strong>Description:</strong> Returns active services grouped by category with options.</li>
                                </ul>
                                <pre class="bg-light p-2"><code>{
    "category": "Auto Detailing",
    "services": [
        {
            "id": 1,
            "name": "Car Interior Cleaning",
            "base_price": 50.00,
            "base_duration": "01:00:00",
            "options": [
                {
                    "name": "Type",
                    "values": [
                        {"id": 1, "value": "Interior Only", "price_modifier": 0, "duration_modifier": 0}
                    ]
                }
            ]
        }
    ]
}</code></pre>

                                <h6 class="mt-3">2. POST /api/booking/calculate</h6>
                                <ul>
                                        <li><strong>Auth:</strong> None</li>
                                        <li><strong>Body:</strong> <code>services[]</code> (service_id, options[]), <code>address</code></li>
                                </ul>
                                <pre class="bg-light p-2"><code>{
    "services": [
        {"service_id": 1, "options": [1, 4]}
    ],
    "address": "Iserlohn-Hennen, Germany"
}</code></pre>

                                <h6 class="mt-3">3. POST /api/booking/create</h6>
                                <ul>
                                        <li><strong>Auth:</strong> Sanctum</li>
                                        <li><strong>Required fields:</strong> <code>services[]</code>, <code>booking_date</code>, <code>preferred_time_slot</code>, <code>address</code>, <code>name</code>, <code>phone</code>, <code>payment_method</code></li>
                                        <li><strong>Optional fields:</strong> <code>floor_level</code>, <code>parking_available</code>, <code>frequency</code>, <code>email</code>, <code>coupon_code</code>, <code>emergency_level</code>, <code>service_notes</code>, <code>service_photos[]</code>, <code>user_id</code>, <code>staff_id</code></li>
                                </ul>
                                <pre class="bg-light p-2"><code>{
    "services": [{"service_id": 1, "options": [1, 4]}],
    "booking_date": "2026-01-15",
    "preferred_time_slot": "Morning",
    "address": "Hauptstraße 123, 58640 Iserlohn",
    "name": "John Doe",
    "phone": "+49 123 456 7890",
    "payment_method": "Card"
}</code></pre>

                                <h6 class="mt-3">4. GET /api/booking/{bookingNumber}</h6>
                                <ul>
                                        <li><strong>Auth:</strong> Sanctum</li>
                                        <li><strong>Description:</strong> Returns booking with services, add-ons, location and payment summary.</li>
                                </ul>

                                <h6 class="mt-3">5. PUT /api/booking/{bookingNumber}/cancel</h6>
                                <ul>
                                        <li><strong>Auth:</strong> Sanctum</li>
                                        <li><strong>Description:</strong> Cancel booking when status is <code>verification</code> or <code>upcoming</code>.</li>
                                </ul>

                                <h6 class="mt-3">6. PUT /api/booking/{bookingNumber}/reschedule</h6>
                                <ul>
                                        <li><strong>Auth:</strong> Sanctum</li>
                                        <li><strong>Body:</strong> <code>new_date</code>, <code>new_time_slot</code> (Morning, Mid-day, Evening)</li>
                                </ul>
                        </div>
                </div>
        </section>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
        $(document).ready(function() {
            function checkEndpoint(index, uri) {
                const statusCell = $(`#status-${index}`);
                const logContent = $('#log-content');
                const responseLog = $('#response-log');

                statusCell.html('<div class="spinner-border spinner-border-sm text-primary" role="status"></div> Checking...');
                responseLog.show();

                $.ajax({
                    url: uri,
                    type: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    success: function(response, textStatus, xhr) {
                        statusCell.html(`<span class="badge bg-success">${xhr.status} OK</span>`);
                        let preview = JSON.stringify(response).substring(0, 100);
                        if(JSON.stringify(response).length > 100) preview += '...';
                        logContent.append(`[SUCCESS] ${uri}: ${xhr.status} OK\nResponse: ${preview}\n\n`);
                    },
                    error: function(xhr) {
                        let badgeClass = 'bg-danger';
                        if (xhr.status === 401) badgeClass = 'bg-warning text-dark'; // Unauthorized
                        statusCell.html(`<span class="badge ${badgeClass}">${xhr.status} ${xhr.statusText}</span>`);
                        logContent.append(`[ERROR] ${uri}: ${xhr.status} ${xhr.statusText}\n`);
                    }
                });
            }

            $('.check-status-btn').click(function() {
                const index = $(this).data('index');
                const uri = $(this).data('uri');
                checkEndpoint(index, uri);
            });

            $('#check-all').click(function() {
                $('.check-status-btn').each(function() {
                    $(this).click();
                });
            });
        });
    </script>
@endsection
