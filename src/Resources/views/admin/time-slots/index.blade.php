<x-admin::layouts>
    <x-slot:title>
        @lang('delivery_time_slot::app.admin.delivery-time-slot.time-slots')
    </x-slot>

    {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.index.before') !!}

    <v-time-slots>
        <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
            <p class="py-3 text-xl font-bold text-gray-800 dark:text-white">
                @lang('delivery_time_slot::app.admin.delivery-time-slot.time-slots')
            </p>

            @if (bouncer()->hasPermission('delivery_time_slot.save'))
                <div class="primary-button">
                    @lang('delivery_time_slot::app.admin.delivery-time-slot.generator.create')
                </div>
            @endif
        </div>

        <x-admin::shimmer.datagrid />
    </v-time-slots>

    {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.index.after') !!}

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-time-slots-template"
        >
            <div>
                <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
                    <p class="py-3 text-xl font-bold text-gray-800 dark:text-white">
                        @lang('delivery_time_slot::app.admin.delivery-time-slot.time-slots')
                    </p>

                    @if (bouncer()->hasPermission('delivery_time_slot.save'))
                        <a
                            href="{{ route('admin.time_slot.create') }}"
                            class="primary-button"
                        >
                            @lang('delivery_time_slot::app.admin.delivery-time-slot.generator.create')
                        </a>
                    @endif
                </div>

                @if (bouncer()->hasPermission('delivery_time_slot.settings'))
                    <!-- Minimum days required before a delivery date -->
                    <x-admin::form
                        v-slot="{ meta, errors, handleSubmit }"
                        as="div"
                    >
                        <form
                            @submit="handleSubmit($event, saveMinimumTime)"
                            class="mt-7 box-shadow rounded bg-white p-4 dark:bg-gray-900"
                        >
                            <div class="flex items-center justify-between gap-4">
                                <x-admin::form.control-group class="mb-0! flex-1">
                                    <x-admin::form.control-group.label class="required">
                                        @lang('delivery_time_slot::app.admin.delivery-time-slot.minimum-required-time.title')
                                    </x-admin::form.control-group.label>

                                    <div class="w-75 max-md:w-47.5">
                                        <x-admin::form.control-group.control
                                            type="text"
                                            name="minimum_time_required"
                                            rules="required|integer|min_value:0|max_value:365"
                                            ::value="minimumTime"
                                            :label="trans('delivery_time_slot::app.admin.delivery-time-slot.minimum-required-time.title')"
                                            :placeholder="trans('delivery_time_slot::app.admin.delivery-time-slot.minimum-required-time.title')"
                                        />
                                    </div>

                                    <x-admin::form.control-group.error control-name="minimum_time_required" />

                                    <p class="mt-1 text-xs text-gray-600 dark:text-gray-300">
                                        @lang('delivery_time_slot::app.admin.delivery-time-slot.minimum-required-time.hint')
                                    </p>
                                </x-admin::form.control-group>

                                <button
                                    type="submit"
                                    class="primary-button"
                                    :disabled="minSaving"
                                >
                                    @lang('delivery_time_slot::app.admin.delivery-time-slot.minimum-required-time.save')
                                </button>
                            </div>
                        </form>
                    </x-admin::form>
                @endif

                {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.list.before') !!}

                <x-admin::datagrid
                    :src="route('admin.timeslot.index')"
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

                                <!-- Delivery Date -->
                                <p class="font-semibold text-gray-800 dark:text-white">@{{ record.delivery_date }}</p>

                                <!-- Day -->
                                <p>@{{ record.delivery_day }}</p>

                                <!-- Slots -->
                                <p>@{{ record.slots }}</p>

                                <!-- Bookings -->
                                <p>@{{ record.booked }}</p>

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
                                        @click="action.index === 'copy' ? openCopy(record) : performAction(action)"
                                    >
                                    </span>
                                </div>
                            </div>
                        </template>
                    </template>
                </x-admin::datagrid>

                {!! view_render_event('bagisto.admin.delivery-time-slot.time-slots.list.after') !!}

                <!-- Copy a day's slots to another date -->
                <x-admin::modal ref="copyModal">
                    <x-slot:header>
                        <p class="text-lg font-bold text-gray-800 dark:text-white">
                            @lang('delivery_time_slot::app.admin.delivery-time-slot.copy.title')
                        </p>
                    </x-slot>

                    <x-slot:content>
                        <x-admin::form.control-group>
                            <x-admin::form.control-group.label>
                                @lang('delivery_time_slot::app.admin.delivery-time-slot.copy.from')
                            </x-admin::form.control-group.label>

                            <p class="text-sm font-semibold text-gray-800 dark:text-white">
                                @{{ copy.label }}
                            </p>

                            <p class="text-xs text-gray-500 dark:text-gray-300">
                                @{{ copy.summary }}
                            </p>
                        </x-admin::form.control-group>

                        <x-admin::form.control-group class="mb-0!">
                            <x-admin::form.control-group.label class="required">
                                @lang('delivery_time_slot::app.admin.delivery-time-slot.copy.to')
                            </x-admin::form.control-group.label>

                            <x-admin::flat-picker.date
                                ::min-date="todayIso"
                                ::allow-input="false"
                            >
                                <input
                                    type="text"
                                    v-model="copy.to_date"
                                    class="w-full rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                                    placeholder="@lang('delivery_time_slot::app.admin.delivery-time-slot.copy.to')"
                                    autocomplete="off"
                                >
                            </x-admin::flat-picker.date>

                            <p
                                v-if="copy.to_date && copy.to_date === copy.from_date"
                                class="mt-1 text-xs italic text-red-600"
                            >
                                @lang('delivery_time_slot::app.admin.delivery-time-slot.copy.same-date')
                            </p>
                        </x-admin::form.control-group>
                    </x-slot>

                    <x-slot:footer>
                        <x-admin::button
                            button-type="button"
                            class="primary-button"
                            :title="trans('delivery_time_slot::app.admin.delivery-time-slot.copy.submit')"
                            ::loading="copying"
                            ::disabled="! canCopy || copying"
                            @click="runCopy"
                        />
                    </x-slot>
                </x-admin::modal>
            </div>
        </script>

        <script type="module">
            app.component('v-time-slots', {
                template: '#v-time-slots-template',

                data() {
                    return {
                        minimumTime: @json($minimumTimeRequired),

                        minSaving: false,

                        copying: false,

                        copy: { from_date: '', to_date: '', label: '', summary: '' },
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

                    canCopy() {
                        return !! this.copy.to_date
                            && this.copy.to_date !== this.copy.from_date;
                    },

                    todayIso() {
                        const now = new Date();

                        const pad = n => String(n).padStart(2, '0');

                        return now.getFullYear() + '-' + pad(now.getMonth() + 1) + '-' + pad(now.getDate());
                    },
                },

                methods: {
                    openCopy(record) {
                        this.copy = {
                            from_date: record.date_key,
                            to_date: '',
                            label: record.delivery_day + ', ' + record.delivery_date,
                            summary: '{{ __('delivery_time_slot::app.admin.delivery-time-slot.copy.summary', ['count' => ':count']) }}'
                                .replace(':count', record.slots),
                        };

                        this.$refs.copyModal.open();
                    },

                    /**
                     * Copy the day's slots to the chosen date and refresh the grid; overlapping windows are skipped.
                     */
                    runCopy() {
                        if (
                            ! this.canCopy
                            || this.copying
                        ) {
                            return;
                        }

                        this.copying = true;

                        this.$axios.post("{{ route('admin.time_slot.copy') }}", {
                            from_date: this.copy.from_date,
                            to_date: this.copy.to_date,
                        })
                            .then(({ data }) => {
                                this.$emitter.emit('add-flash', {
                                    type: data.copied ? 'success' : 'warning',
                                    message: data.message,
                                });

                                this.$refs.copyModal.close();

                                this.$refs.datagrid.get();
                            })
                            .catch(error => {
                                this.$emitter.emit('add-flash', {
                                    type: 'error',
                                    message: error.response?.data?.message,
                                });
                            })
                            .finally(() => {
                                this.copying = false;
                            });
                    },

                    saveMinimumTime(params, { setErrors }) {
                        this.minSaving = true;

                        this.$axios.post("{{ route('admin.time_slot.minimum_time') }}", params)
                            .then(({ data }) => {
                                this.minimumTime = params.minimum_time_required;

                                this.$emitter.emit('add-flash', { type: 'success', message: data.message });
                            })
                            .catch(error => {
                                if (error.response?.status == 422) {
                                    setErrors(error.response.data.errors ?? {});

                                    return;
                                }

                                this.$emitter.emit('add-flash', {
                                    type: 'error',
                                    message: error.response?.data?.message,
                                });
                            })
                            .finally(() => {
                                this.minSaving = false;
                            });
                    },
                },
            });
        </script>
    @endPushOnce
</x-admin::layouts>
