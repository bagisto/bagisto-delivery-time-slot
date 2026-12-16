@inject ('timeSlotHelper', 'Webkul\DeliveryTimeSlot\Helpers\TimeSlot')

@php
    $timeSlotData = $timeSlotHelper->getOrderTimeSlot($order->id);
@endphp

@if (isset($timeSlotData[0]['timeOrderSlot']['time_slot_id']))
    @foreach ($timeSlotData as $timeSlot)
        <!-- Delivery Time Slot -->
        <div class="text-sm font-medium text-zinc-500">
            @lang('delivery_time_slot::app.admin.delivery-time-slot.title')

            <div class="mt-1 grid gap-2.5 text-xs text-gray-800">
                {{ $timeSlot['timeOrderSlot']['delivery_date'] }}
                ({{ $timeSlot['timeOrderSlot']['delivery_day'] }})

                {{ $timeSlot['timeOrderSlot']['start_time'] }}
                -
                {{ $timeSlot['timeOrderSlot']['end_time'] }}
            </div>
        </div>
    @endforeach
@endif
