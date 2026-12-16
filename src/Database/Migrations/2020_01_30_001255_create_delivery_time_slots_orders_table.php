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
        Schema::create('delivery_time_slots_orders', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('time_slot_id')->nullable()->unsigned();
            $table->foreign('time_slot_id')->references('id')->on('delivery_time_slots')->onDelete('set null');

            $table->string('delivery_date')->nullable();
            $table->string('delivery_day')->nullable();

            $table->integer('customer_id')->nullable()->unsigned();
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');

            $table->integer('order_id')->nullable()->unsigned();
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');

            $table->text('start_time')->nullable();
            $table->text('end_time')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_time_slots_orders');
    }
};
