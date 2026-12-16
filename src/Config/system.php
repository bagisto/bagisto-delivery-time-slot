<?php

return [
    [
        'key' => 'delivery_time_slot',
        'name' => 'delivery_time_slot::app.admin.system.delivery-time-slot.title',
        'info' => 'delivery_time_slot::app.admin.system.delivery-time-slot.info',
        'sort' => 1,
    ], [
        'key' => 'delivery_time_slot.settings',
        'name' => 'delivery_time_slot::app.admin.system.setting.title',
        'info' => 'delivery_time_slot::app.admin.system.setting.info',
        'icon' => 'settings/store.svg',
        'sort' => 1,
    ], [
        'key' => 'delivery_time_slot.settings.general',
        'name' => 'delivery_time_slot::app.admin.system.delivery-time-setting.title',
        'info' => 'delivery_time_slot::app.admin.system.delivery-time-setting.info',
        'sort' => 3,
        'fields' => [
            [
                'name' => 'enable_time_slot',
                'title' => 'delivery_time_slot::app.admin.system.enable',
                'type' => 'boolean',
                'locale_based' => false,
                'channel_based' => true,
            ], [
                'name' => 'total_days',
                'title' => 'delivery_time_slot::app.admin.system.display-total-days',
                'type' => 'text',
                'validation' => 'required|numeric|min:1',
                'info' => 'delivery_time_slot::app.admin.system.total-days-info',
                'locale_based' => false,
                'channel_based' => true,
            ], [
                'name' => 'time_format',
                'title' => 'delivery_time_slot::app.admin.system.display-time-format',
                'type' => 'select',
                'validation' => 'required',
                'options' => 'Webkul\DeliveryTimeSlot\Repositories\DeliveryTimeSlotsRepository@dateFormat',
                'locale_based' => false,
                'channel_based' => true,
            ], [
                'name' => 'time_slot_error_message',
                'title' => 'delivery_time_slot::app.admin.system.error-message',
                'type' => 'textarea',
                'validation' => 'max:150',
                'locale_based' => true,
                'channel_based' => true,
            ],
        ],
    ],
];
