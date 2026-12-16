<?php

namespace Webkul\DeliveryTimeSlot\Listeners\Admin;

use Webkul\Admin\Listeners\Order as Base;
use Webkul\Admin\Mail\Order\CreatedNotification;
use Webkul\DeliveryTimeSlot\Cart as DeliveryCart;
use Webkul\Sales\Contracts\Order as OrderContract;

class Order extends Base
{
    /**
     * Create a new listener instance.
     */
    public function __construct(
        protected DeliveryCart $deliveryCart,
    ) {}

    /**
     * Record the order's delivery slot, which this listener can reach before the storefront one,
     * then send the new-order mail to the admin so it carries the slot.
     */
    public function afterCreated(OrderContract $order): void
    {
        try {
            $this->deliveryCart->recordOrderSlot($order);

            if (! core()->getConfigData('emails.general.notifications.emails.general.notifications.new_order_mail_to_admin')) {
                return;
            }

            $this->prepareMail($order, new CreatedNotification($order));
        } catch (\Exception $e) {
            report($e);
        }
    }
}
