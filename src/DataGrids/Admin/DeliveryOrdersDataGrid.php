<?php

namespace Webkul\DeliveryTimeSlot\DataGrids\Admin;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Models\OrderAddress;

class DeliveryOrdersDataGrid extends DataGrid
{
    /**
     * Prepare query builder.
     */
    public function prepareQueryBuilder(): Builder
    {
        $prefix = DB::getTablePrefix();

        $queryBuilder = DB::table('delivery_time_slots_orders')
            ->leftJoin('orders', 'orders.id', '=', 'delivery_time_slots_orders.order_id')
            ->leftJoin('delivery_time_slots', 'delivery_time_slots.id', '=', 'delivery_time_slots_orders.time_slot_id')
            ->leftJoin('customers', 'delivery_time_slots_orders.customer_id', '=', 'customers.id')
            ->leftJoin('addresses as order_address_shipping', function ($join) {
                $join->on('order_address_shipping.order_id', '=', 'orders.id')
                    ->where('order_address_shipping.address_type', OrderAddress::ADDRESS_TYPE_SHIPPING);
            })
            ->leftJoin('addresses as order_address_billing', function ($join) {
                $join->on('order_address_billing.order_id', '=', 'orders.id')
                    ->where('order_address_billing.address_type', OrderAddress::ADDRESS_TYPE_BILLING);
            })
            ->whereNotNull('delivery_time_slots_orders.time_slot_id')
            ->selectRaw(
                $this->fullName($prefix.'customers').' as customer_name,
                '.$prefix.'delivery_time_slots_orders.delivery_date,
                '.$prefix.'delivery_time_slots_orders.order_id as delivery_order_id,
                '.$prefix.'orders.increment_id,
                '.$prefix.'delivery_time_slots_orders.start_time as delivery_time_from,
                '.$prefix.'delivery_time_slots_orders.end_time as delivery_time_to,
                '.$prefix.'delivery_time_slots_orders.id,
                '.$prefix.'delivery_time_slots_orders.customer_id,
                '.$prefix.'delivery_time_slots_orders.time_slot_id,
                '.$prefix.'orders.status as status,
                '.$this->fullName($prefix.'order_address_billing').' as billed_to,
                '.$this->fullName($prefix.'order_address_shipping').' as shipped_to
            ');

        $filters = [
            'delivery_time_from' => 'delivery_time_slots_orders.start_time',
            'delivery_time_to' => 'delivery_time_slots_orders.end_time',
            'delivery_date' => DB::raw('CAST('.$prefix.'delivery_time_slots_orders.delivery_date AS DATE)'),
            'delivery_order_id' => 'delivery_time_slots_orders.order_id',
            'increment_id' => 'orders.increment_id',
            'customer_name' => DB::raw($this->fullName($prefix.'customers')),
            'billed_to' => DB::raw($this->fullName($prefix.'order_address_billing')),
            'shipped_to' => DB::raw($this->fullName($prefix.'order_address_shipping')),
            'status' => 'orders.status',
            'time_slot_id' => 'delivery_time_slots_orders.time_slot_id',
        ];

        foreach ($filters as $alias => $column) {
            $this->addFilter($alias, $column);
        }

        return $queryBuilder;
    }

    /**
     * Prepare columns.
     */
    public function prepareColumns(): void
    {
        $this->addColumn([
            'index' => 'increment_id',
            'label' => trans('delivery_time_slot::app.admin.datagrid.order-id'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
            'closure' => fn ($row) => '<a class="text-blue-600" href="'.route('admin.sales.orders.view', $row->delivery_order_id).'">#'.e($row->increment_id).'</a>',
        ]);

        $this->addColumn([
            'index' => 'customer_name',
            'label' => trans('delivery_time_slot::app.admin.datagrid.customer-name'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
            'closure' => fn ($row) => $row->customer_name
                    ? '<a class="text-blue-600" href="'.route('admin.customers.customers.view', $row->customer_id).'">'.e($row->customer_name).'</a>'
                    : trans('delivery_time_slot::app.admin.datagrid.guest'),
        ]);

        $this->addColumn([
            'index' => 'status',
            'label' => trans('delivery_time_slot::app.admin.datagrid.status.title'),
            'type' => 'string',
            'searchable' => true,
            'filterable' => true,
            'filterable_type' => 'dropdown',
            'filterable_options' => $this->getStatusOptions(),
            'sortable' => true,
            'closure' => fn ($row) => $this->formatStatusLabel($row->status),
        ]);

        $this->addColumn([
            'index' => 'billed_to',
            'label' => trans('delivery_time_slot::app.admin.datagrid.billed-to'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'shipped_to',
            'label' => trans('delivery_time_slot::app.admin.datagrid.shipped-to'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'delivery_date',
            'label' => trans('delivery_time_slot::app.admin.datagrid.delivery-date'),
            'type' => 'date',
            'searchable' => true,
            'filterable' => true,
            'filterable_type' => 'date_range',
            'sortable' => true,
            'closure' => fn ($row) => Carbon::parse($row->delivery_date)->format('d F Y'),
        ]);

        $this->addColumn([
            'index' => 'delivery_time_from',
            'label' => trans('delivery_time_slot::app.admin.datagrid.delivery-time-from'),
            'type' => 'string',
            'sortable' => true,
            'searchable' => false,
            'filterable' => true,
            'closure' => fn ($row) => strtoupper(Carbon::parse($row->delivery_time_from)->format('G:i')),
        ]);

        $this->addColumn([
            'index' => 'delivery_time_to',
            'label' => trans('delivery_time_slot::app.admin.datagrid.delivery-time-to'),
            'type' => 'string',
            'sortable' => true,
            'searchable' => false,
            'filterable' => true,
            'closure' => fn ($row) => strtoupper(Carbon::parse($row->delivery_time_to)->format('G:i')),
        ]);
    }

    /**
     * The first and last name of the given table, joined by a space, skipping a missing part.
     */
    private function fullName(string $table): string
    {
        return db_grammar()->concatWs(' ', $table.'.first_name', $table.'.last_name');
    }

    /**
     * Status options for filter.
     */
    private function getStatusOptions(): array
    {
        return [
            [
                'label' => trans('delivery_time_slot::app.admin.datagrid.status.processing'),
                'value' => Order::STATUS_PROCESSING,
            ], [
                'label' => trans('delivery_time_slot::app.admin.datagrid.status.completed'),
                'value' => Order::STATUS_COMPLETED,
            ], [
                'label' => trans('delivery_time_slot::app.admin.datagrid.status.canceled'),
                'value' => Order::STATUS_CANCELED,
            ], [
                'label' => trans('delivery_time_slot::app.admin.datagrid.status.closed'),
                'value' => Order::STATUS_CLOSED,
            ], [
                'label' => trans('delivery_time_slot::app.admin.datagrid.status.pending'),
                'value' => Order::STATUS_PENDING,
            ], [
                'label' => trans('delivery_time_slot::app.admin.datagrid.status.pending-payment'),
                'value' => Order::STATUS_PENDING_PAYMENT,
            ], [
                'label' => trans('delivery_time_slot::app.admin.datagrid.status.fraud'),
                'value' => Order::STATUS_FRAUD,
            ],
        ];
    }

    /**
     * Format status label with CSS class.
     */
    private function formatStatusLabel(string $status): string
    {
        return match ($status) {
            Order::STATUS_PROCESSING => '<p class="label-processing">'.trans('delivery_time_slot::app.admin.datagrid.status.processing').'</p>',
            Order::STATUS_COMPLETED => '<p class="label-active">'.trans('delivery_time_slot::app.admin.datagrid.status.completed').'</p>',
            Order::STATUS_CANCELED => '<p class="label-canceled">'.trans('delivery_time_slot::app.admin.datagrid.status.canceled').'</p>',
            Order::STATUS_CLOSED => '<p class="label-closed">'.trans('delivery_time_slot::app.admin.datagrid.status.closed').'</p>',
            Order::STATUS_PENDING => '<p class="label-pending">'.trans('delivery_time_slot::app.admin.datagrid.status.pending').'</p>',
            Order::STATUS_PENDING_PAYMENT => '<p class="label-pending">'.trans('delivery_time_slot::app.admin.datagrid.status.pending-payment').'</p>',
            Order::STATUS_FRAUD => '<p class="label-canceled">'.trans('delivery_time_slot::app.admin.datagrid.status.fraud').'</p>',
            default => $status,
        };
    }
}
