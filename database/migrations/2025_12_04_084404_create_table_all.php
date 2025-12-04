<?php

use App\Models\Booking;
use App\Models\Restaurant;
use App\Models\User;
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
        Schema::create('restaurant', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('address');
            $table->string('city');
            $table->string('phone');
            $table->string('email');
            $table->timestamps();
        });
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Restaurant::class);
            $table->date('booking_date');
            $table->time('booking_time');
            $table->integer('party_size');
            $table->enum('status', ['selesai','belum_datang','hangus']);
            $table->string('notes');
            $table->timestamps();
        });
        Schema::create('payment', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Booking::class);
            $table->decimal('amount',12,2);
            $table->string('method');
            $table->enum('payment_status',['pending', 'selesai']);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description');
        });
        Schema::create('image', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Restaurant::class);
            $table->string('file_path');
            $table->string('caption');
            $table->boolean('is_primary');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_all');
    }
};
