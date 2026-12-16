<?php

namespace Webkul\DeliveryTimeSlot\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Webkul\Sales\Models\Order as OrderBaseModel;
use Webkul\Sales\Models\OrderItemProxy;

class Order extends OrderBaseModel
{
    /**
     * Get the delivery slot booked with the order.
     */
    public function deliveryTimeSlotsOrders(): HasOne
    {
        return $this->hasOne(DeliveryTimeSlotsOrders::class);
    }

    /**
     * Get the top-level order items.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItemProxy::modelClass(), 'order_id')->whereNull('parent_id');
    }

    /**
     * Get the delivery slots booked with the order.
     */
    public function orderSlots(): HasMany
    {
        return $this->hasMany(DeliveryTimeSlotsOrdersProxy::modelClass());
    }
}
