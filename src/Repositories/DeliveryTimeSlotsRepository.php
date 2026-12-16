<?php

namespace Webkul\DeliveryTimeSlot\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\DeliveryTimeSlot\Contracts\DeliveryTimeSlots;
use Webkul\DeliveryTimeSlot\Enums\TimeFormatEnum;

class DeliveryTimeSlotsRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return DeliveryTimeSlots::class;
    }

    /**
     * Whether a delivery date is active — any of its slots is — or null when it has no slots.
     */
    public function getDayStatus(string $date): ?bool
    {
        $statuses = $this->model->newQuery()
            ->where('delivery_date', $date)
            ->pluck('status');

        return $statuses->isEmpty() ? null : $statuses->contains(true);
    }

    /**
     * Get the ids of every slot on the given delivery dates.
     */
    public function getIdsByDates(array $dates): array
    {
        return $this->model->newQuery()
            ->whereIn('delivery_date', $dates)
            ->pluck('id')
            ->all();
    }

    /**
     * Get the minimum number of days required before a delivery date, or null when no slot exists.
     *
     * The value is stored on every slot row but behaves as a single global setting, so any row
     * carries it.
     */
    public function getMinimumTimeRequired(): ?int
    {
        $minimumTime = $this->model->newQuery()->value('minimum_time_required');

        return is_null($minimumTime) ? null : (int) $minimumTime;
    }

    /**
     * Write the minimum number of days required before a delivery date to every slot.
     */
    public function updateMinimumTimeRequired(int $days): int
    {
        return $this->model->newQuery()->update([
            'minimum_time_required' => $days,
        ]);
    }

    /**
     * Find a slot on the given date whose time window overlaps the given one.
     */
    public function findOverlapping(string $date, string $startTime, string $endTime, ?int $exceptId = null): ?DeliveryTimeSlots
    {
        return $this->model->newQuery()
            ->where('delivery_date', $date)
            ->when($exceptId, fn ($query) => $query->where('id', '!=', $exceptId))
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->first();
    }

    /**
     * Whether any of the given slots has a delivery date in the past.
     */
    public function hasPastSlots(array $ids): bool
    {
        return $this->model->newQuery()
            ->whereIn('id', array_filter($ids))
            ->where('delivery_date', '<', now()->format('Y-m-d'))
            ->exists();
    }

    /**
     * Get the options of the "Display Time Format" configuration field.
     */
    public function dateFormat(): array
    {
        return TimeFormatEnum::options();
    }
}
