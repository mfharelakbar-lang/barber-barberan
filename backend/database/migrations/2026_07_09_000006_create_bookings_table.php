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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 50)->unique();
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('barber_id')->constrained('barbers')->onDelete('cascade');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->date('booking_date')->index();
            $table->time('booking_time');
            $table->time('end_time');
            $table->enum('status', ['Pending', 'Confirmed', 'Waiting', 'On Progress', 'Completed', 'Cancelled'])->default('Pending')->index();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Compound index for optimizing slot queries
            $table->index(['barber_id', 'booking_date', 'status']);
            // Compound index for fast client history retrieval
            $table->index(['customer_id', 'booking_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
