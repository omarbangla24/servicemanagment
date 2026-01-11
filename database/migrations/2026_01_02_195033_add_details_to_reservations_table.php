<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Location
            $table->text('address')->nullable();
            $table->string('floor_level')->nullable();
            $table->string('parking_available')->default('No'); // Yes/No
            
            // Appointment Details
            $table->string('preferred_time_slot')->nullable(); // Morning/Mid-day/Evening
            $table->string('frequency')->default('One-time'); // One-time/Weekly/Monthly
            
            // Customer Info (if separate from User)
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            
            // Payment
            $table->string('payment_method')->default('Cash'); // Cash/Card/Online
            $table->string('coupon_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn([
                'address', 'floor_level', 'parking_available',
                'preferred_time_slot', 'frequency',
                'phone', 'email',
                'payment_method', 'coupon_code'
            ]);
        });
    }
};
