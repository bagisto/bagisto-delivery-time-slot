<?php

namespace Webkul\DeliveryTimeSlot\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\DeliveryTimeSlot\Contracts\DeliveryTimeSlotsOrders;

class DeliveryTimeSlotsOrdersRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return DeliveryTimeSlotsOrders::class;
    }

    /**
     * Get the number of orders booked against each of the given slots, keyed by slot id.
     *
     * Slots without bookings are absent from the result.
     */
    public function getBookedCounts(array $slotIds): array
    {
        $slotIds = array_filter($slotIds);

        if (empty($slotIds)) {
            return [];
        }

        return $this->model->newQuery()
            ->selectRaw('time_slot_id, COUNT(*) as aggregate')
            ->whereIn('time_slot_id', $slotIds)
            ->groupBy('time_slot_id')
            ->pluck('aggregate', 'time_slot_id')
            ->map(fn ($count) => (int) $count)
            ->all();
    }

    /**
     * Count the orders booked against any of the given slots.
     */
    public function countBooked(array $slotIds): int
    {
        return $this->model->newQuery()
            ->whereIn('time_slot_id', array_filter($slotIds))
            ->count();
    }
}
