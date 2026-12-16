@inject ('timeSlotHelper', 'Webkul\DeliveryTimeSlot\Helpers\TimeSlot')

@php
    $timeSlotData = $timeSlotHelper->getOrderTimeSlot($order->id);
@endphp

@if (isset($timeSlotData[0]['timeOrderSlot']['time_slot_id']))
    @foreach ($timeSlotData as $timeSlot)
        <!-- Delivery Time Slot -->
        <p class="text-gray-600 dark:text-gray-300">
            @lang('delivery_time_slot::app.admin.delivery-time-slot.title') :
            {{ $timeSlot['timeOrderSlot']['delivery_date'] }}
            {{ $timeSlot['timeOrderSlot']['delivery_day'] }}
            ({{ $timeSlot['timeOrderSlot']['start_time'] }} - {{ $timeSlot['timeOrderSlot']['end_time'] }})
        </p>
    @endforeach
@endif
