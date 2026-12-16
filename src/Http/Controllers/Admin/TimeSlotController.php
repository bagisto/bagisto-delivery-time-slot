<?php

namespace Webkul\DeliveryTimeSlot\Http\Controllers\Admin;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Webkul\DeliveryTimeSlot\Contracts\DeliveryTimeSlots as DeliveryTimeSlotsContract;
use Webkul\DeliveryTimeSlot\DataGrids\Admin\DaySlotDataGrid;
use Webkul\DeliveryTimeSlot\DataGrids\Admin\DeliveryOrdersDataGrid;
use Webkul\DeliveryTimeSlot\DataGrids\Admin\TimeSlotDataGrid;
use Webkul\DeliveryTimeSlot\Http\Controllers\Controller;
use Webkul\DeliveryTimeSlot\Http\Requests\CopySlotsRequest;
use Webkul\DeliveryTimeSlot\Http\Requests\DeliveryTimeSlotRequest;
use Webkul\DeliveryTimeSlot\Http\Requests\SlotRequest;
use Webkul\DeliveryTimeSlot\Repositories\DeliveryTimeSlotsOrdersRepository;
use Webkul\DeliveryTimeSlot\Repositories\DeliveryTimeSlotsRepository;

class TimeSlotController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected DeliveryTimeSlotsOrdersRepository $timeslotOrderRepository,
        protected DeliveryTimeSlotsRepository $timeSlotsRepository,
    ) {}

    /**
     * Display the delivery dates that have slots, one datagrid row per date.
     */
    public function index(): JsonResponse|View
    {
        if (request()->ajax()) {
            return datagrid(TimeSlotDataGrid::class)->process();
        }

        return view('delivery_time_slot::admin.time-slots.index')->with([
            'minimumTimeRequired' => $this->currentMinimumTime(),
        ]);
    }

    /**
     * Display the form that starts a new delivery day.
     */
    public function create(): View
    {
        return view('delivery_time_slot::admin.time-slots.create');
    }

    /**
     * Save a delivery day and open it so its slots can be added.
     *
     * A day is not stored on its own — it exists through its slots — so the status is applied to
     * any slots the date already has, and otherwise carried to the day page as the default for the
     * slots added there.
     */
    public function storeDay(): RedirectResponse
    {
        $data = request()->validate([
            'delivery_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'status' => ['nullable', 'boolean'],
        ], [
            'delivery_date.after_or_equal' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.past-date'),
        ]);

        $status = (bool) ($data['status'] ?? false);

        $this->applyStatus($this->timeSlotsRepository->getIdsByDates([$data['delivery_date']]), $status);

        session()->flash('success', trans('delivery_time_slot::app.admin.delivery-time-slot.day-saved'));

        return redirect()
            ->route('admin.time_slot.edit', $data['delivery_date'])
            ->with('slot_status', (int) $status);
    }

    /**
     * Display one delivery date: its status and every slot on it, where slots are added, edited
     * and removed.
     *
     * The day is active when any of its slots is. A date without slots takes the status chosen
     * when it was created, defaulting to active.
     */
    public function edit(string $date): JsonResponse|View
    {
        $date = $this->resolveDate($date)->format('Y-m-d');

        if (request()->ajax()) {
            return datagrid(DaySlotDataGrid::class)->setDeliveryDate($date)->process();
        }

        $status = $this->timeSlotsRepository->getDayStatus($date) ?? (bool) session('slot_status', 1);

        return view('delivery_time_slot::admin.time-slots.edit', compact('date', 'status'));
    }

    /**
     * Move the day to the submitted date when it changed, then apply its status to every slot on it.
     */
    public function updateDay(string $date): RedirectResponse
    {
        $date = $this->resolveDate($date)->format('Y-m-d');

        $ids = $this->timeSlotsRepository->getIdsByDates([$date]);

        if ($this->timeSlotsRepository->hasPastSlots($ids)) {
            session()->flash('error', trans('delivery_time_slot::app.admin.delivery-time-slot.errors.past-edit'));

            return redirect()->route('admin.time_slot.edit', $date);
        }

        $newDate = request()->validate([
            'delivery_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'status' => ['nullable', 'boolean'],
        ], [
            'delivery_date.after_or_equal' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.past-date'),
        ])['delivery_date'];

        $status = request()->boolean('status');

        if ($newDate !== $date) {
            if ($error = $this->dateChangeError($ids, $newDate)) {
                return redirect()
                    ->route('admin.time_slot.edit', $date)
                    ->withInput()
                    ->withErrors(['delivery_date' => $error]);
            }

            $this->moveSlots($ids, $newDate);

            $date = $newDate;
        }

        $count = $this->applyStatus($ids, $status);

        session()->flash('success', trans('delivery_time_slot::app.admin.delivery-time-slot.status-updated', ['count' => $count]));

        return redirect()
            ->route('admin.time_slot.edit', $date)
            ->with('slot_status', (int) $status);
    }

    /**
     * Save the submitted slot rows in bulk.
     *
     * Legacy endpoint kept for existing integrations; the slot page saves each row on its own
     * through `storeSlot()`.
     */
    public function store(DeliveryTimeSlotRequest $request): RedirectResponse
    {
        $data = $request->only([
            'id',
            'delivery_date',
            'delivery_day',
            'start_time',
            'end_time',
            'time_delivery_quota',
            'status',
            'minimum_time_required',
        ]);

        $slots = [];

        foreach ($data['delivery_date'] as $index => $date) {
            $slot = $date.$data['start_time'][$index];

            $startTime = rescue(fn () => Carbon::parse($data['start_time'][$index]), null, false);

            $endTime = rescue(fn () => Carbon::parse($data['end_time'][$index]), null, false);

            if (
                $startTime
                && $endTime
                && $endTime->lessThanOrEqualTo($startTime)
            ) {
                session()->flash('error', trans('delivery_time_slot::app.admin.delivery-time-slot.end-time-exception'));

                return redirect()->back();
            }

            if (in_array($slot, $slots)) {
                session()->flash('error', trans('delivery_time_slot::app.admin.delivery-time-slot.errors.start-time-error'));

                return redirect()->back();
            }

            $slots[] = $slot;
        }

        if ($this->validateSlotsTime($data)) {
            session()->flash('error', trans('delivery_time_slot::app.admin.delivery-time-slot.errors.already-created'));

            return redirect()->back();
        }

        $previousData = $this->timeSlotsRepository->findWhere([
            'status' => 1,
        ]);

        foreach ($previousData as $value) {
            foreach ($data['id'] as $index => $id) {
                if (
                    $value['id'] !== (int) $id
                    && $value['delivery_date'] == $data['delivery_date'][$index]
                    && $value['start_time'] <= $data['start_time'][$index]
                    && $value['end_time'] >= $data['end_time'][$index]
                ) {
                    session()->flash('error', trans('delivery_time_slot::app.admin.delivery-time-slot.errors.already-created'));

                    return redirect()->back();
                }
            }
        }

        foreach ($data['id'] as $existingValue => $id) {
            if (! $this->timeSlotsRepository->find($id)) {
                continue;
            }

            $this->timeSlotsRepository->update([
                'delivery_date' => $data['delivery_date'][$existingValue],
                'delivery_day' => $data['delivery_day'][$existingValue],
                'start_time' => $data['start_time'][$existingValue],
                'end_time' => $data['end_time'][$existingValue],
                'time_delivery_quota' => $data['time_delivery_quota'][$existingValue],
                'status' => $data['status'][$existingValue],
                'minimum_time_required' => $data['minimum_time_required'] ?? 0,
            ], $id);
        }

        $ids = $data['id'];

        foreach ($data['delivery_day'] as $key => $value) {
            if (in_array($ids[$key], array_filter($ids))) {
                continue;
            }

            $insert = [
                'delivery_date' => $data['delivery_date'][$key],
                'delivery_day' => $value,
                'start_time' => $data['start_time'][$key],
                'end_time' => $data['end_time'][$key],
                'time_delivery_quota' => $data['time_delivery_quota'][$key],
                'status' => $data['status'][$key],
                'minimum_time_required' => (int) ($data['minimum_time_required'] ?? 0),
            ];

            if ($this->timeSlotsRepository->findWhere($insert)->isEmpty()) {
                $this->timeSlotsRepository->create($insert);
            }
        }

        session()->flash('success', trans('delivery_time_slot::app.admin.delivery-time-slot.create-success'));

        return redirect()->back();
    }

    /**
     * Create or update a single slot.
     *
     * Each row on the index page saves itself, so a failure here can only ever affect the row
     * that caused it — the rest of the page keeps whatever the user typed. A quota below the number
     * already booked is refused, as it would leave the slot permanently over capacity and show it as
     * full to the customers already in it. A slot whose delivery date has passed is a historical
     * record that orders may reference, so it is read only.
     */
    public function storeSlot(SlotRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($clash = $this->findOverlap($data['delivery_date'], $data['start_time'], $data['end_time'], $data['id'] ?? null)) {
            return new JsonResponse([
                'message' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.overlap', [
                    'start' => substr((string) $clash->start_time, 0, 5),
                    'end' => substr((string) $clash->end_time, 0, 5),
                ]),
                'errors' => [
                    'start_time' => [trans('delivery_time_slot::app.admin.delivery-time-slot.errors.overlap-short')],
                ],
            ], 422);
        }

        if (! empty($data['id'])) {
            $booked = $this->timeslotOrderRepository->countBooked([$data['id']]);

            if ($booked > (int) ($data['time_delivery_quota'] ?? 0)) {
                return new JsonResponse([
                    'message' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.quota-below-booked', ['booked' => $booked]),
                    'errors' => [
                        'time_delivery_quota' => [trans('delivery_time_slot::app.admin.delivery-time-slot.errors.quota-below-booked', ['booked' => $booked])],
                    ],
                ], 422);
            }
        }

        $attributes = [
            'delivery_date' => $data['delivery_date'],
            'delivery_day' => strtolower(Carbon::parse($data['delivery_date'])->format('l')),
            'start_time' => $data['start_time'].':00',
            'end_time' => $data['end_time'].':00',
            'time_delivery_quota' => (int) ($data['time_delivery_quota'] ?? 0),
            'status' => (int) $data['status'],
            'minimum_time_required' => $this->currentMinimumTime(),
        ];

        if (! empty($data['id'])) {
            $slot = $this->timeSlotsRepository->find($data['id']);

            if (! $slot) {
                return new JsonResponse([
                    'message' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.not-found'),
                ], 404);
            }

            if ($slot->delivery_date < now()->format('Y-m-d')) {
                return new JsonResponse([
                    'message' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.past-edit'),
                ], 422);
            }

            Event::dispatch('delivery_time_slot.time_slot.update.before', $slot->id);

            $slot = $this->timeSlotsRepository->update($attributes, $slot->id);

            Event::dispatch('delivery_time_slot.time_slot.update.after', $slot);

            $message = trans('delivery_time_slot::app.admin.delivery-time-slot.update-success');
        } else {
            Event::dispatch('delivery_time_slot.time_slot.create.before');

            $slot = $this->timeSlotsRepository->create($attributes);

            Event::dispatch('delivery_time_slot.time_slot.create.after', $slot);

            $message = trans('delivery_time_slot::app.admin.delivery-time-slot.create-success');
        }

        return new JsonResponse([
            'message' => $message,
            'slot' => $this->presentSlot($slot->fresh()),
        ]);
    }

    /**
     * Copy every slot from one delivery date onto another.
     *
     * Times, quota and status are carried over. Anything that would overlap a slot already on the
     * target date is skipped, so copying twice cannot duplicate a window.
     */
    public function copy(CopySlotsRequest $request): JsonResponse
    {
        $data = $request->validated();

        $source = $this->timeSlotsRepository
            ->where('delivery_date', $data['from_date'])
            ->orderBy('start_time')
            ->get();

        $copied = 0;

        $skipped = 0;

        $target = Carbon::parse($data['to_date']);

        foreach ($source as $slot) {
            $start = substr((string) $slot->start_time, 0, 5);

            $end = substr((string) $slot->end_time, 0, 5);

            if ($this->findOverlap($data['to_date'], $start, $end)) {
                $skipped++;

                continue;
            }

            Event::dispatch('delivery_time_slot.time_slot.create.before');

            $copiedSlot = $this->timeSlotsRepository->create([
                'delivery_date' => $data['to_date'],
                'delivery_day' => strtolower($target->format('l')),
                'start_time' => $start.':00',
                'end_time' => $end.':00',
                'time_delivery_quota' => (int) $slot->time_delivery_quota,
                'status' => (int) $slot->status,
                'minimum_time_required' => $this->currentMinimumTime(),
            ]);

            Event::dispatch('delivery_time_slot.time_slot.create.after', $copiedSlot);

            $copied++;
        }

        return new JsonResponse([
            'message' => trans('delivery_time_slot::app.admin.delivery-time-slot.copy.done', [
                'copied' => $copied,
                'skipped' => $skipped,
            ]),
            'copied' => $copied,
            'skipped' => $skipped,
        ]);
    }

    /**
     * Activate or deactivate every slot of the selected delivery dates.
     */
    public function massUpdateStatus(): JsonResponse
    {
        $data = request()->validate([
            'indices' => ['required', 'array', 'min:1'],
            'indices.*' => ['required', 'date_format:Y-m-d'],
            'value' => ['required', 'boolean'],
        ]);

        return $this->updateStatusOfSlots($this->timeSlotsRepository->getIdsByDates($data['indices']), (bool) $data['value']);
    }

    /**
     * Activate or deactivate the selected slots of one delivery date.
     */
    public function massUpdateSlotsStatus(): JsonResponse
    {
        $data = request()->validate([
            'indices' => ['required', 'array', 'min:1'],
            'indices.*' => ['required', 'integer'],
            'value' => ['required', 'boolean'],
        ]);

        return $this->updateStatusOfSlots($data['indices'], (bool) $data['value']);
    }

    /**
     * Update the global "minimum time required".
     *
     * The column lives on every slot row, so the value is written across all of them. It is
     * presented once in the UI because it behaves as a single global setting.
     */
    public function updateMinimumTime(): JsonResponse
    {
        $data = request()->validate([
            'minimum_time_required' => ['required', 'integer', 'min:0', 'max:365'],
        ]);

        $this->timeSlotsRepository->updateMinimumTimeRequired((int) $data['minimum_time_required']);

        return new JsonResponse([
            'message' => trans('delivery_time_slot::app.admin.delivery-time-slot.minimum-time-updated'),
        ]);
    }

    /**
     * Delete a single time slot.
     */
    public function deleteSlot(int $id): JsonResponse
    {
        return $this->deleteSlotsByIds([$id]);
    }

    /**
     * Delete the selected slots of one delivery date.
     */
    public function massDeleteSlots(): JsonResponse
    {
        $data = request()->validate([
            'indices' => ['required', 'array', 'min:1'],
            'indices.*' => ['required', 'integer'],
        ]);

        return $this->deleteSlotsByIds($data['indices']);
    }

    /**
     * Delete every slot of one delivery date.
     */
    public function deleteDay(string $date): JsonResponse
    {
        return $this->deleteSlotsByIds($this->timeSlotsRepository->getIdsByDates([$this->resolveDate($date)->format('Y-m-d')]));
    }

    /**
     * Delete every slot of the selected delivery dates.
     */
    public function massDelete(): JsonResponse
    {
        $data = request()->validate([
            'indices' => ['required', 'array', 'min:1'],
            'indices.*' => ['required', 'date_format:Y-m-d'],
        ]);

        return $this->deleteSlotsByIds($this->timeSlotsRepository->getIdsByDates($data['indices']));
    }

    /**
     * Display the orders placed with a delivery slot.
     */
    public function deliveryOrders(): JsonResponse|View
    {
        if (request()->ajax()) {
            return datagrid(DeliveryOrdersDataGrid::class)->process();
        }

        return view('delivery_time_slot::admin.timeslots.delivery-orders');
    }

    /**
     * Parse a `Y-m-d` delivery date from the URL, answering 404 for anything else.
     */
    protected function resolveDate(string $date): Carbon
    {
        $parsed = rescue(fn () => Carbon::createFromFormat('!Y-m-d', $date), null, false);

        abort_if(
            ! $parsed
            || $parsed->format('Y-m-d') !== $date,
            404
        );

        return $parsed;
    }

    /**
     * Activate or deactivate the given slots.
     *
     * Bookings do not block this — deactivating is the intended way to retire a slot that already
     * has orders, since deleting it is refused. Past slots are historical records and are refused.
     * The count is taken before the update: `update()` returns the rows *changed*, so a slot already
     * in the requested state would be left out and the message would undercount the selection.
     */
    protected function updateStatusOfSlots(array $ids, bool $status): JsonResponse
    {
        if ($this->timeSlotsRepository->hasPastSlots($ids)) {
            return new JsonResponse([
                'message' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.past-edit'),
            ], 422);
        }

        $count = $this->applyStatus($ids, $status);

        return new JsonResponse([
            'message' => trans('delivery_time_slot::app.admin.delivery-time-slot.status-updated', ['count' => $count]),
            'count' => $count,
        ]);
    }

    /**
     * Why the given slots cannot move to the new date, or null when they can.
     */
    protected function dateChangeError(array $ids, string $newDate): ?string
    {
        if ($this->timeSlotsRepository->getIdsByDates([$newDate])) {
            return trans('delivery_time_slot::app.admin.delivery-time-slot.errors.date-taken', ['date' => $newDate]);
        }

        if ($this->timeslotOrderRepository->countBooked($ids)) {
            return trans('delivery_time_slot::app.admin.delivery-time-slot.errors.date-booked');
        }

        return null;
    }

    /**
     * Move the given slots to a new delivery date.
     */
    protected function moveSlots(array $ids, string $newDate): void
    {
        if (empty($ids)) {
            return;
        }

        foreach ($ids as $id) {
            Event::dispatch('delivery_time_slot.time_slot.update.before', $id);
        }

        $this->timeSlotsRepository->whereIn('id', $ids)->update([
            'delivery_date' => $newDate,
            'delivery_day' => strtolower(Carbon::parse($newDate)->format('l')),
        ]);

        foreach ($this->timeSlotsRepository->findWhereIn('id', $ids) as $slot) {
            Event::dispatch('delivery_time_slot.time_slot.update.after', $slot);
        }
    }

    /**
     * Set the status of the given slots, returning how many there are.
     */
    protected function applyStatus(array $ids, bool $status): int
    {
        if (empty($ids)) {
            return 0;
        }

        $count = $this->timeSlotsRepository->whereIn('id', $ids)->count();

        foreach ($ids as $id) {
            Event::dispatch('delivery_time_slot.time_slot.update.before', $id);
        }

        $this->timeSlotsRepository->whereIn('id', $ids)->update(['status' => $status]);

        foreach ($this->timeSlotsRepository->findWhereIn('id', $ids) as $slot) {
            Event::dispatch('delivery_time_slot.time_slot.update.after', $slot);
        }

        return $count;
    }

    /**
     * Delete the given slots.
     *
     * Refused as a whole when any of them is in the past or has bookings: deleting a booked slot
     * would set `delivery_time_slots_orders.time_slot_id` to null (the foreign key is `on delete set
     * null`), which silently strips the delivery slot from the customer's order. Deactivating is the
     * safe alternative.
     */
    protected function deleteSlotsByIds(array $ids): JsonResponse
    {
        if ($this->timeSlotsRepository->hasPastSlots($ids)) {
            return new JsonResponse([
                'message' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.past-delete'),
            ], 422);
        }

        if ($this->timeslotOrderRepository->countBooked($ids)) {
            return new JsonResponse([
                'message' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.booked-delete'),
            ], 422);
        }

        foreach ($ids as $id) {
            Event::dispatch('delivery_time_slot.time_slot.delete.before', $id);

            $this->timeSlotsRepository->delete($id);

            Event::dispatch('delivery_time_slot.time_slot.delete.after', $id);
        }

        return new JsonResponse([
            'message' => trans('delivery_time_slot::app.admin.delivery-time-slot.delete-success'),
        ]);
    }

    /**
     * The minimum time currently configured, used when writing new rows.
     */
    protected function currentMinimumTime(): int
    {
        return $this->timeSlotsRepository->getMinimumTimeRequired() ?? 1;
    }

    /**
     * Find a slot on the same date whose time range overlaps the given `H:i` window.
     */
    protected function findOverlap(string $date, string $startTime, string $endTime, ?int $exceptId = null): ?DeliveryTimeSlotsContract
    {
        return $this->timeSlotsRepository->findOverlapping($date, $startTime.':00', $endTime.':00', $exceptId);
    }

    /**
     * Shape a slot for the front end.
     */
    protected function presentSlot(DeliveryTimeSlotsContract $slot, ?int $booked = null): array
    {
        return [
            'id' => $slot->id,
            'delivery_date' => $slot->delivery_date,
            'delivery_day' => $slot->delivery_day,
            'start_time' => substr((string) $slot->start_time, 0, 5),
            'end_time' => substr((string) $slot->end_time, 0, 5),
            'time_delivery_quota' => (int) $slot->time_delivery_quota,
            'minimum_time_required' => (int) $slot->minimum_time_required,
            'status' => (int) $slot->status,
            'booked' => $booked ?? $this->timeslotOrderRepository->countBooked([$slot->id]),
        ];
    }

    /**
     * Whether a new row of the legacy bulk form falls inside the first slot already on its date.
     */
    private function validateSlotsTime(array $data): bool
    {
        foreach ($data['delivery_date'] as $key => $value) {
            if (! empty($data['id'][$key])) {
                continue;
            }

            $previousSlot = $this->timeSlotsRepository->where('delivery_date', $value)->first();

            if (! $previousSlot) {
                continue;
            }

            if (
                $data['start_time'][$key] >= $previousSlot->start_time
                && $data['end_time'][$key] <= $previousSlot->end_time
            ) {
                return true;
            }
        }

        return false;
    }
}
