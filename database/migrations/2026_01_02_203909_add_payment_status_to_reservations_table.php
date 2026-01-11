<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('payment_status')->default('pending')->after('payment_method'); // pending, paid, failed, refunded
            $table->string('payment_transaction_id')->nullable()->after('payment_status');
            $table->timestamp('payment_completed_at')->nullable()->after('payment_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'payment_transaction_id', 'payment_completed_at']);
        });
    }
};
