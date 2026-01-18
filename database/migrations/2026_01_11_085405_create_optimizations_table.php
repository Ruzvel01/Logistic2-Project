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
        Schema::create('optimizations', function (Blueprint $table) {
            $table->id();
              $table->string('title'); // e.g. "Cost per Trip", "Driver Efficiency"
            $table->text('description')->nullable(); // Details or analysis notes
            $table->enum('type', ['cost', 'driver', 'trip', 'vehicle'])->default('trip');
            $table->decimal('value', 10, 2)->nullable(); // e.g. cost amount or score
            $table->boolean('status')->default(true); // Active / Inactive
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('optimizations');
    }
};
