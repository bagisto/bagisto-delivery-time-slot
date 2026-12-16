{!! view_render_event('bagisto.shop.checkout.onepage.delivery_time_slot.before') !!}

<v-delivery-time-slots></v-delivery-time-slots>

{!! view_render_event('bagisto.shop.checkout.onepage.delivery_time_slot.after') !!}

@pushOnce('scripts')
    <script type="text/x-template" id="v-delivery-time-slots-template">
        @if (core()->getConfigData('delivery_time_slot.settings.general.enable_time_slot'))
            <div class="mt-7 w-full min-w-0 max-md:mt-4">
                <div class="flex items-center gap-2">
                    <span class="icon-calendar text-2xl text-navyBlue"></span>

                    <h2 class="text-2xl font-medium max-sm:text-xl">
                        @lang('delivery_time_slot::app.shop.delivery-time-slot.title')
                    </h2>
                </div>

                <!-- Loading -->
                <div v-if="loading" class="mt-4 flex items-center gap-2 text-gray-500">
                    <span class="h-5 w-5 animate-spin rounded-full border-2 border-gray-300 border-t-navyBlue"></span>

                    <span>@lang('delivery_time_slot::app.shop.product.delivery.loading-slots')</span>
                </div>

                <!-- No slots at all -->
                <div v-else-if="! available" class="mt-4 flex items-start gap-2 rounded-lg bg-red-50 p-3 text-sm text-red-600">
                    <span class="icon-error text-lg"></span>

                    <span>@{{ message }}</span>
                </div>

                <div v-else class="mt-4 flex w-full min-w-0 flex-col gap-4">
                    <!-- Prompt shown until a slot is chosen -->
                    <p v-if="slotRequired && ! selectedSlot" class="text-xs italic text-red-600">
                        @lang('delivery_time_slot::app.shop.checkout.select-slot')
                    </p>

                    <!-- Dates: one scrollable row, however many there are -->
                    <div class="flex w-full min-w-0 flex-col gap-2">
                        <span class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            @lang('delivery_time_slot::app.shop.checkout.choose-date')
                        </span>

                        <div class="dts-date-row flex w-full min-w-0 max-w-full snap-x scroll-smooth gap-2 overflow-x-auto overscroll-x-contain max-sm:gap-1.5">
                            <button
                                v-for="date in dates"
                                :key="date.key"
                                type="button"
                                data-dts="date-pill"
                                :data-dts-active="activeDate === date.key"
                                class="flex min-w-[76px] shrink-0 snap-start select-none flex-col items-center gap-0.5 rounded-xl border px-3 py-2 transition-all max-sm:min-w-[64px] max-sm:px-2"
                                :class="activeDate === date.key
                                    ? 'border-navyBlue bg-blue-50 ring-1 ring-navyBlue'
                                    : 'border-zinc-200 hover:border-navyBlue'"
                                @click="activeDate = date.key"
                            >
                                <span class="flex items-center gap-1 text-xs text-gray-500">
                                    @{{ date.weekday }}

                                    <!-- the date currently holding the chosen slot -->
                                    <span v-if="date.key === selectedDateKey" class="font-bold text-green-700">&check;</span>
                                </span>

                                <span class="text-base font-semibold text-gray-800">@{{ date.day }}</span>

                                <span class="text-[10px] uppercase text-gray-400">@{{ date.month }}</span>
                            </button>
                        </div>
                    </div>

                    <!-- Times for the chosen date only -->
                    <div class="flex w-full min-w-0 flex-col gap-2">
                        <span class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            @lang('delivery_time_slot::app.shop.checkout.choose-time')
                        </span>

                        <div v-if="activeSlots.length" class="flex w-full min-w-0 flex-wrap gap-2 max-sm:grid max-sm:grid-cols-2">
                            <button
                                v-for="slot in activeSlots"
                                :key="slot.id"
                                type="button"
                                data-dts="time-option"
                                :data-dts-full="isFull(slot)"
                                :data-dts-selected="selectedSlot === slot.id"
                                class="flex min-w-0 select-none flex-col items-start gap-0.5 rounded-xl border px-3 py-2 transition-all max-sm:w-full"
                                :class="[
                                    isFull(slot)
                                        ? 'cursor-not-allowed border-zinc-200 bg-zinc-100 opacity-60'
                                        : 'cursor-pointer border-zinc-200 hover:border-navyBlue hover:shadow-xs',
                                    selectedSlot === slot.id ? 'border-navyBlue! bg-blue-50 ring-1 ring-navyBlue' : '',
                                ]"
                                @click="selectSlot(slot)"
                            >
                                <span class="text-sm font-semibold text-gray-800">
                                    @{{ slot.start_time }} - @{{ slot.end_time }}
                                </span>

                                <span
                                    class="text-[11px] font-medium"
                                    :class="isFull(slot) ? 'text-red-600' : 'text-green-700'"
                                >
                                    <template v-if="isFull(slot)">@lang('delivery_time_slot::app.shop.checkout.full')</template>

                                    <template v-else>@{{ remaining(slot) }} @lang('delivery_time_slot::app.shop.checkout.slots-left')</template>
                                </span>
                            </button>
                        </div>

                        <p v-else class="text-sm text-gray-500">
                            @lang('delivery_time_slot::app.shop.checkout.no-times')
                        </p>
                    </div>

                    <!-- Confirmation -->
                    <div v-if="selectedLabel && activeDate === selectedDateKey" class="flex flex-wrap items-start gap-2 text-sm font-medium text-green-700">
                        <span class="font-bold">&check;</span>

                        <span>@lang('delivery_time_slot::app.shop.checkout.selected') @{{ selectedLabel }}</span>
                    </div>
                </div>
            </div>
        @endif
    </script>

    <script type="module">
        app.component('v-delivery-time-slots', {
            template: '#v-delivery-time-slots-template',

            data() {
                return {
                    slots: {},
                    message: '',
                    available: false,
                    loading: true,
                    saving: false,
                    activeDate: null,
                    selectedSlot: null,
                    selectedLabel: '',
                    locale: '{{ str_replace('_', '-', app()->getLocale()) }}',
                    enabled: @json((bool) core()->getConfigData('delivery_time_slot.settings.general.enable_time_slot')),
                };
            },

            computed: {
                hasSlots() {
                    return Object.keys(this.slots).length > 0;
                },

                slotRequired() {
                    return this.enabled && this.available && this.hasSlots;
                },

                /**
                 * One entry per delivery date, split into the parts the pill renders.
                 * Keys arrive as "Weekday/Long date" from the API.
                 */
                dates() {
                    return Object.keys(this.slots).map(key => {
                        const first = this.slots[key][0] ?? {};

                        const parsed = this.parseDate(first.delivery_date);

                        return {
                            key,
                            weekday: (key.split('/')[0] || '').slice(0, 3),
                            day: parsed.day,
                            month: parsed.month,
                        };
                    });
                },

                activeSlots() {
                    return this.slots[this.activeDate] ?? [];
                },

                /**
                 * The date group holding the currently selected slot. Derived rather than stored so
                 * it cannot drift out of step with `selectedSlot`.
                 */
                selectedDateKey() {
                    if (! this.selectedSlot) {
                        return null;
                    }

                    return Object.keys(this.slots).find(key =>
                        this.slots[key].some(slot => slot.id === this.selectedSlot)
                    ) ?? null;
                },
            },

            mounted() {
                this.fetchSlots();

                this.$watch(() => this.$parent?.currentStep, () => this.enforceGate());

                this.$watch(() => this.$parent?.paymentMethods, () => this.enforceGate());
            },

            methods: {
                fetchSlots() {
                    this.loading = true;

                    this.$axios.get("{{ route('shop.checkout.onepage.delivery_time_slot.available') }}")
                        .then(({ data }) => {
                            this.slots        = data.slots || {};
                            this.available    = data.success;
                            this.message      = data.message || '';
                            this.selectedSlot = data.selected ?? null;

                            this.syncActiveDate();

                            this.enforceGate();
                        })
                        .catch(() => {
                            this.available = false;
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                },

                /**
                 * Open on the date holding the current selection, otherwise the first one.
                 */
                syncActiveDate() {
                    const keys = Object.keys(this.slots);

                    if (! keys.length) {
                        this.activeDate = null;

                        return;
                    }

                    const owning = keys.find(key =>
                        this.slots[key].some(slot => slot.id === this.selectedSlot)
                    );

                    this.activeDate = owning ?? keys[0];

                    if (owning) {
                        const slot = this.slots[owning].find(s => s.id === this.selectedSlot);

                        this.selectedLabel = this.labelFor(slot, owning);
                    }
                },

                /**
                 * The API sends an already-localised date string, so pull the day number out of it
                 * rather than re-parsing a format that varies by locale.
                 */
                parseDate(value) {
                    const text = String(value ?? '');

                    const day = (text.match(/\d+/) || [''])[0];

                    const month = text
                        .replace(/[\d,]/g, ' ')
                        .trim()
                        .split(/\s+/)[0] || '';

                    return { day, month: month.slice(0, 3) };
                },

                labelFor(slot, dateKey) {
                    if (! slot) {
                        return '';
                    }

                    return (dateKey || '').replace('/', ', ')
                        + ' · ' + slot.start_time + ' - ' + slot.end_time;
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

                enforceGate() {
                    if (
                        ! this.slotRequired
                        || this.selectedSlot
                        || ! this.$parent
                    ) {
                        return;
                    }

                    if (
                        ['payment', 'review'].includes(this.$parent.currentStep)
                        && this.$parent.paymentMethods
                    ) {
                        this.$parent.currentStep = 'shipping';
                    }
                },

                selectSlot(slot) {
                    if (
                        this.isFull(slot)
                        || this.saving
                    ) {
                        return;
                    }

                    this.saving = true;

                    this.$axios.post("{{ route('shop.checkout.onepage.delivery_time_slot.store') }}", {
                        deliverySlotId: slot.id,
                    })
                    .then(() => {
                        this.selectedSlot  = slot.id;
                        this.selectedLabel = this.labelFor(slot, this.activeDate);

                        if (
                            this.slotRequired
                            && this.$parent
                            && this.$parent.paymentMethods
                        ) {
                            this.$parent.currentStep = 'payment';
                        }
                    })
                    .catch(() => {
                        this.selectedSlot  = null;
                        this.selectedLabel = '';

                        this.fetchSlots();
                    })
                    .finally(() => {
                        this.saving = false;
                    });
                },
            },
        });
    </script>
@endPushOnce
