<?php

namespace Webkul\DeliveryTimeSlot\Providers;

use Konekt\Concord\BaseModuleServiceProvider;
use Webkul\DeliveryTimeSlot\Models\DeliveryTimeSlots;
use Webkul\DeliveryTimeSlot\Models\DeliveryTimeSlotsOrders;
use Webkul\DeliveryTimeSlot\Models\ZipCode;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * The module models.
     *
     * @var array
     */
    protected $models = [
        DeliveryTimeSlots::class,
        DeliveryTimeSlotsOrders::class,
        ZipCode::class,
    ];
}
