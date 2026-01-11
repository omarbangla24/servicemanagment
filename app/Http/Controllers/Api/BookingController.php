<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\ServiceOption;
use App\Models\Customer;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ReservationConfirmedNotification;
use App\Notifications\ReservationReminderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Get all services with their options (Step 1 & 2)
     */
    public function getServicesWithOptions()
    {
        $services = Service::with('options')->where('status', 'active')->get();

        $grouped = $services->groupBy('category')->map(function ($items, $category) {
            return [
                'category' => $category ?? 'Other',
                'services' => $items->map(function ($service) {
                    return [
                        'id' => $service->id,
                        'name' => $service->name,
                        'description' => $service->description,
                        'base_price' => $service->price,
                        'base_duration' => $service->duration,
                        'photo' => $service->photo,
                        'options' => $service->options->groupBy('option_name')->map(function ($opts, $name) {
                            return [
                                'name' => $name,
                                'values' => $opts->map(function ($opt) {
                                    return [
                                        'id' => $opt->id,
                                        'value' => $opt->option_value,
                                        'price_modifier' => $opt->price_modifier,
                                        'duration_modifier' => $opt->duration_modifier,
                                    ];
                                })->values()
                            ];
                        })->values()
                    ];
                })->values()
            ];
        })->values();

        return response()->json($grouped);
    }

    /**
     * Upload service photos (Step 2)
     */
    public function uploadServicePhotos(Request $request)
    {
        $request->validate([
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120', // 5MB max per image
        ]);

        $uploadedPaths = [];

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $filename = time() . '_' . Str::random(10) . '.' . $photo->getClientOriginalExtension();
                $photo->move(public_path('img/ServiceEstimates'), $filename);
                $uploadedPaths[] = 'img/ServiceEstimates/' . $filename;
            }
        }

        return response()->json([
            'success' => true,
            'photos' => $uploadedPaths
        ]);
    }

    /**
     * Calculate price estimate
     */
    public function calculateEstimate(Request $request)
    {
        $request->validate([
            'services' => 'required|array',
            'services.*.service_id' => 'required|exists:services,id',
            'services.*.options' => 'array',
        ]);

        $totalPrice = 0;
        $totalDuration = 0;
        $serviceDetails = [];

        foreach ($request->services as $serviceData) {
            $service = Service::find($serviceData['service_id']);
            $price = $service->price;
            $duration = Carbon::parse($service->duration)->hour * 60 + Carbon::parse($service->duration)->minute;

            // Add option modifiers
            if (isset($serviceData['options']) && is_array($serviceData['options'])) {
                foreach ($serviceData['options'] as $optionId) {
                    $option = ServiceOption::find($optionId);
                    if ($option) {
                        $price += $option->price_modifier;
                        $duration += $option->duration_modifier;
                    }
                }
            }

            $totalPrice += $price;
            $totalDuration += $duration;

            $serviceDetails[] = [
                'service_name' => $service->name,
                'price' => $price,
                'duration_minutes' => $duration,
            ];
        }

        // Calculate travel fee (example: based on distance or flat rate)
        $travelFee = $this->calculateTravelFee($request->input('address'));

        return response()->json([
            'services' => $serviceDetails,
            'subtotal' => $totalPrice,
            'travel_fee' => $travelFee,
            'total_amount' => $totalPrice + $travelFee,
            'estimated_duration_minutes' => $totalDuration,
            'estimated_duration_formatted' => $this->formatDuration($totalDuration),
        ]);
    }

    /**
     * Create booking (All-in-one submission)
     */
    public function createBooking(Request $request)
    {
        $request->validate([
            'services' => 'required|array|min:1',
            'services.*.service_id' => 'required|exists:services,id',
            'services.*.options' => 'array',
            'booking_date' => 'required|date',
            'preferred_time_slot' => 'required|in:Morning,Mid-day,Evening',
            'address' => 'required|string',
            'phone' => 'required|string',
            'name' => 'required|string',
            'payment_method' => 'required|in:Cash,Card,Online',
        ]);

        // Generate unique booking number
        $bookingNumber = 'BK-' . strtoupper(Str::random(8));

        // Calculate totals
        $estimate = $this->calculateEstimate($request);
        $estimateData = $estimate->getData();

        // Determine start time based on slot
        $startTime = $this->getStartTimeFromSlot($request->preferred_time_slot);

        // Create reservation
        $reservation = Reservation::create([
            'booking_number' => $bookingNumber,
            'name' => $request->name,
            'booking_date' => $request->booking_date,
            'start_time' => $startTime,
            'end_time' => Carbon::parse($startTime)->addMinutes($estimateData->estimated_duration_minutes)->format('H:i:s'),
            'user_id' => $request->user_id ?? null,
            'staff_id' => $request->staff_id ?? null,
            'cost' => $estimateData->subtotal,
            'travel_fee' => $estimateData->travel_fee,
            'total_amount' => $estimateData->total_amount,
            'status' => 'verification',
            'payment_status' => 'pending', // Default payment status
            'address' => $request->address,
            'floor_level' => $request->floor_level,
            'parking_available' => $request->parking_available ?? 'No',
            'preferred_time_slot' => $request->preferred_time_slot,
            'frequency' => $request->frequency ?? 'One-time',
            'phone' => $request->phone,
            'email' => $request->email,
            'payment_method' => $request->payment_method,
            'coupon_code' => $request->coupon_code,
            'emergency_level' => $request->emergency_level,
            'service_notes' => $request->service_notes,
            'service_photos' => $request->service_photos ?? [],
        ]);

        // Attach services with options before sending notifications
        foreach ($request->services as $serviceData) {
            $service = Service::find($serviceData['service_id']);
            $price = $service->price;
            $duration = Carbon::parse($service->duration)->hour * 60 + Carbon::parse($service->duration)->minute;

            $selectedOptions = [];
            if (isset($serviceData['options'])) {
                foreach ($serviceData['options'] as $optionId) {
                    $option = ServiceOption::find($optionId);
                    if ($option) {
                        $price += $option->price_modifier;
                        $duration += $option->duration_modifier;
                        $selectedOptions[] = [
                            'option_name' => $option->option_name,
                            'option_value' => $option->option_value,
                        ];
                    }
                }
            }

            $reservation->services()->attach($service->id, [
                'selected_options' => json_encode($selectedOptions),
                'service_price' => $price,
                'service_duration' => $duration,
            ]);
        }

        // Send confirmation email to customer if email is provided
        if ($reservation->email) {
            Notification::route('mail', $reservation->email)
                ->notify(new ReservationConfirmedNotification($reservation));

            // Schedule reminder email 24 hours before start time
            $startDateTime = Carbon::parse($reservation->booking_date . ' ' . $reservation->start_time);
            $reminderTime = $startDateTime->copy()->subDay();

            if ($reminderTime->isFuture()) {
                Notification::route('mail', $reservation->email)
                    ->notify((new ReservationReminderNotification($reservation))->delay($reminderTime));
            }
        }

        return response()->json([
            'success' => true,
            'booking_number' => $bookingNumber,
            'reservation_id' => $reservation->id,
            'total_amount' => $estimateData->total_amount,
            'message' => 'Booking created successfully',
        ], 201);
    }

    /**
     * Get booking details
     */
    public function getBooking($bookingNumber)
    {
        $reservation = Reservation::with(['services', 'staff', 'users'])
            ->where('booking_number', $bookingNumber)
            ->firstOrFail();

        return response()->json([
            'booking_number' => $reservation->booking_number,
            'status' => $reservation->status,
            'booking_date' => $reservation->booking_date,
            'time_slot' => $reservation->preferred_time_slot,
            'start_time' => $reservation->start_time,
            'end_time' => $reservation->end_time,
            'services' => $reservation->services->map(function ($service) {
                return [
                    'name' => $service->name,
                    'price' => $service->pivot->service_price,
                    'duration' => $service->pivot->service_duration,
                    'options' => json_decode($service->pivot->selected_options, true),
                ];
            }),
            'customer' => [
                'name' => $reservation->name,
                'phone' => $reservation->phone,
                'email' => $reservation->email,
            ],
            'location' => [
                'address' => $reservation->address,
                'floor_level' => $reservation->floor_level,
                'parking' => $reservation->parking_available,
            ],
            'payment' => [
                'method' => $reservation->payment_method,
                'subtotal' => $reservation->cost,
                'travel_fee' => $reservation->travel_fee,
                'total' => $reservation->total_amount,
            ],
            'can_cancel' => in_array($reservation->status, ['verification', 'upcoming']),
            'can_reschedule' => in_array($reservation->status, ['verification', 'upcoming']),
        ]);
    }

    /**
     * Cancel booking
     */
    public function cancelBooking($bookingNumber)
    {
        $reservation = Reservation::where('booking_number', $bookingNumber)->firstOrFail();

        if (!in_array($reservation->status, ['verification', 'upcoming'])) {
            return response()->json(['error' => 'Cannot cancel this booking'], 400);
        }

        $reservation->update([
            'status' => 'canceled',
            'cancelled_at' => now(),
        ]);

        return response()->json(['message' => 'Booking cancelled successfully']);
    }

    /**
     * Reschedule booking
     */
    public function rescheduleBooking(Request $request, $bookingNumber)
    {
        $request->validate([
            'new_date' => 'required|date|after:today',
            'new_time_slot' => 'required|in:Morning,Mid-day,Evening',
        ]);

        $reservation = Reservation::where('booking_number', $bookingNumber)->firstOrFail();

        if (!in_array($reservation->status, ['verification', 'upcoming'])) {
            return response()->json(['error' => 'Cannot reschedule this booking'], 400);
        }

        $newStartTime = $this->getStartTimeFromSlot($request->new_time_slot);

        $reservation->update([
            'booking_date' => $request->new_date,
            'preferred_time_slot' => $request->new_time_slot,
            'start_time' => $newStartTime,
            'rescheduled_at' => now(),
            'rescheduled_from' => $reservation->id,
        ]);

        return response()->json(['message' => 'Booking rescheduled successfully']);
    }

    // Helper methods
    private function calculateTravelFee($address)
    {
        // Implement your travel fee logic here
        // Could be based on distance, zone, or flat rate
        return 5.00; // Example flat rate in EUR
    }

    private function formatDuration($minutes)
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;

        if ($hours > 0 && $mins > 0) {
            return "{$hours} hours {$mins} minutes";
        } elseif ($hours > 0) {
            return "{$hours} hours";
        } else {
            return "{$mins} minutes";
        }
    }

    private function getStartTimeFromSlot($slot)
    {
        return match($slot) {
            'Morning' => '08:00:00',
            'Mid-day' => '12:00:00',
            'Evening' => '16:00:00',
            default => '09:00:00',
        };
    }
}
