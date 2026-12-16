<x-admin::layouts>
    <x-slot:title>
        @lang('delivery_time_slot::app.admin.zipcode.index.title')
    </x-slot>

    {!! view_render_event('bagisto.admin.delivery-time-slot.zipcodes.create.before') !!}

    <v-zip-codes>
        <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
            <p class="py-3 text-xl font-bold text-gray-800 dark:text-white">
                @lang('delivery_time_slot::app.admin.zipcode.index.title')
            </p>

            @if (bouncer()->hasPermission('delivery_time_slot.zipcodes.create'))
                <div class="primary-button">
                    @lang('delivery_time_slot::app.admin.zipcode.index.create-btn')
                </div>
            @endif
        </div>

        <x-admin::shimmer.datagrid />
    </v-zip-codes>

    {!! view_render_event('bagisto.admin.delivery-time-slot.zipcodes.create.after') !!}

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-zip-codes-template"
        >
            <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
                <p class="py-3 text-xl font-bold text-gray-800 dark:text-white">
                    @lang('delivery_time_slot::app.admin.zipcode.index.title')
                </p>

                @if (bouncer()->hasPermission('delivery_time_slot.zipcodes.create'))
                    <button
                        type="button"
                        class="primary-button"
                        @click="openCreateModal"
                    >
                        @lang('delivery_time_slot::app.admin.zipcode.index.create-btn')
                    </button>
                @endif
            </div>

            {!! view_render_event('bagisto.admin.delivery-time-slot.zipcodes.list.before') !!}

            <x-admin::datagrid
                :src="route('admin.delivery_time_slot.zipcodes.index')"
                ref="datagrid"
                :shimmer-columns="4"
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
                            :columns="4"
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

                            <!-- ID -->
                            <p>@{{ record.id }}</p>

                            <!-- Zip From -->
                            <p class="wrap-break-word">@{{ record.zip_from }}</p>

                            <!-- Zip To -->
                            <p class="wrap-break-word">@{{ record.zip_to }}</p>

                            <!-- Status -->
                            <p
                                v-if="Number(record.status)"
                                class="label-active"
                            >
                                @lang('delivery_time_slot::app.admin.zipcode.index.datagrid.status.options.active')
                            </p>

                            <p
                                v-else
                                class="label-info"
                            >
                                @lang('delivery_time_slot::app.admin.zipcode.index.datagrid.status.options.inactive')
                            </p>

                            <!-- Actions -->
                            <div
                                v-if="available.actions.length"
                                class="flex justify-end"
                            >
                                @if (bouncer()->hasPermission('delivery_time_slot.zipcodes.edit'))
                                    <a @click="openEditModal(record)">
                                        <span
                                            :class="record.actions.find(action => action.index === 'edit')?.icon"
                                            class="cursor-pointer rounded-md p-1.5 text-2xl transition-all hover:bg-gray-200 dark:hover:bg-gray-800 max-sm:place-self-center"
                                            :title="record.actions.find(action => action.index === 'edit')?.title"
                                        >
                                        </span>
                                    </a>
                                @endif

                                @if (bouncer()->hasPermission('delivery_time_slot.zipcodes.delete'))
                                    <a @click="performAction(record.actions.find(action => action.index === 'delete'))">
                                        <span
                                            :class="record.actions.find(action => action.index === 'delete')?.icon"
                                            class="cursor-pointer rounded-md p-1.5 text-2xl transition-all hover:bg-gray-200 dark:hover:bg-gray-800 max-sm:place-self-center"
                                            :title="record.actions.find(action => action.index === 'delete')?.title"
                                        >
                                        </span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </template>
                </template>
            </x-admin::datagrid>

            {!! view_render_event('bagisto.admin.delivery-time-slot.zipcodes.list.after') !!}

            <!-- Create / Edit Modal -->
            <x-admin::form
                v-slot="{ meta, errors, handleSubmit }"
                as="div"
                ref="modalForm"
            >
                <form
                    @submit="handleSubmit($event, updateOrCreate)"
                    ref="zipCodeForm"
                >
                    <x-admin::modal ref="zipCodeModal">
                        <x-slot:header>
                            <p class="text-lg font-bold text-gray-800 dark:text-white">
                                <span v-if="isEditing">
                                    @lang('delivery_time_slot::app.admin.zipcode.edit.title')
                                </span>

                                <span v-else>
                                    @lang('delivery_time_slot::app.admin.zipcode.create.title')
                                </span>
                            </p>
                        </x-slot>

                        <x-slot:content>
                            <x-admin::form.control-group.control
                                type="hidden"
                                name="id"
                            />

                            <!-- Zip From -->
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('delivery_time_slot::app.admin.zipcode.create.zip-from')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    id="zip_from"
                                    name="zip_from"
                                    rules="required|numeric"
                                    :label="trans('delivery_time_slot::app.admin.zipcode.create.zip-from')"
                                    :placeholder="trans('delivery_time_slot::app.admin.zipcode.create.zip-from')"
                                />

                                <x-admin::form.control-group.error control-name="zip_from" />
                            </x-admin::form.control-group>

                            <!-- Zip To -->
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label class="required">
                                    @lang('delivery_time_slot::app.admin.zipcode.create.zip-to')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="text"
                                    id="zip_to"
                                    name="zip_to"
                                    rules="required|numeric"
                                    :label="trans('delivery_time_slot::app.admin.zipcode.create.zip-to')"
                                    :placeholder="trans('delivery_time_slot::app.admin.zipcode.create.zip-to')"
                                />

                                <x-admin::form.control-group.error control-name="zip_to" />
                            </x-admin::form.control-group>

                            <!-- Status -->
                            <x-admin::form.control-group class="mb-0!">
                                <x-admin::form.control-group.label class="required">
                                    @lang('delivery_time_slot::app.admin.zipcode.create.status.title')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="select"
                                    id="status"
                                    name="status"
                                    rules="required"
                                    value="1"
                                    :label="trans('delivery_time_slot::app.admin.zipcode.create.status.title')"
                                >
                                    <option value="1">
                                        @lang('delivery_time_slot::app.admin.zipcode.create.status.options.active')
                                    </option>

                                    <option value="0">
                                        @lang('delivery_time_slot::app.admin.zipcode.create.status.options.inactive')
                                    </option>
                                </x-admin::form.control-group.control>

                                <x-admin::form.control-group.error control-name="status" />
                            </x-admin::form.control-group>
                        </x-slot>

                        <x-slot:footer>
                            <x-admin::button
                                button-type="submit"
                                class="primary-button"
                                :title="trans('delivery_time_slot::app.admin.zipcode.create.save-btn')"
                                ::loading="isLoading"
                                ::disabled="isLoading"
                            />
                        </x-slot>
                    </x-admin::modal>
                </form>
            </x-admin::form>
        </script>

        <script type="module">
            app.component('v-zip-codes', {
                template: '#v-zip-codes-template',

                data() {
                    return {
                        isEditing: false,

                        isLoading: false,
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
                    openCreateModal() {
                        this.isEditing = false;

                        this.$refs.modalForm.resetForm();

                        this.$refs.modalForm.setValues({ id: '', zip_from: '', zip_to: '', status: '1' });

                        this.$refs.zipCodeModal.open();
                    },

                    openEditModal(record) {
                        this.isEditing = true;

                        this.$refs.modalForm.setValues({
                            id: record.id,
                            zip_from: record.zip_from,
                            zip_to: record.zip_to,
                            status: String(Number(record.status)),
                        });

                        this.$refs.zipCodeModal.open();
                    },

                    updateOrCreate(params, { resetForm, setErrors }) {
                        this.isLoading = true;

                        const formData = new FormData(this.$refs.zipCodeForm);

                        if (params.id) {
                            formData.append('_method', 'put');
                        }

                        this.$axios.post(
                            params.id
                                ? "{{ route('admin.delivery_time_slot.zipcodes.update') }}"
                                : "{{ route('admin.delivery_time_slot.zipcodes.store') }}",
                            formData
                        )
                            .then(response => {
                                this.$refs.zipCodeModal.close();

                                this.$refs.datagrid.get();

                                this.$emitter.emit('add-flash', { type: 'success', message: response.data.message });

                                resetForm();
                            })
                            .catch(error => {
                                if (error.response?.status == 422) {
                                    setErrors(error.response.data.errors);

                                    return;
                                }

                                this.$emitter.emit('add-flash', {
                                    type: 'error',
                                    message: error.response?.data?.message,
                                });
                            })
                            .finally(() => {
                                this.isLoading = false;
                            });
                    },
                },
            });
        </script>
    @endPushOnce
</x-admin::layouts>
