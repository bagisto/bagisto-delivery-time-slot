<?php

namespace Webkul\DeliveryTimeSlot\Http\Controllers\Shop\API;

use Carbon\Carbon;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Webkul\Checkout\Facades\Cart;
use Webkul\Customer\Repositories\CustomerRepository;
use Webkul\DeliveryTimeSlot\Cart as DeliveryCart;
use Webkul\DeliveryTimeSlot\Enums\TimeFormatEnum;
use Webkul\DeliveryTimeSlot\Repositories\DeliveryTimeSlotsOrdersRepository;
use Webkul\DeliveryTimeSlot\Repositories\DeliveryTimeSlotsRepository;
use Webkul\Payment\Facades\Payment;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Shop\Http\Controllers\API\OnepageController as BaseOnepageController;

class OnepageController extends BaseOnepageController
{
    /**
     * The message shown when no slot is available, as configured by the admin.
     */
    protected ?string $defaultMessage;

    /**
     * The configured time display format.
     */
    protected ?string $timeFormat;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected CustomerRepository $customerRepository,
        protected DeliveryCart $deliveryCart,
        protected DeliveryTimeSlotsOrdersRepository $deliveryTimeSlotsOrdersRepository,
        protected DeliveryTimeSlotsRepository $timeSlotsRepository,
        protected OrderRepository $orderRepository,
    ) {
        $this->timeFormat = core()->getConfigData('delivery_time_slot.settings.general.time_format');

        $this->defaultMessage = core()->getConfigData('delivery_time_slot.settings.general.time_slot_error_message');
    }

    /**
     * Get the delivery time slots a customer can currently choose from, grouped by date.
     *
     * A slot is offered when it is active and its date is at least `minimum_time_required` days
     * away (read per weekday; the last slot of a weekday wins). The admin picks each slot's date
     * directly, so no weekday filter applies. The window is a count of distinct dates, not of
     * slots: a date holding several windows takes one place, so "Display Total Days" yields that
     * many dates. It is not a calendar range either —
     * dates in a later month are included as long as they are among the next `total_days` dates
     * that actually have slots, and fewer dates are returned when fewer exist. Slots are sorted by
     * date, then start time, because the repository returns them in insertion order.
     */
    public function getDeliveryTimeSlots(): array
    {
        $message = trans('delivery_time_slot::app.shop.checkout.message');

        $totalDays = (int) core()->getConfigData('delivery_time_slot.settings.general.total_days');

        $adminSlots = $this->timeSlotsRepository->findWhere(['status' => 1])->toArray();

        if (empty($adminSlots)) {
            return [
                'SlotsNotAvailable' => true,
                'message' => ! empty($this->defaultMessage) ? $this->defaultMessage : $message,
            ];
        }

        $minByDay = [];

        foreach ($adminSlots as $adminSlot) {
            $minByDay[$adminSlot['delivery_day']] = (int) $adminSlot['minimum_time_required'];
        }

        $validSlots = array_filter($adminSlots, function ($slot) use ($minByDay) {
            $minDate = Carbon::today()->addDays($minByDay[$slot['delivery_day']] ?? 0)->format('Y-m-d');

            return $minDate <= $slot['delivery_date'];
        });

        if (empty($validSlots)) {
            return [
                'SlotsNotAvailable' => true,
                'message' => $message,
            ];
        }

        $dates = array_values(array_unique(array_column($validSlots, 'delivery_date')));

        sort($dates);

        $dates = array_slice($dates, 0, $totalDays);

        $filteredSlots = array_filter($validSlots, fn ($slot) => in_array($slot['delivery_date'], $dates));

        usort($filteredSlots, fn ($a, $b) => [$a['delivery_date'], $a['start_time']] <=> [$b['delivery_date'], $b['start_time']]);

        $bookedCounts = $this->deliveryTimeSlotsOrdersRepository->getBookedCounts(array_column($filteredSlots, 'id'));

        $locale = core()->getCurrentLocale()->code;

        $timezone = config('app.timezone');

        $dateFormatter = new \IntlDateFormatter($locale, \IntlDateFormatter::LONG, \IntlDateFormatter::NONE, $timezone);

        $timeFormatter = new \IntlDateFormatter($locale, \IntlDateFormatter::NONE, \IntlDateFormatter::SHORT, $timezone);

        if ($this->timeFormat !== TimeFormatEnum::TWELVE_HOURS->value) {
            $timeFormatter->setPattern('HH:mm');
        }

        $finalSlots = ['SlotsNotAvailable' => false];

        foreach ($filteredSlots as $slot) {
            $deliveryDate = Carbon::parse($slot['delivery_date']);

            $slot['delivery_day'] = $deliveryDate->copy()->locale($locale)->translatedFormat('l');

            $slot['delivery_date'] = $dateFormatter->format($deliveryDate);

            $slot['start_time'] = $timeFormatter->format(Carbon::parse($slot['start_time']));

            $slot['end_time'] = $timeFormatter->format(Carbon::parse($slot['end_time']));

            $slot['quota'] = $bookedCounts[$slot['id']] ?? 0;

            $finalSlots['slots'][$slot['delivery_day'].'/'.$slot['delivery_date']][] = $slot;
        }

        return $finalSlots;
    }

    /**
     * Return available delivery slots (and the cart's current selection) for the checkout component.
     */
    public function availableSlots(): JsonResponse
    {
        $data = $this->getDeliveryTimeSlots();

        return new JsonResponse([
            'success' => empty($data['SlotsNotAvailable']),
            'message' => $data['message'] ?? null,
            'slots' => $data['slots'] ?? [],
            'selected' => Cart::getCart()?->delivery_time_slots,
        ]);
    }

    /**
     * Save the chosen delivery slot on the cart.
     *
     * The slot must still be on offer (active, inside the date window) and have a place left, so a
     * crafted request or a slot that filled up after the page loaded cannot be booked: a quota of 0
     * is never bookable and a null quota is unlimited.
     */
    public function storeDeliveryTime(): JsonResponse
    {
        $deliveryTimeSlotId = request()->validate([
            'deliverySlotId' => ['required', 'integer'],
        ])['deliverySlotId'];

        $deliveryTimeSlot = $this->timeSlotsRepository->find($deliveryTimeSlotId);

        if (
            Cart::hasError()
            || ! $deliveryTimeSlot
        ) {
            return new JsonResponse([
                'redirect_url' => route('shop.checkout.cart.index'),
            ], Response::HTTP_FORBIDDEN);
        }

        if (! $this->isBookable($deliveryTimeSlot->id)) {
            return new JsonResponse([
                'message' => trans('delivery_time_slot::app.shop.checkout.message'),
            ], Response::HTTP_FORBIDDEN);
        }

        Event::dispatch('delivery_time_slot.cart.save.before', $deliveryTimeSlot);

        if (! $this->deliveryCart->saveDeliveryMethod($deliveryTimeSlot)) {
            return new JsonResponse([
                'redirect_url' => route('shop.checkout.cart.index'),
            ], Response::HTTP_FORBIDDEN);
        }

        Event::dispatch('delivery_time_slot.cart.save.after', $deliveryTimeSlot);

        Cart::collectTotals();

        return new JsonResponse(Payment::getSupportedPaymentMethods());
    }

    /**
     * Whether the slot is on offer right now and still has a place left.
     */
    public function isBookable(int $slotId): bool
    {
        $slot = collect($this->getDeliveryTimeSlots()['slots'] ?? [])
            ->flatten(1)
            ->firstWhere('id', $slotId);

        if (! $slot) {
            return false;
        }

        return is_null($slot['time_delivery_quota'])
            || $slot['quota'] < $slot['time_delivery_quota'];
    }

    /**
     * Whether a delivery slot must be chosen for this cart: the feature is on, the cart ships
     * something (the picker renders only with the shipping step) and slots are available.
     */
    public function isSlotRequired(): bool
    {
        if (
            ! core()->getConfigData('delivery_time_slot.settings.general.enable_time_slot')
            || ! Cart::getCart()?->haveStockableItems()
        ) {
            return false;
        }

        $data = $this->getDeliveryTimeSlots();

        return empty($data['SlotsNotAvailable'])
            && ! empty($data['slots']);
    }

    /**
     * Place the order, refusing it when a delivery slot is required but none was chosen.
     *
     * This is the server side of the mandatory-slot gate; the checkout component only hides the
     * payment step, which a crafted request could skip. The chosen slot is checked again here, as
     * it may have filled up, gone inactive or been deleted since it was saved on the cart, under a
     * lock per slot so two orders placed at once cannot both take its last place.
     */
    public function storeOrder(): JsonResource|JsonResponse
    {
        if (! $this->isSlotRequired()) {
            return parent::storeOrder();
        }

        $slotId = Cart::getCart()->delivery_time_slots;

        if (empty($slotId)) {
            return new JsonResponse([
                'message' => trans('delivery_time_slot::app.shop.checkout.select-slot'),
            ], Response::HTTP_FORBIDDEN);
        }

        try {
            return Cache::lock('delivery_time_slot.book.'.$slotId, 30)->block(10, function () use ($slotId) {
                if (! $this->isBookable((int) $slotId)) {
                    return new JsonResponse([
                        'message' => trans('delivery_time_slot::app.shop.checkout.message'),
                    ], Response::HTTP_FORBIDDEN);
                }

                return parent::storeOrder();
            });
        } catch (LockTimeoutException) {
            return new JsonResponse([
                'message' => trans('delivery_time_slot::app.shop.checkout.message'),
            ], Response::HTTP_CONFLICT);
        }
    }
}
