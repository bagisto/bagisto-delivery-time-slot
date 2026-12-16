@php
    $dayLabel = \Carbon\Carbon::parse($date)->locale(app()->getLocale())->translatedFormat('l, M d, Y');

    $isPast = $date < now()->format('Y-m-d');
@endphp

<x-admin::layouts>
    <x-slot:title>
        @lang('delivery_time_slot::app.admin.delivery-time-slot.time-slots') - {{ $dayLabel }}
    </x-slot>

    {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.edit.before', ['date' => $date]) !!}

    <x-admin::form
        :action="route('admin.time_slot.update_day', $date)"
        method="PUT"
    >
        {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.edit.edit_form_controls.before', ['date' => $date]) !!}

        <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
            <div class="grid gap-1 py-3">
                <div class="flex items-center gap-2">
                    <p class="text-xl font-bold text-gray-800 dark:text-white">
                        {{ $dayLabel }}
                    </p>

                    @if ($isPast)
                        <span class="rounded-full bg-gray-100 px-2 py-0.5 text-[10px] font-medium uppercase text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                            @lang('delivery_time_slot::app.admin.delivery-time-slot.past')
                        </span>
                    @elseif ($date === now()->format('Y-m-d'))
                        <span class="rounded-full bg-blue-100 px-2 py-0.5 text-[10px] font-medium uppercase text-blue-700">
                            @lang('delivery_time_slot::app.admin.delivery-time-slot.today')
                        </span>
                    @endif
                </div>

                @if ($isPast)
                    <p class="text-xs italic text-gray-500 dark:text-gray-300">
                        @lang('delivery_time_slot::app.admin.delivery-time-slot.past-locked')
                    </p>
                @endif
            </div>

            <div class="flex items-center gap-x-2.5">
                <!-- Back Button -->
                <a
                    href="{{ route('admin.timeslot.index') }}"
                    class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800"
                >
                    @lang('delivery_time_slot::app.admin.delivery-time-slot.back-btn')
                </a>

                @if (
                    ! $isPast
                    && bouncer()->hasPermission('delivery_time_slot.save')
                )
                    <!-- Save Button -->
                    <button
                        type="submit"
                        class="primary-button"
                    >
                        @lang('delivery_time_slot::app.admin.delivery-time-slot.save-row')
                    </button>
                @endif
            </div>
        </div>

        @include('delivery_time_slot::admin.time-slots.partials.day-form', [
            'date' => $date,
            'status' => $status,
            'editableDate' => ! $isPast,
            'readonly' => $isPast,
        ])

        {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.edit.edit_form_controls.after', ['date' => $date]) !!}
    </x-admin::form>

    <v-day-slots>
        <x-admin::shimmer.datagrid />
    </v-day-slots>

    {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.edit.after', ['date' => $date]) !!}

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-day-slots-template"
        >
            <div class="mt-7">
                <div class="flex items-center justify-between gap-4">
                    <p class="text-base font-semibold text-gray-800 dark:text-white">
                        @lang('delivery_time_slot::app.admin.delivery-time-slot.time-slots')
                    </p>

                    @if (
                        ! $isPast
                        && bouncer()->hasPermission('delivery_time_slot.save')
                    )
                        <button
                            type="button"
                            class="secondary-button"
                            @click="openModal()"
                        >
                            @lang('delivery_time_slot::app.admin.delivery-time-slot.add-slot')
                        </button>
                    @endif
                </div>

                {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.edit.list.before', ['date' => $date]) !!}

                <x-admin::datagrid
                    :src="route('admin.time_slot.edit', $date)"
                    ref="datagrid"
                    :shimmer-columns="5"
                    :shimmer-mass-action="true"
                >
                    <template #body="{
                        isLoading,
                        available,
                        applied,
                        selectAll,
                        sort,
                        performAction
                    }">
                        <template v-if="isLoading">
                            <x-admin::shimmer.datagrid.table.body
                                :columns="5"
                                :massAction="true"
                            />
                        </template>

                        <template v-else>
                            <div
                                v-for="record in available.records"
                                class="row grid items-center gap-2.5 border-b px-4 py-4 text-gray-600 transition-all hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300 dark:hover:bg-gray-950"
                                :style="`grid-template-columns: repeat(${gridsCount}, minmax(0, 1fr))`"
                            >
                                <!-- Mass Actions -->
                                <p v-if="available.massActions.length">
                                    <label :for="`mass_action_select_record_${record[available.meta.primary_column]}`">
                                        <input
                                            type="checkbox"
                                            class="peer hidden"
                                            :name="`mass_action_select_record_${record[available.meta.primary_column]}`"
                                            :value="record[available.meta.primary_column]"
                                            :id="`mass_action_select_record_${record[available.meta.primary_column]}`"
                                            v-model="applied.massActions.indices"
                                        >

                                        <span class="icon-uncheckbox peer-checked:icon-checked cursor-pointer rounded-md text-2xl peer-checked:text-blue-600">
                                        </span>
                                    </label>
                                </p>

                                <!-- Start Time -->
                                <p class="font-semibold text-gray-800 dark:text-white">@{{ record.start_time }}</p>

                                <!-- End Time -->
                                <p class="font-semibold text-gray-800 dark:text-white">@{{ record.end_time }}</p>

                                <!-- Quota -->
                                <p>@{{ record.time_delivery_quota ?? 0 }}</p>

                                <!-- Bookings -->
                                <p>
                                    <a
                                        v-if="Number(record.booked)"
                                        :href="ordersUrl(record)"
                                        class="text-blue-600 hover:underline"
                                    >
                                        @{{ record.booked }}
                                    </a>

                                    <span v-else>0</span>
                                </p>

                                <!-- Status -->
                                <p
                                    v-if="Number(record.status)"
                                    class="label-active"
                                >
                                    @lang('delivery_time_slot::app.admin.delivery-time-slot.active')
                                </p>

                                <p
                                    v-else
                                    class="label-info"
                                >
                                    @lang('delivery_time_slot::app.admin.delivery-time-slot.inactive')
                                </p>

                                <!-- Actions -->
                                <div
                                    v-if="available.actions.length"
                                    class="flex justify-end"
                                >
                                    <span
                                        v-for="action in record.actions"
                                        class="cursor-pointer rounded-md p-1.5 text-2xl transition-all hover:bg-gray-200 dark:hover:bg-gray-800 max-sm:place-self-center"
                                        :class="action.icon"
                                        :title="action.title"
                                        @click="action.index === 'edit' ? openModal(record) : performAction(action)"
                                    >
                                    </span>
                                </div>
                            </div>
                        </template>
                    </template>
                </x-admin::datagrid>

                {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.edit.list.after', ['date' => $date]) !!}

                <!-- Add / Edit Slot Modal -->
                <x-admin::form
                    v-slot="{ meta, errors, handleSubmit }"
                    as="div"
                    ref="slotForm"
                >
                    <form
                        ref="slotFormElement"
                        @submit="syncTimes(); handleSubmit($event, saveSlot)"
                    >
                        <x-admin::modal ref="slotModal">
                            <x-slot:header>
                                <p class="text-lg font-bold text-gray-800 dark:text-white">
                                    <span v-if="isEditing">
                                        @lang('delivery_time_slot::app.admin.delivery-time-slot.edit')
                                    </span>

                                    <span v-else>
                                        @lang('delivery_time_slot::app.admin.delivery-time-slot.add-slot')
                                    </span>
                                </p>
                            </x-slot>

                            <x-slot:content>
                                <x-admin::form.control-group.control
                                    type="hidden"
                                    name="id"
                                />

                                <div class="grid grid-cols-2 gap-4 max-sm:grid-cols-1">
                                    <!-- From -->
                                    <x-admin::form.control-group>
                                        <x-admin::form.control-group.label class="required">
                                            @lang('delivery_time_slot::app.admin.delivery-time-slot.from')
                                        </x-admin::form.control-group.label>

                                        <x-admin::form.control-group.control
                                            type="time"
                                            name="start_time"
                                            rules="required"
                                            :label="trans('delivery_time_slot::app.admin.delivery-time-slot.from')"
                                            :placeholder="trans('delivery_time_slot::app.admin.delivery-time-slot.from')"
                                        />

                                        <x-admin::form.control-group.error control-name="start_time" />
                                    </x-admin::form.control-group>

                                    <!-- To -->
                                    <x-admin::form.control-group>
                                        <x-admin::form.control-group.label class="required">
                                            @lang('delivery_time_slot::app.admin.delivery-time-slot.to')
                                        </x-admin::form.control-group.label>

                                        <x-admin::form.control-group.control
                                            type="time"
                                            name="end_time"
                                            rules="required"
                                            :label="trans('delivery_time_slot::app.admin.delivery-time-slot.to')"
                                            :placeholder="trans('delivery_time_slot::app.admin.delivery-time-slot.to')"
                                        />

                                        <x-admin::form.control-group.error control-name="end_time" />
                                    </x-admin::form.control-group>
                                </div>

                                <div class="grid grid-cols-2 gap-4 max-sm:grid-cols-1">
                                    <!-- Quota -->
                                    <x-admin::form.control-group>
                                        <x-admin::form.control-group.label>
                                            @lang('delivery_time_slot::app.admin.delivery-time-slot.quota')
                                        </x-admin::form.control-group.label>

                                        <x-admin::form.control-group.control
                                            type="text"
                                            name="time_delivery_quota"
                                            rules="numeric|min_value:0"
                                            :label="trans('delivery_time_slot::app.admin.delivery-time-slot.quota')"
                                            placeholder="0"
                                        />

                                        <x-admin::form.control-group.error control-name="time_delivery_quota" />
                                    </x-admin::form.control-group>

                                    <!-- Status -->
                                    <x-admin::form.control-group>
                                        <x-admin::form.control-group.label class="required">
                                            @lang('delivery_time_slot::app.admin.delivery-time-slot.status')
                                        </x-admin::form.control-group.label>

                                        <x-admin::form.control-group.control
                                            type="select"
                                            name="status"
                                            rules="required"
                                            :label="trans('delivery_time_slot::app.admin.delivery-time-slot.status')"
                                        >
                                            <option value="1">@lang('delivery_time_slot::app.admin.delivery-time-slot.active')</option>
                                            <option value="0">@lang('delivery_time_slot::app.admin.delivery-time-slot.inactive')</option>
                                        </x-admin::form.control-group.control>

                                        <x-admin::form.control-group.error control-name="status" />
                                    </x-admin::form.control-group>
                                </div>

                                <p class="text-xs text-gray-500 dark:text-gray-300">
                                    @lang('delivery_time_slot::app.admin.delivery-time-slot.quota-hint')
                                </p>
                            </x-slot>

                            <x-slot:footer>
                                <x-admin::button
                                    button-type="submit"
                                    class="primary-button"
                                    :title="trans('delivery_time_slot::app.admin.delivery-time-slot.save-row')"
                                    ::loading="saving"
                                    ::disabled="saving"
                                />
                            </x-slot>
                        </x-admin::modal>
                    </form>
                </x-admin::form>
            </div>
        </script>

        <script type="module">
            app.component('v-day-slots', {
                template: '#v-day-slots-template',

                data() {
                    return {
                        date: @json($date),

                        defaultStatus: @json($status ? '1' : '0'),

                        isEditing: false,

                        saving: false,
                    };
                },

                computed: {
                    gridsCount() {
                        let count = this.$refs.datagrid.available.columns.length;

                        if (this.$refs.datagrid.available.actions.length) {
                            ++count;
                        }

                        if (this.$refs.datagrid.available.massActions.length) {
                            ++count;
                        }

                        return count;
                    },
                },

                methods: {
                    /**
                     * Deep-link into the delivery orders grid, filtered to this slot.
                     */
                    ordersUrl(record) {
                        return "{{ route('admin.timeslot.delivery.orders') }}"
                            + '?filters[time_slot_id][]=' + record.id;
                    },

                    /**
                     * Open the slot modal, prefilled from the record when one is being edited.
                     */
                    openModal(record = null) {
                        this.isEditing = !! record;

                        this.$refs.slotForm.resetForm();

                        this.$refs.slotForm.setValues(record
                            ? {
                                id: record.id,
                                start_time: record.start_time,
                                end_time: record.end_time,
                                time_delivery_quota: record.time_delivery_quota ?? '',
                                status: String(Number(record.status)),
                            }
                            : {
                                id: '',
                                start_time: '',
                                end_time: '',
                                time_delivery_quota: '',
                                status: this.defaultStatus,
                            });

                        this.$refs.slotModal.open();
                    },

                    /**
                     * Copy the times the pickers show into the form, as flatpickr reports a change only after a debounce.
                     */
                    syncTimes() {
                        ['start_time', 'end_time'].forEach(name => {
                            const input = this.$refs.slotFormElement.querySelector(`input[name="${name}"]`);

                            if (input) {
                                this.$refs.slotForm.setFieldValue(name, input.value);
                            }
                        });
                    },

                    /**
                     * Save the slot under this page's date and refresh the grid.
                     */
                    saveSlot(params, { resetForm, setErrors }) {
                        this.saving = true;

                        this.$axios.post("{{ route('admin.time_slot.save') }}", {
                            ...params,
                            id: params.id || null,
                            delivery_date: this.date,
                            time_delivery_quota: params.time_delivery_quota || 0,
                        })
                            .then(({ data }) => {
                                this.$emitter.emit('add-flash', { type: 'success', message: data.message });

                                this.$refs.slotModal.close();

                                this.$refs.datagrid.get();

                                resetForm();
                            })
                            .catch(error => {
                                if (error.response?.status == 422) {
                                    setErrors(error.response.data.errors ?? {});
                                }

                                const errors = error.response?.data?.errors;

                                if (
                                    ! errors
                                    || errors.delivery_date
                                ) {
                                    this.$emitter.emit('add-flash', {
                                        type: 'error',
                                        message: errors?.delivery_date?.[0] ?? error.response?.data?.message,
                                    });
                                }
                            })
                            .finally(() => {
                                this.saving = false;
                            });
                    },
                },
            });
        </script>
    @endPushOnce
</x-admin::layouts>
