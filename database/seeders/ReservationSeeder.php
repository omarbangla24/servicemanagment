<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $services = Service::all();
        $staffMembers = Staff::all();
        $customers = User::where('roles', 'customer')->get();

        if ($services->isEmpty() || $staffMembers->isEmpty() || $customers->isEmpty()) {
            // Cannot seed if dependencies are missing
            return;
        }

        $statuses = ['verification', 'upcoming', 'processing', 'completed', 'canceled'];
        $paymentMethods = ['Cash', 'Card', 'Online'];
        $paymentStatuses = ['pending', 'paid'];
        $timeSlots = ['Morning', 'Mid-day', 'Evening'];
        $frequencies = ['One-time', 'Weekly', 'Monthly'];
        $emergencyLevels = ['Normal', 'Urgent', 'Emergency'];
        
        $addresses = [
            'Hauptstraße 123, 58640 Iserlohn',
            'Bahnhofstraße 45, 58640 Iserlohn',
            'Wermingser Str. 12, 58640 Iserlohn-Hennen',
            'Mendener Str. 89, 58636 Iserlohn',
            'Poth 56, 58640 Iserlohn',
        ];

        // Create sample reservations with all new fields
        foreach (range(1, 15) as $index) {
            $customer = $customers->random();
            $service = $services->random();
            $staff = $staffMembers->random();
            $status = $faker->randomElement($statuses);
            $paymentStatus = $status === 'completed' ? 'paid' : $faker->randomElement($paymentStatuses);

            // Random Start Time between 08:00 and 17:00
            $startHour = rand(8, 17);
            $startMinute = $faker->randomElement([0, 15, 30, 45]);
            $startTime = Carbon::createFromTime($startHour, $startMinute, 0);

            // Parse Duration
            $durationParts = explode(':', $service->duration);
            $hours = (int) ($durationParts[0] ?? 0);
            $minutes = (int) ($durationParts[1] ?? 0);
            $endTime = (clone $startTime)->addHours($hours)->addMinutes($minutes);

            // Calculate costs
            $serviceCost = $service->price;
            $travelFee = $faker->randomFloat(2, 0, 15); // 0-15 EUR
            $totalAmount = $serviceCost + $travelFee;

            $bookingDate = now()->addDays(rand(-5, 10))->toDateString();

            $reservation = Reservation::create([
                'booking_number' => 'BK-' . strtoupper(Str::random(8)),
                'name' => substr($faker->name, 0, 20),
                'booking_date' => $bookingDate,
                'start_time' => $startTime->format('H:i:s'),
                'end_time' => $endTime->format('H:i:s'),
                'points_earned' => 0,
                'points_used' => 0,
                'cost' => $serviceCost,
                'travel_fee' => $travelFee,
                'total_amount' => $totalAmount,
                'service_id' => $service->id,
                'user_id' => $customer->id,
                'staff_id' => $staff->id,
                'status' => $status,
                
                // Location Details
                'address' => $faker->randomElement($addresses),
                'floor_level' => $faker->randomElement(['Ground Floor', '1st Floor', '2nd Floor', '3rd Floor', null]),
                'parking_available' => $faker->randomElement(['Yes', 'No']),
                
                // Appointment Details
                'preferred_time_slot' => $faker->randomElement($timeSlots),
                'frequency' => $faker->randomElement($frequencies),
                
                // Customer Information
                'phone' => $faker->phoneNumber,
                'email' => $faker->optional(0.7)->email, // 70% have email
                
                // Payment Details
                'payment_method' => $faker->randomElement($paymentMethods),
                'payment_status' => $paymentStatus,
                'payment_transaction_id' => $paymentStatus === 'paid' ? 'TXN-' . strtoupper(Str::random(12)) : null,
                'payment_completed_at' => $paymentStatus === 'paid' ? now()->subDays(rand(0, 5)) : null,
                'coupon_code' => $faker->optional(0.2)->regexify('[A-Z]{4}[0-9]{2}'), // 20% have coupon
                
                // Additional Details
                'emergency_level' => $service->name === 'Hausmeister Service' ? $faker->randomElement($emergencyLevels) : 'Normal',
                'service_notes' => $faker->optional(0.5)->sentence(10),
                'service_photos' => $faker->optional(0.3)->randomElements([
                    'img/ServiceEstimates/sample1.jpg',
                    'img/ServiceEstimates/sample2.jpg',
                ], rand(0, 2)),
                
                // Timestamps
                'created_at' => now()->subDays(rand(0, 7)),
                'updated_at' => now(),
                'cancelled_at' => $status === 'canceled' ? now()->subDays(rand(0, 3)) : null,
            ]);

            // For some reservations, add multiple services via pivot table
            if ($faker->boolean(30)) { // 30% chance
                $additionalService = $services->where('id', '!=', $service->id)->random();
                $reservation->services()->attach($additionalService->id, [
                    'selected_options' => json_encode([
                        ['option_name' => 'Type', 'option_value' => 'Standard'],
                    ]),
                    'service_price' => $additionalService->price,
                    'service_duration' => 60,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
