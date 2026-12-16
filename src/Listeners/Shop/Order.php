<?php

namespace Webkul\DeliveryTimeSlot\Listeners\Shop;

use Webkul\DeliveryTimeSlot\Cart as DeliveryCart;
use Webkul\Sales\Contracts\Order as OrderContract;
use Webkul\Shop\Listeners\Order as OrderListener;
use Webkul\Shop\Mail\Order\CreatedNotification;

class Order extends OrderListener
{
    /**
     * Create a new listener instance.
     */
    public function __construct(
        protected DeliveryCart $deliveryCart,
    ) {}

    /**
     * Record the cart's delivery slot against the new order, then send the new-order mail.
     *
     * The core listener is not called: it would only send the same mail a second time.
     */
    public function afterCreated(OrderContract $order): void
    {
        try {
            $this->deliveryCart->recordOrderSlot($order);

            if (! core()->getConfigData('emails.general.notifications.emails.general.notifications.new_order')) {
                return;
            }

            $this->prepareMail($order, new CreatedNotification($order));
        } catch (\Exception $e) {
            report($e);
        }
    }
}
