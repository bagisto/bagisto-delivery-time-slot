{!! view_render_event('bagisto.shop.checkout.onepage.delivery.before') !!}

<v-available-delivery-slots />

{!! view_render_event('bagisto.shop.checkout.onepage.delivery.after') !!}

@pushOnce('scripts')
    <script type="text/x-template" id="v-available-delivery-slots-template">
        <div class="mb-7 mt-7 w-full min-w-0 max-md:mb-0">
            <!-- Heading -->
            <h2 class="mb-2 flex items-center gap-2 text-lg font-semibold text-gray-900 max-sm:text-base">
                <i class="icon-truck text-2xl text-navyBlue max-sm:text-lg"></i>
                @lang('delivery_time_slot::app.shop.product.delivery.delivery-slot-check')
            </h2>

            <!-- Zipcode Input + Button -->
            <div class="mb-6 flex w-full min-w-0 flex-wrap items-end gap-3 max-sm:mb-4 max-sm:gap-2">
                <div class="max-sm:w-full">
                    <label for="zipcode" class="mb-1 block text-sm font-medium text-gray-700 max-sm:text-xs">
                        @lang('delivery_time_slot::app.shop.product.delivery.enter-zipcode')
                    </label>

                    <input
                        id="zipcode"
                        type="text"
                        v-model.trim="zipcode"
                        maxlength="10"
                        placeholder="@lang('delivery_time_slot::app.shop.product.delivery.zipcode-placeholder')"
                        @keydown.enter.prevent="fetchSlots"
                        class="w-60 rounded-lg border border-gray-300 px-3 py-2 shadow-xs focus:outline-hidden focus:ring-2 focus:ring-navyBlue max-sm:w-full max-sm:text-sm"
                    >
                </div>

                <button
                    type="button"
                    @click="fetchSlots"
                    :disabled="loading"
                    class="flex cursor-pointer items-center gap-2 rounded-lg bg-navyBlue px-5 py-2.5 text-white shadow-xs transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50 max-sm:w-full max-sm:justify-center max-sm:py-2 max-sm:text-sm"
                >
                    <span v-if="loading" class="flex items-center gap-2">
                        <span class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
                        @lang('delivery_time_slot::app.shop.product.delivery.checking')
                    </span>

                    <span v-else class="flex items-center gap-1.5">
                        <i class="icon-search"></i>
                        @lang('delivery_time_slot::app.shop.product.delivery.check-availability')
                    </span>
                </button>
            </div>

            <!-- Loader -->
            <div v-if="loading" class="flex items-center gap-2 text-gray-500 max-sm:text-sm">
                <span class="h-5 w-5 animate-spin rounded-full border-2 border-gray-300 border-t-navyBlue"></span>
                <span>@lang('delivery_time_slot::app.shop.product.delivery.loading-slots')</span>
            </div>

            <!-- Results -->
            <template v-else-if="zipcodeChecked">
                <div v-if="available && hasSlots" class="flex w-full min-w-0 flex-col gap-5 max-sm:gap-4">
                    <h3 class="text-lg font-medium text-gray-800 max-sm:text-sm">
                        @lang('delivery_time_slot::app.shop.product.delivery.available-slots')
                    </h3>

                    <div v-for="(daySlots, date) in slots" :key="date" class="w-full min-w-0">
                        <h4 class="mb-2.5 flex items-center gap-2 text-base font-semibold text-gray-800 max-sm:text-sm">
                            <span class="icon-calendar text-navyBlue"></span>
                            @{{ formatDate(date) }}
                        </h4>

                        <div class="flex w-full min-w-0 flex-wrap gap-3 max-sm:grid max-sm:grid-cols-2 max-sm:gap-2">
                            <div
                                v-for="slot in daySlots"
                                :key="slot.id"
                                class="flex min-w-[140px] flex-col gap-1.5 rounded-xl border border-zinc-200 p-3 transition-all max-sm:w-full max-sm:min-w-0 max-sm:gap-1 max-sm:p-2.5"
                                :class="isFull(slot) ? 'bg-zinc-100 opacity-60' : 'hover:border-navyBlue hover:shadow-xs'"
                            >
                                <span class="flex items-center gap-1.5 text-sm font-semibold text-gray-800 max-sm:gap-1 max-sm:text-xs">
                                    <span class="icon-calendar text-navyBlue"></span>
                                    @{{ slot.start_time }} - @{{ slot.end_time }}
                                </span>

                                <span
                                    class="w-max rounded-full px-2 py-0.5 text-xs font-medium max-sm:text-[11px]"
                                    :class="isFull(slot) ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-700'"
                                >
                                    <template v-if="isFull(slot)">@lang('delivery_time_slot::app.shop.checkout.full')</template>
                                    <template v-else>@{{ remaining(slot) }} @lang('delivery_time_slot::app.shop.checkout.slots-left')</template>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- No Slots -->
                <div v-else class="mt-4 flex flex-col items-center gap-2 text-center font-medium text-red-500 max-sm:text-sm">
                    <i class="icon-error text-2xl max-sm:text-xl"></i>
                    <span>@lang('delivery_time_slot::app.shop.product.delivery.no-slots')</span>
                </div>
            </template>
        </div>
    </script>

    <script type="module">
        app.component('v-available-delivery-slots', {
            template: '#v-available-delivery-slots-template',

            data() {
                return {
                    zipcode: '',
                    zipcodeChecked: false,
                    slots: {},
                    available: false,
                    loading: false,
                };
            },

            computed: {
                hasSlots() {
                    return Object.keys(this.slots).length > 0;
                },
            },

            methods: {
                fetchSlots() {
                    if (! this.zipcode) {
                        this.resetSlots();

                        return;
                    }

                    this.loading = true;
                    this.zipcodeChecked = true;

                    this.$axios.get("{{ route('shop.delivery_time_slot.zipcode.check') }}", {
                        params: { zipcode: this.zipcode }
                    })
                    .then(({ data }) => {
                        this.slots = data.slots || {};
                        this.available = data.success;
                    })
                    .catch(() => {
                        this.slots = {};
                        this.available = false;
                    })
                    .finally(() => {
                        this.loading = false;
                    });
                },

                resetSlots() {
                    this.slots = {};
                    this.available = false;
                    this.zipcodeChecked = true;
                },

                formatDate(date) {
                    return date.replace('/', ', ');
                },

                isFull(slot) {
                    return slot.time_delivery_quota !== null
                        && slot.quota >= slot.time_delivery_quota;
                },

                remaining(slot) {
                    if (slot.time_delivery_quota === null) {
                        return '∞';
                    }

                    return Math.max(slot.time_delivery_quota - slot.quota, 0);
                },
            },
        });
    </script>
@endPushOnce
