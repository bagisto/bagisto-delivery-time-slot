<?php

namespace Webkul\DeliveryTimeSlot\Helpers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Webkul\DeliveryTimeSlot\Enums\TimeFormatEnum;
use Webkul\DeliveryTimeSlot\Repositories\DeliveryTimeSlotsOrdersRepository;

class TimeSlot
{
    /**
     * The delivery slots of the order being displayed.
     */
    protected Collection $orderSlots;

    /**
     * Create a new helper instance.
     */
    public function __construct(
        protected DeliveryTimeSlotsOrdersRepository $timeSlotOrderRepository,
    ) {
        $this->orderSlots = collect();
    }

    /**
     * Get the delivery slot of an order, formatted for display.
     */
    public function getOrderTimeSlot(int $orderId): Collection
    {
        $timeSlot = $this->timeSlotOrderRepository->findOneByField('order_id', $orderId);

        if (! $timeSlot) {
            return $this->orderSlots;
        }

        $timeFormat = core()->getConfigData('delivery_time_slot.settings.general.time_format') === TimeFormatEnum::TWELVE_HOURS->value
            ? 'h:i A'
            : 'H:i';

        $timeSlot['start_time'] = $timeSlot->start_time ? Carbon::parse($timeSlot->start_time)->format($timeFormat) : null;

        $timeSlot['end_time'] = $timeSlot->end_time ? Carbon::parse($timeSlot->end_time)->format($timeFormat) : null;

        $timeSlot['delivery_date'] = $timeSlot['delivery_date'] ? Carbon::parse($timeSlot['delivery_date'])->format('M d, Y') : null;

        $timeSlot['delivery_day'] = $timeSlot['delivery_day'] ? ucfirst($timeSlot['delivery_day']) : null;

        $this->orderSlots->push([
            'timeOrderSlot' => $timeSlot,
        ]);

        return $this->orderSlots;
    }
}
