<?php

namespace Webkul\DeliveryTimeSlot\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Webkul\DeliveryTimeSlot\Contracts\DeliveryTimeSlotsOrders as DeliveryTimeSlotsOrdersContract;
use Webkul\DeliveryTimeSlot\Models\DeliveryTimeSlotsProxy as DeliveryTimeSlots;
use Webkul\Sales\Models\OrderItemProxy;

class DeliveryTimeSlotsOrders extends Model implements DeliveryTimeSlotsOrdersContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'delivery_time_slots_orders';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'time_slot_id',
        'delivery_date',
        'order_id',
        'customer_id',
        'delivery_day',
        'start_time',
        'end_time',
    ];

    /**
     * Get the booked time slot.
     */
    public function time_slot(): HasOne
    {
        return $this->hasOne(DeliveryTimeSlots::modelClass(), 'id', 'time_slot_id');
    }

    /**
     * Get the top-level order items.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItemProxy::modelClass(), 'order_id')->whereNull('parent_id');
    }
}
