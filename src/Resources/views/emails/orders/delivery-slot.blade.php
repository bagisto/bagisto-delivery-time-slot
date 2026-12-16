@if ($order->deliveryTimeSlotsOrders)
    <div style="margin-top: 30px; padding-top: 20px; padding-bottom: 20px; border-top: 1px solid #CBD5E1;">
        <div style="font-size: 16px; font-weight: 600; color: #121A26;">
            @lang('delivery_time_slot::app.shop.emails.orders.delivery-time-slot')
        </div>

        <div style="font-size: 16px; font-weight: 400; color: #384860; margin-top: 10px;">
            {{ __('delivery_time_slot::app.shop.emails.orders.delivery-time-slot-details', [
                'date'  => $order->deliveryTimeSlotsOrders->delivery_date,
                'start' => $order->deliveryTimeSlotsOrders->start_time,
                'end'   => $order->deliveryTimeSlotsOrders->end_time,
                'day'   => ucfirst($order->deliveryTimeSlotsOrders->delivery_day),
            ]) }}
        </div>
    </div>
@endif
