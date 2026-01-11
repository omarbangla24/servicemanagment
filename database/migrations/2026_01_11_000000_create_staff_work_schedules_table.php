<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff_work_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('staff_id');
            // 1 (Monday) .. 7 (Sunday) to match PHP Carbon->dayOfWeekIso
            $table->unsignedTinyInteger('day_of_week');
            $table->time('work_start_time')->nullable();
            $table->time('work_end_time')->nullable();
            $table->boolean('is_day_off')->default(false);
            $table->timestamps();

            $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_work_schedules');
    }
};
