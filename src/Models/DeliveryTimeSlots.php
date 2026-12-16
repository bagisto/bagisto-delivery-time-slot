<?php

namespace Webkul\DeliveryTimeSlot\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Webkul\DeliveryTimeSlot\Contracts\DeliveryTimeSlots as DeliveryTimeSlotsContract;
use Webkul\DeliveryTimeSlot\Models\DeliveryTimeSlotsOrdersProxy as DeliveryTimeSlotsOrders;
use Webkul\DeliveryTimeSlot\Models\DeliveryTimeSlotsProxy as SlotsProxy;

class DeliveryTimeSlots extends Model implements DeliveryTimeSlotsContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'delivery_time_slots';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'delivery_date',
        'delivery_day',
        'start_time',
        'end_time',
        'time_delivery_quota',
        'minimum_time_required',
        'status',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Set the status as a boolean, which PostgreSQL requires for the column.
     */
    public function setStatusAttribute($value): void
    {
        $this->attributes['status'] = filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Get the slot order.
     */
    public function time_slot_order(): HasOne
    {
        return $this->hasOne(DeliveryTimeSlotsOrders::modelClass(), 'id', 'time_slot_id');
    }

    /**
     * Get the slot.
     */
    public function slot(): HasOne
    {
        return $this->hasOne(SlotsProxy::modelClass(), 'id');
    }
}
