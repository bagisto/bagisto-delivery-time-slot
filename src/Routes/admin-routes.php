<?php

use Illuminate\Support\Facades\Route;
use Webkul\DeliveryTimeSlot\Http\Controllers\Admin\TimeSlotController;
use Webkul\DeliveryTimeSlot\Http\Controllers\Admin\ZipCodeController;

Route::group(['middleware' => ['admin', 'delivery_time_slot'], 'prefix' => config('app.admin_url').'/delivery'], function () {
    Route::controller(TimeSlotController::class)->group(function () {
        Route::get('time-slot', 'index')->name('admin.timeslot.index');

        Route::post('time-slot', 'store')->name('admin.time_slot.store');

        Route::delete('time-slot/slot/{id}', 'deleteSlot')->whereNumber('id')->name('admin.time_slot.delete');

        Route::post('time-slot/slots/mass-delete', 'massDeleteSlots')->name('admin.time_slot.slots.mass_delete');

        Route::post('time-slot/slots/mass-update-status', 'massUpdateSlotsStatus')->name('admin.time_slot.slots.mass_update_status');

        Route::post('mass-delete', 'massDelete')->name('admin.time_slot.mass_delete');

        Route::post('mass-update-status', 'massUpdateStatus')->name('admin.time_slot.mass_update_status');

        Route::get('time-slot/create', 'create')->name('admin.time_slot.create');

        Route::post('time-slot/day', 'storeDay')->name('admin.time_slot.store_day');

        Route::put('time-slot/{date}', 'updateDay')->where('date', '\d{4}-\d{2}-\d{2}')->name('admin.time_slot.update_day');

        Route::get('time-slot/{date}/edit', 'edit')->where('date', '\d{4}-\d{2}-\d{2}')->name('admin.time_slot.edit');

        Route::delete('time-slot/{date}', 'deleteDay')->where('date', '\d{4}-\d{2}-\d{2}')->name('admin.time_slot.delete_day');

        Route::post('time-slot/save', 'storeSlot')->name('admin.time_slot.save');

        Route::post('time-slot/copy', 'copy')->name('admin.time_slot.copy');

        Route::post('time-slot/minimum-time', 'updateMinimumTime')->name('admin.time_slot.minimum_time');

        Route::get('time-delivery/orders', 'deliveryOrders')->name('admin.timeslot.delivery.orders');
    });

    Route::controller(ZipCodeController::class)->group(function () {
        Route::get('zipcodes', 'index')->name('admin.delivery_time_slot.zipcodes.index');

        Route::post('zipcodes/store', 'store')->name('admin.delivery_time_slot.zipcodes.store');

        Route::put('zipcodes/update', 'update')->name('admin.delivery_time_slot.zipcodes.update');

        Route::delete('zipcodes/delete/{id}', 'destroy')->name('admin.delivery_time_slot.zipcodes.delete');

        Route::post('zipcodes/mass-delete', 'massDelete')->name('admin.delivery_time_slot.zipcodes.mass_delete');

        Route::post('zipcodes/mass-update', 'massUpdate')->name('admin.delivery_time_slot.zipcodes.mass_update');
    });
});
