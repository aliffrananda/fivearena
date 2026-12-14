<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('field_id')->constrained()->cascadeOnDelete();
            $table->date('booking_date');
            $table->unsignedTinyInteger('start_hour'); // 8..23
            $table->unsignedTinyInteger('end_hour');   // 9..24
            $table->unsignedInteger('total_price');
            // pending | verifying | confirmed | rejected | cancelled | expired
            $table->string('status')->default('pending');
            $table->string('payment_proof')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->index(['field_id', 'booking_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
