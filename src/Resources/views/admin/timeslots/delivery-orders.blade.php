<x-admin::layouts>
    <x-slot:title>
        @lang('delivery_time_slot::app.admin.delivery-time-slot.delivery-orders')
    </x-slot>
    
    <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
        <p class="py-3 text-xl font-bold text-gray-800 dark:text-white">
            @lang('delivery_time_slot::app.admin.delivery-time-slot.delivery-orders')
        </p>
    </div>

    {!! view_render_event('bagisto.admin.delivery-time-slot.delivery-orders.list.before') !!}
    
    <x-admin::datagrid :src="route('admin.timeslot.delivery.orders')" />

    {!! view_render_event('bagisto.admin.delivery-time-slot.delivery-orders.list.after') !!}
    
</x-admin::layouts>