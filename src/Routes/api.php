<?php

use Illuminate\Support\Facades\Route;
use Webkul\DeliveryTimeSlot\Http\Controllers\Shop\API\OnepageController;
use Webkul\DeliveryTimeSlot\Http\Controllers\Shop\API\ProductController;

Route::group(['prefix' => 'api'], function () {
    Route::controller(OnepageController::class)->prefix('checkout/onepage')->group(function () {
        Route::get('delivery-time-slot/available', 'availableSlots')->name('shop.checkout.onepage.delivery_time_slot.available');

        Route::post('delivery-time-slot', 'storeDeliveryTime')->name('shop.checkout.onepage.delivery_time_slot.store');
    });

    Route::controller(ProductController::class)->prefix('product')->group(function () {
        Route::get('delivery-time-slot', 'getZipDeliverySlots')->name('shop.delivery_time_slot.zipcode.check');
    });
});
