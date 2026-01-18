<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id'); // matches drivers.id
            $table->enum('type', ['toll', 'parking', 'maintenance'])->default('toll');
            $table->decimal('amount', 10, 2);
            $table->date('cost_date');
            $table->string('description')->nullable();
            $table->string('proof')->nullable(); // File path for proof of delivery
            $table->timestamps();

            // Foreign key
            $table->foreign('driver_id')
                ->references('id')
                ->on('drivers')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_reports');
    }
};
