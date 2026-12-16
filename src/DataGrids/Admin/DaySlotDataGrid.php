<?php

namespace Webkul\DeliveryTimeSlot\DataGrids\Admin;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class DaySlotDataGrid extends DataGrid
{
    /**
     * Earliest slot of the day first.
     *
     * @var string
     */
    protected $sortColumn = 'delivery_time_slots.start_time';

    /**
     * Earliest slot of the day first.
     *
     * @var string
     */
    protected $sortOrder = 'asc';

    /**
     * The `Y-m-d` delivery date whose slots are listed.
     */
    protected string $deliveryDate = '';

    /**
     * Set the delivery date whose slots are listed.
     */
    public function setDeliveryDate(string $deliveryDate): static
    {
        $this->deliveryDate = $deliveryDate;

        return $this;
    }

    /**
     * Prepare query builder.
     */
    public function prepareQueryBuilder(): Builder
    {
        $bookings = DB::table('delivery_time_slots_orders')
            ->select('time_slot_id')
            ->selectRaw('COUNT(*) as booked')
            ->whereNotNull('time_slot_id')
            ->groupBy('time_slot_id');

        $queryBuilder = DB::table('delivery_time_slots')
            ->leftJoinSub($bookings, 'slot_bookings', 'slot_bookings.time_slot_id', '=', 'delivery_time_slots.id')
            ->select(
                'delivery_time_slots.id',
                'delivery_time_slots.delivery_date',
                'delivery_time_slots.start_time',
                'delivery_time_slots.end_time',
                'delivery_time_slots.time_delivery_quota',
                'delivery_time_slots.status',
            )
            ->selectRaw('COALESCE('.DB::getTablePrefix().'slot_bookings.booked, 0) as booked')
            ->where('delivery_time_slots.delivery_date', $this->deliveryDate);

        $this->addFilter('id', 'delivery_time_slots.id');
        $this->addFilter('start_time', 'delivery_time_slots.start_time');
        $this->addFilter('end_time', 'delivery_time_slots.end_time');
        $this->addFilter('time_delivery_quota', 'delivery_time_slots.time_delivery_quota');
        $this->addFilter('status', 'delivery_time_slots.status');

        return $queryBuilder;
    }

    /**
     * Prepare columns.
     */
    public function prepareColumns(): void
    {
        $this->addColumn([
            'index' => 'start_time',
            'label' => trans('delivery_time_slot::app.admin.delivery-time-slot.start-time'),
            'type' => 'string',
            'searchable' => false,
            'filterable' => false,
            'sortable' => true,
            'closure' => fn ($row) => substr((string) $row->start_time, 0, 5),
        ]);

        $this->addColumn([
            'index' => 'end_time',
            'label' => trans('delivery_time_slot::app.admin.delivery-time-slot.end-time'),
            'type' => 'string',
            'searchable' => false,
            'filterable' => false,
            'sortable' => true,
            'closure' => fn ($row) => substr((string) $row->end_time, 0, 5),
        ]);

        $this->addColumn([
            'index' => 'time_delivery_quota',
            'label' => trans('delivery_time_slot::app.admin.delivery-time-slot.quota'),
            'type' => 'integer',
            'searchable' => false,
            'filterable' => true,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'booked',
            'label' => trans('delivery_time_slot::app.admin.delivery-time-slot.datagrid.booked'),
            'type' => 'integer',
            'searchable' => false,
            'filterable' => false,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'status',
            'label' => trans('delivery_time_slot::app.admin.delivery-time-slot.status'),
            'type' => 'boolean',
            'searchable' => false,
            'filterable' => true,
            'filterable_options' => [
                [
                    'label' => trans('delivery_time_slot::app.admin.delivery-time-slot.active'),
                    'value' => 1,
                ], [
                    'label' => trans('delivery_time_slot::app.admin.delivery-time-slot.inactive'),
                    'value' => 0,
                ],
            ],
            'sortable' => true,
        ]);
    }

    /**
     * Prepare actions.
     *
     * Editing opens a modal on the page, so the edit action carries no URL of its own. A past slot
     * is a historical record and a booked one would be stripped from its orders, so neither offers
     * a delete.
     */
    public function prepareActions(): void
    {
        if (bouncer()->hasPermission('delivery_time_slot.save')) {
            $this->addAction([
                'index' => 'edit',
                'icon' => 'icon-edit',
                'title' => trans('delivery_time_slot::app.admin.delivery-time-slot.edit'),
                'method' => 'PUT',
                'url' => fn ($row) => '',
                'condition' => fn ($row) => ! $this->isPast(),
            ]);
        }

        if (bouncer()->hasPermission('delivery_time_slot.delete')) {
            $this->addAction([
                'index' => 'delete',
                'icon' => 'icon-delete',
                'title' => trans('delivery_time_slot::app.admin.delivery-time-slot.btn.delete'),
                'method' => 'DELETE',
                'url' => fn ($row) => route('admin.time_slot.delete', $row->id),
                'condition' => fn ($row) => ! $this->isPast()
                    && ! (int) $row->booked,
            ]);
        }
    }

    /**
     * Prepare mass actions.
     */
    public function prepareMassActions(): void
    {
        if ($this->isPast()) {
            return;
        }

        if (bouncer()->hasPermission('delivery_time_slot.delete')) {
            $this->addMassAction([
                'title' => trans('delivery_time_slot::app.admin.delivery-time-slot.btn.delete'),
                'url' => route('admin.time_slot.slots.mass_delete'),
                'method' => 'POST',
            ]);
        }

        if (bouncer()->hasPermission('delivery_time_slot.save')) {
            $this->addMassAction([
                'title' => trans('delivery_time_slot::app.admin.delivery-time-slot.status'),
                'url' => route('admin.time_slot.slots.mass_update_status'),
                'method' => 'POST',
                'options' => [
                    [
                        'label' => trans('delivery_time_slot::app.admin.delivery-time-slot.activate'),
                        'value' => 1,
                    ], [
                        'label' => trans('delivery_time_slot::app.admin.delivery-time-slot.deactivate'),
                        'value' => 0,
                    ],
                ],
            ]);
        }
    }

    /**
     * Whether the listed delivery date has already passed.
     */
    protected function isPast(): bool
    {
        return $this->deliveryDate < now()->format('Y-m-d');
    }
}
