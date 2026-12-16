<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Delivery Time Slot
    |--------------------------------------------------------------------------
    |
    | All ACLs related to delivery time slot will be placed here.
    |
    | Every admin route this module registers must appear below. Bagisto's Bouncer
    | middleware resolves the current route name against this map and aborts with 401
    | when it finds nothing, so an unmapped route is unreachable for any role whose
    | permission type is not "all".
    |
    | The `delivery_time_slot`, `delivery_time_slot.index`, `delivery_time_slot.delete`
    | and `delivery_time_slot.order_slots` keys are intentionally unchanged: roles store
    | the granted ACL *key*, so renaming one would silently revoke it for existing roles.
    |
    */
    [
        'key' => 'delivery_time_slot',
        'name' => 'delivery_time_slot::app.admin.delivery-time-slot.title',
        'route' => 'admin.timeslot.index',
        'sort' => 10,
    ], [
        'key' => 'delivery_time_slot.index',
        'name' => 'delivery_time_slot::app.admin.acl.view',
        'route' => [
            'admin.timeslot.index',
            'admin.time_slot.edit',
        ],
        'sort' => 1,
    ], [
        /**
         * One permission for both create and edit: `admin.time_slot.save` is an upsert,
         * so the two cannot be told apart by route.
         */
        'key' => 'delivery_time_slot.save',
        'name' => 'delivery_time_slot::app.admin.acl.manage',
        'route' => [
            'admin.time_slot.save',
            'admin.time_slot.store',
            'admin.time_slot.create',
            'admin.time_slot.store_day',
            'admin.time_slot.update_day',
            'admin.time_slot.mass_update_status',
            'admin.time_slot.slots.mass_update_status',
            'admin.time_slot.copy',
        ],
        'sort' => 2,
    ], [
        'key' => 'delivery_time_slot.delete',
        'name' => 'delivery_time_slot::app.admin.acl.delete',
        'route' => [
            'admin.time_slot.delete',
            'admin.time_slot.delete_day',
            'admin.time_slot.mass_delete',
            'admin.time_slot.slots.mass_delete',
        ],
        'sort' => 3,
    ], [
        'key' => 'delivery_time_slot.settings',
        'name' => 'delivery_time_slot::app.admin.acl.settings',
        'route' => 'admin.time_slot.minimum_time',
        'sort' => 4,
    ], [
        'key' => 'delivery_time_slot.order_slots',
        'name' => 'delivery_time_slot::app.admin.delivery-time-slot.delivery-orders',
        'route' => 'admin.timeslot.delivery.orders',
        'sort' => 5,
    ], [
        'key' => 'delivery_time_slot.zipcodes',
        'name' => 'delivery_time_slot::app.admin.zipcode.index.title',
        'route' => 'admin.delivery_time_slot.zipcodes.index',
        'sort' => 6,
    ], [
        'key' => 'delivery_time_slot.zipcodes.create',
        'name' => 'delivery_time_slot::app.admin.acl.create',
        'route' => 'admin.delivery_time_slot.zipcodes.store',
        'sort' => 1,
    ], [
        'key' => 'delivery_time_slot.zipcodes.edit',
        'name' => 'delivery_time_slot::app.admin.acl.edit',
        'route' => [
            'admin.delivery_time_slot.zipcodes.update',
            'admin.delivery_time_slot.zipcodes.mass_update',
        ],
        'sort' => 2,
    ], [
        'key' => 'delivery_time_slot.zipcodes.delete',
        'name' => 'delivery_time_slot::app.admin.acl.delete',
        'route' => [
            'admin.delivery_time_slot.zipcodes.delete',
            'admin.delivery_time_slot.zipcodes.mass_delete',
        ],
        'sort' => 3,
    ],
];
