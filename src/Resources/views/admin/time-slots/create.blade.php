<x-admin::layouts>
    <x-slot:title>
        @lang('delivery_time_slot::app.admin.delivery-time-slot.generator.create')
    </x-slot>

    {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.create.before') !!}

    <x-admin::form :action="route('admin.time_slot.store_day')">
        {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.create.create_form_controls.before') !!}

        <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
            <p class="py-3 text-xl font-bold text-gray-800 dark:text-white">
                @lang('delivery_time_slot::app.admin.delivery-time-slot.generator.create')
            </p>

            <div class="flex items-center gap-x-2.5">
                <!-- Back Button -->
                <a
                    href="{{ route('admin.timeslot.index') }}"
                    class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800"
                >
                    @lang('delivery_time_slot::app.admin.delivery-time-slot.back-btn')
                </a>

                <!-- Save Button -->
                <button
                    type="submit"
                    class="primary-button"
                >
                    @lang('delivery_time_slot::app.admin.delivery-time-slot.save-row')
                </button>
            </div>
        </div>

        @include('delivery_time_slot::admin.time-slots.partials.day-form', [
            'date' => null,
            'status' => true,
        ])

        {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.create.create_form_controls.after') !!}
    </x-admin::form>

    {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.create.after') !!}
</x-admin::layouts>
