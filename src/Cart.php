<?php

namespace Webkul\DeliveryTimeSlot;

use Illuminate\Support\Facades\Event;
use Webkul\Checkout\Facades\Cart as CartFacade;
use Webkul\Checkout\Repositories\CartRepository;
use Webkul\DeliveryTimeSlot\Contracts\DeliveryTimeSlots;
use Webkul\DeliveryTimeSlot\Repositories\DeliveryTimeSlotsOrdersRepository;
use Webkul\DeliveryTimeSlot\Repositories\DeliveryTimeSlotsRepository;
use Webkul\Sales\Contracts\Order;

class Cart
{
    /**
     * Create a new cart service instance.
     */
    public function __construct(
        protected DeliveryTimeSlotsRepository $timeSlotsRepository,
        protected CartRepository $cartRepository,
        protected DeliveryTimeSlotsOrdersRepository $deliveryTimeSlotsOrdersRepository,
    ) {}

    /**
     * Save the chosen delivery slot on the current cart.
     */
    public function saveDeliveryMethod(DeliveryTimeSlots $deliveryMethodValue): bool
    {
        $cart = CartFacade::getCart();

        if (! $cart) {
            return false;
        }

        $cart['delivery_time_slots'] = $deliveryMethodValue->id;

        $cart->save();

        return true;
    }

    /**
     * Prepare the delivery slot of the order's own cart, so a Buy Now cart or an order placed
     * outside the shopper's session (a payment webhook) books the slot chosen for that cart.
     */
    public function prepareDataForOrder(Order $order): array
    {
        $cart = $order->cart_id ? $this->cartRepository->find($order->cart_id) : null;

        if (
            ! $cart
            || ! $cart->delivery_time_slots
        ) {
            return [];
        }

        $selectedSlot = $this->timeSlotsRepository->findOneByField('id', $cart['delivery_time_slots']);

        if ($selectedSlot) {
            return [
                'customer_id' => $order->customer_id,
                'time_slot_id' => $selectedSlot['id'],
                'delivery_date' => $selectedSlot['delivery_date'],
                'order_id' => $order->id,
                'delivery_day' => $selectedSlot['delivery_day'],
                'start_time' => $selectedSlot['start_time'],
                'end_time' => $selectedSlot['end_time'],
            ];
        }

        return [];
    }

    /**
     * Record the delivery slot of the order's cart against the order, once, whichever order
     * listener (admin or storefront mail) runs first.
     */
    public function recordOrderSlot(Order $order): void
    {
        if (! core()->getConfigData('delivery_time_slot.settings.general.enable_time_slot')) {
            return;
        }

        if ($this->deliveryTimeSlotsOrdersRepository->findOneByField('order_id', $order->id)) {
            return;
        }

        $deliveryCart = $this->prepareDataForOrder($order);

        if (! $deliveryCart) {
            return;
        }

        Event::dispatch('delivery_time_slot.order.save.before', [$deliveryCart]);

        $deliveryTimeSlotsOrder = $this->deliveryTimeSlotsOrdersRepository->create($deliveryCart);

        Event::dispatch('delivery_time_slot.order.save.after', $deliveryTimeSlotsOrder);
    }
}
