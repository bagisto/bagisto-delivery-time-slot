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
        Schema::create('delivery_time_slots', function (Blueprint $table) {
            $table->increments('id');
            $table->boolean('status')->default(1);
            $table->date('delivery_date')->nullable();
            $table->string('delivery_day')->nullable();
            $table->text('start_time')->nullable();
            $table->text('end_time')->nullable();
            $table->integer('minimum_time_required')->default(1);
            $table->integer('time_delivery_quota')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_time_slots');
    }
};
