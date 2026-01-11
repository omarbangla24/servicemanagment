<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Booking number
            $table->string('booking_number')->unique()->nullable()->after('id');
            
            // Photo uploads for estimation
            $table->json('service_photos')->nullable()->after('payment_photo');
            
            // Travel/Service fee
            $table->double('travel_fee')->default(0)->after('cost');
            $table->double('total_amount')->default(0)->after('travel_fee');
            
            // Emergency level for Hausmeister
            $table->string('emergency_level')->nullable()->after('frequency'); // Normal/Urgent/Emergency
            
            // Additional service details
            $table->text('service_notes')->nullable()->after('emergency_level');
            
            // Rescheduled tracking
            $table->timestamp('rescheduled_at')->nullable()->after('cancelled_at');
            $table->unsignedBigInteger('rescheduled_from')->nullable()->after('rescheduled_at');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn([
                'booking_number', 'service_photos', 'travel_fee', 'total_amount',
                'emergency_level', 'service_notes', 'rescheduled_at', 'rescheduled_from'
            ]);
        });
    }
};
