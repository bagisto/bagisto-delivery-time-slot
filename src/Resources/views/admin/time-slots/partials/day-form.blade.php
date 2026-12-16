@php
    $date ??= null;

    $status ??= true;

    $editableDate ??= true;

    $readonly ??= false;
@endphp

<v-delivery-day-form
    initial-date="{{ old('delivery_date', $date) }}"
    :editable-date="{{ $editableDate ? 'true' : 'false' }}"
></v-delivery-day-form>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-delivery-day-form-template"
    >
        <div class="mt-7 flex gap-2.5 max-xl:flex-wrap">
            <!-- Left sub-components -->
            <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
                {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.day.card.general.before') !!}

                <!-- General -->
                <div class="box-shadow rounded-sm bg-white p-4 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('delivery_time_slot::app.admin.delivery-time-slot.general')
                    </p>

                    <div class="grid grid-cols-2 gap-4 max-sm:grid-cols-1">
                        <!-- Delivery Date -->
                        <x-admin::form.control-group class="mb-0!">
                            <x-admin::form.control-group.label class="required">
                                @lang('delivery_time_slot::app.admin.delivery-time-slot.generator.date')
                            </x-admin::form.control-group.label>

                            <template v-if="editableDate">
                                <x-admin::form.control-group.control
                                    type="date"
                                    name="delivery_date"
                                    rules="required"
                                    v-model="deliveryDate"
                                    ::min-date="todayIso"
                                    :label="trans('delivery_time_slot::app.admin.delivery-time-slot.generator.date')"
                                    :placeholder="trans('delivery_time_slot::app.admin.delivery-time-slot.generator.date')"
                                />
                            </template>

                            <input
                                v-else
                                type="text"
                                :value="deliveryDate"
                                class="w-full cursor-not-allowed rounded-md border bg-gray-50 px-3 py-2.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-800 dark:text-gray-300"
                                disabled
                            >

                            <x-admin::form.control-group.error control-name="delivery_date" />
                        </x-admin::form.control-group>

                        <!-- Day -->
                        <x-admin::form.control-group class="mb-0!">
                            <x-admin::form.control-group.label>
                                @lang('delivery_time_slot::app.admin.delivery-time-slot.day')
                            </x-admin::form.control-group.label>

                            <input
                                type="text"
                                :value="dayName"
                                class="w-full cursor-not-allowed rounded-md border bg-gray-50 px-3 py-2.5 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-800 dark:text-gray-300"
                                disabled
                            >
                        </x-admin::form.control-group>
                    </div>
                </div>

                {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.day.card.general.after') !!}
            </div>

            <!-- Right sub-components -->
            <div class="flex w-90 max-w-full flex-col gap-2 max-sm:w-full">
                {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.day.card.accordion.settings.before') !!}

                <!-- Settings -->
                <x-admin::accordion>
                    <x-slot:header>
                        <p class="p-2.5 text-base font-semibold text-gray-800 dark:text-white">
                            @lang('delivery_time_slot::app.admin.delivery-time-slot.settings')
                        </p>
                    </x-slot>

                    <x-slot:content>
                        <!-- Status -->
                        <x-admin::form.control-group class="mb-0!">
                            <x-admin::form.control-group.label>
                                @lang('delivery_time_slot::app.admin.delivery-time-slot.status')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="switch"
                                name="status"
                                value="1"
                                :checked="(bool) old('status', $status)"
                                :disabled="$readonly"
                                :label="trans('delivery_time_slot::app.admin.delivery-time-slot.status')"
                            />

                            <x-admin::form.control-group.error control-name="status" />
                        </x-admin::form.control-group>
                    </x-slot>
                </x-admin::accordion>

                {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.day.card.accordion.settings.after') !!}
            </div>
        </div>
    </script>

    <script type="module">
        app.component('v-delivery-day-form', {
            template: '#v-delivery-day-form-template',

            props: {
                initialDate: { type: String, default: '' },
                editableDate: { type: Boolean, default: true },
            },

            data() {
                return {
                    deliveryDate: this.initialDate,
                };
            },

            computed: {
                todayIso() {
                    const now = new Date();

                    const pad = n => String(n).padStart(2, '0');

                    return now.getFullYear() + '-' + pad(now.getMonth() + 1) + '-' + pad(now.getDate());
                },

                /**
                 * The weekday of the chosen date, in the admin's locale.
                 */
                dayName() {
                    if (! /^\d{4}-\d{2}-\d{2}$/.test(this.deliveryDate ?? '')) {
                        return '';
                    }

                    const [year, month, day] = this.deliveryDate.split('-').map(Number);

                    return new Date(year, month - 1, day).toLocaleDateString(
                        '{{ str_replace('_', '-', app()->getLocale()) }}',
                        { weekday: 'long' }
                    );
                },
            },
        });
    </script>
@endPushOnce
