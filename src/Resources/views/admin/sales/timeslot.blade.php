@inject ('timeSlotHelper', 'Webkul\DeliveryTimeSlot\Helpers\TimeSlot')

@php
    $timeSlotData = $timeSlotHelper->getOrderTimeSlot($order->id);
@endphp

@if(isset($timeSlotData[0]['timeOrderSlot']['time_slot_id']))
    <x-admin::accordion>
        <x-slot:header>
            <p class="p-2.5 text-base font-semibold text-gray-600 dark:text-gray-300">
                @lang('delivery_time_slot::app.admin.delivery-time-slot.title')
            </p>
        </x-slot>

        <x-slot:content>
            <div class="flex justify-start w-full gap-5">
                @foreach ($timeSlotData as $timeSlot)
                    <div class="flex flex-col gap-y-1.5">
                        <p class="font-semibold text-gray-800 dark:text-white">
                            @lang('delivery_time_slot::app.admin.delivery-time-slot.delivery-date-day')
                        </p>
                        <p class="font-semibold text-gray-800 dark:text-white">
                            @lang('delivery_time_slot::app.admin.delivery-time-slot.delivery-time')
                        </p>
                    </div>

                    <div class="flex flex-col gap-y-1.5">
                        <p class="text-gray-600 dark:text-gray-300">
                            {{ $timeSlot['timeOrderSlot']['delivery_date'] }}
                            {{ $timeSlot['timeOrderSlot']['delivery_day'] }}
                        </p>                    
                        <p class="text-gray-600 dark:text-gray-300">
                            {{ $timeSlot['timeOrderSlot']['start_time'] }} 
                            -
                            {{ $timeSlot['timeOrderSlot']['end_time'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </x-slot>
    </x-admin::accordion>
@endif