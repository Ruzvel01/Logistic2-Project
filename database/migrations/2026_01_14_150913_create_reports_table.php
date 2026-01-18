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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
             $table->string('report_type'); // Toll, Parking, Fuel, Maintenance, Trips
    $table->string('trip_id')->nullable();
    $table->string('driver_id')->nullable();
    $table->string('vehicle_id')->nullable();

    $table->decimal('amount', 10, 2)->nullable();
    $table->string('location')->nullable(); // toll name / fuel station / parking
    $table->string('reference')->nullable(); // entry-exit / destination
    $table->text('description')->nullable();

    $table->dateTime('report_datetime');
    $table->string('proof')->nullable();

    $table->enum('status', ['Pending','Approved','Rejected'])
          ->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
