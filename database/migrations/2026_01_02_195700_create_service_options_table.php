<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');
            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');
            $table->string('option_name'); // e.g., "Type", "Add-ons", "Size"
            $table->string('option_value'); // e.g., "Interior", "Stain removal", "Small"
            $table->double('price_modifier')->default(0); // Additional cost for this option
            $table->integer('duration_modifier')->default(0); // Additional minutes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_options');
    }
};
