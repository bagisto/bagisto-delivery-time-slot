<?php

namespace Webkul\DeliveryTimeSlot\DataGrids\Admin;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class ZipCodeDataGrid extends DataGrid
{
    /**
     * Prepare query builder.
     */
    public function prepareQueryBuilder(): Builder
    {
        $queryBuilder = DB::table('delivery_time_slots_zip_codes')
            ->select(
                'id',
                'zip_from',
                'zip_to',
                'status',
                'created_at'
            );

        $this->addFilter('id', 'id');
        $this->addFilter('zip_from', 'zip_from');
        $this->addFilter('zip_to', 'zip_to');
        $this->addFilter('status', 'status');
        $this->addFilter('created_at', 'created_at');

        return $queryBuilder;
    }

    /**
     * Prepare columns.
     */
    public function prepareColumns(): void
    {
        $this->addColumn([
            'index' => 'id',
            'label' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.id'),
            'type' => 'integer',
            'sortable' => true,
            'searchable' => false,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'zip_from',
            'label' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.zip-from'),
            'type' => 'string',
            'sortable' => true,
            'searchable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'zip_to',
            'label' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.zip-to'),
            'type' => 'string',
            'sortable' => true,
            'searchable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'status',
            'label' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.status.title'),
            'type' => 'string',
            'sortable' => true,
            'filterable' => true,
            'filterable_type' => 'dropdown',
            'filterable_options' => [
                [
                    'label' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.status.options.active'),
                    'value' => 1,
                ], [
                    'label' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.status.options.inactive'),
                    'value' => 0,
                ],
            ],
        ]);
    }

    /**
     * Prepare actions.
     *
     * Editing opens a modal on the listing page, so the edit action carries no URL of its own.
     */
    public function prepareActions(): void
    {
        if (bouncer()->hasPermission('delivery_time_slot.zipcodes.edit')) {
            $this->addAction([
                'index' => 'edit',
                'icon' => 'icon-edit',
                'title' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.edit'),
                'method' => 'PUT',
                'url' => fn ($row) => '',
            ]);
        }

        if (bouncer()->hasPermission('delivery_time_slot.zipcodes.delete')) {
            $this->addAction([
                'index' => 'delete',
                'icon' => 'icon-delete',
                'title' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.delete'),
                'method' => 'DELETE',
                'url' => fn ($row) => route('admin.delivery_time_slot.zipcodes.delete', $row->id),
            ]);
        }
    }

    /**
     * Prepare mass actions.
     */
    public function prepareMassActions(): void
    {
        if (bouncer()->hasPermission('delivery_time_slot.zipcodes.delete')) {
            $this->addMassAction([
                'title' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.delete'),
                'url' => route('admin.delivery_time_slot.zipcodes.mass_delete'),
                'method' => 'POST',
            ]);
        }

        if (! bouncer()->hasPermission('delivery_time_slot.zipcodes.edit')) {
            return;
        }

        $this->addMassAction([
            'title' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.status.title'),
            'url' => route('admin.delivery_time_slot.zipcodes.mass_update'),
            'method' => 'POST',
            'options' => [
                [
                    'label' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.status.options.active'),
                    'value' => 1,
                ], [
                    'label' => trans('delivery_time_slot::app.admin.zipcode.index.datagrid.status.options.inactive'),
                    'value' => 0,
                ],
            ],
        ]);
    }
}
