<?php

namespace Webkul\DeliveryTimeSlot\DataGrids\Admin;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class TimeSlotDataGrid extends DataGrid
{
    /**
     * Each row is one delivery date, so its unformatted `Y-m-d` value identifies it.
     *
     * @var string
     */
    protected $primaryColumn = 'date_key';

    /**
     * Newest delivery date first.
     *
     * @var string
     */
    protected $sortColumn = 'delivery_time_slots.delivery_date';

    /**
     * Prepare query builder.
     */
    public function prepareQueryBuilder(): Builder
    {
        $prefix = DB::getTablePrefix();

        $bookings = DB::table('delivery_time_slots_orders')
            ->select('time_slot_id')
            ->selectRaw('COUNT(*) as booked')
            ->whereNotNull('time_slot_id')
            ->groupBy('time_slot_id');

        $queryBuilder = DB::table('delivery_time_slots')
            ->leftJoinSub($bookings, 'slot_bookings', 'slot_bookings.time_slot_id', '=', 'delivery_time_slots.id')
            ->select(
                'delivery_time_slots.delivery_date',
                'delivery_time_slots.delivery_date as date_key',
                'delivery_time_slots.delivery_day',
            )
            ->selectRaw('COUNT('.$prefix.'delivery_time_slots.id) as slots')
            ->selectRaw('SUM(COALESCE('.$prefix.'slot_bookings.booked, 0)) as booked')
            ->selectRaw('SUM(COALESCE('.$prefix.'delivery_time_slots.time_delivery_quota, 0)) as quota')
            ->selectRaw('MAX(CASE WHEN '.$prefix.'delivery_time_slots.status THEN 1 ELSE 0 END) as status')
            ->groupBy(
                'delivery_time_slots.delivery_date',
                'delivery_time_slots.delivery_day',
            );

        $this->addFilter('delivery_date', 'delivery_time_slots.delivery_date');
        $this->addFilter('delivery_day', 'delivery_time_slots.delivery_day');
        $this->addFilter('status', 'delivery_time_slots.status');

        return $queryBuilder;
    }

    /**
     * Prepare columns.
     */
    public function prepareColumns(): void
    {
        $this->addColumn([
            'index' => 'delivery_date',
            'label' => trans('delivery_time_slot::app.admin.datagrid.delivery-date'),
            'type' => 'date',
            'searchable' => false,
            'filterable' => true,
            'filterable_type' => 'date_range',
            'sortable' => true,
            'closure' => fn ($row) => Carbon::parse($row->delivery_date)->locale(app()->getLocale())->translatedFormat('M d, Y'),
        ]);

        $this->addColumn([
            'index' => 'delivery_day',
            'label' => trans('delivery_time_slot::app.admin.datagrid.delivery-day'),
            'type' => 'string',
            'searchable' => true,
            'filterable' => false,
            'sortable' => true,
            'closure' => fn ($row) => trans('delivery_time_slot::app.admin.delivery-time-slot.days.'.$row->delivery_day),
        ]);

        $this->addColumn([
            'index' => 'slots',
            'label' => trans('delivery_time_slot::app.admin.delivery-time-slot.datagrid.slots'),
            'type' => 'integer',
            'searchable' => false,
            'filterable' => false,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'booked',
            'label' => trans('delivery_time_slot::app.admin.delivery-time-slot.datagrid.booked'),
            'type' => 'integer',
            'searchable' => false,
            'filterable' => false,
            'sortable' => true,
            'closure' => fn ($row) => trans('delivery_time_slot::app.admin.delivery-time-slot.booked-of', [
                'booked' => (int) $row->booked,
                'quota' => (int) $row->quota,
            ]),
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
     * Copying opens a modal on the listing page to pick the target date, so the copy action carries
     * no URL of its own.
     */
    public function prepareActions(): void
    {
        if (bouncer()->hasPermission('delivery_time_slot.index')) {
            $this->addAction([
                'index' => 'edit',
                'icon' => 'icon-edit',
                'title' => trans('delivery_time_slot::app.admin.delivery-time-slot.edit'),
                'method' => 'GET',
                'url' => fn ($row) => route('admin.time_slot.edit', $row->date_key),
            ]);
        }

        if (bouncer()->hasPermission('delivery_time_slot.save')) {
            $this->addAction([
                'index' => 'copy',
                'icon' => 'icon-copy',
                'title' => trans('delivery_time_slot::app.admin.delivery-time-slot.copy.action'),
                'method' => 'POST',
                'url' => fn ($row) => '',
            ]);
        }

        if (bouncer()->hasPermission('delivery_time_slot.delete')) {
            $this->addAction([
                'index' => 'delete',
                'icon' => 'icon-delete',
                'title' => trans('delivery_time_slot::app.admin.delivery-time-slot.btn.delete'),
                'method' => 'DELETE',
                'url' => fn ($row) => route('admin.time_slot.delete_day', $row->date_key),
            ]);
        }
    }

    /**
     * Prepare mass actions.
     */
    public function prepareMassActions(): void
    {
        if (bouncer()->hasPermission('delivery_time_slot.delete')) {
            $this->addMassAction([
                'title' => trans('delivery_time_slot::app.admin.delivery-time-slot.btn.delete'),
                'url' => route('admin.time_slot.mass_delete'),
                'method' => 'POST',
            ]);
        }

        if (bouncer()->hasPermission('delivery_time_slot.save')) {
            $this->addMassAction([
                'title' => trans('delivery_time_slot::app.admin.delivery-time-slot.status'),
                'url' => route('admin.time_slot.mass_update_status'),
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
     * Sort the status column by its per-date aggregate, as PostgreSQL rejects ordering a grouped
     * query by a column outside the group.
     */
    protected function processRequestedSorting($requestedSort)
    {
        if (($requestedSort['column'] ?? null) !== 'status') {
            parent::processRequestedSorting($requestedSort);

            return;
        }

        $this->dispatchEvent('process_request.sorting.before', $this);

        $sortOrder = in_array(strtolower($requestedSort['order'] ?? ''), ['asc', 'desc'])
            ? $requestedSort['order']
            : $this->sortOrder;

        $this->queryBuilder->orderBy('status', $sortOrder);

        $this->dispatchEvent('process_request.sorting.after', $this);
    }
}
