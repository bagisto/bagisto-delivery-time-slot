<?php

namespace Webkul\DeliveryTimeSlot\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * The admin invoice view exposes no `right_component` event, so its slot line is appended to
     * the order information block, the last one of that column. The admin and storefront styles
     * both render after the core bundle: each Tailwind build scans only its own package, so the
     * module ships the rules it needs, and they join the cascade layers that bundle declares. The checkout picker renders before the shipping methods — the customer picks when
     * they want delivery, then how it ships — and the storefront order page shows the slot next to
     * the shipping method in both the desktop and the mobile layout.
     */
    public function boot(): void
    {
        Event::listen('bagisto.admin.layout.head.after', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('delivery_time_slot::components.style');
        });

        Event::listen('bagisto.admin.sales.order.right_component.after', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('delivery_time_slot::admin.sales.timeslot');
        });

        Event::listen('bagisto.admin.sales.invoice.channel_name.after', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('delivery_time_slot::admin.sales.timeslot-inline');
        });

        Event::listen('bagisto.shop.layout.head.after', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('delivery_time_slot::components.shop-style');
        });

        Event::listen('bagisto.shop.products.view.additional_actions.after', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('delivery_time_slot::shop.default.product.delivery');
        });

        Event::listen('bagisto.shop.checkout.onepage.shipping_methods.before', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('delivery_time_slot::shop.default.checkout.slot');
        });

        Event::listen('bagisto.shop.customers.account.orders.view.shipping_method.after', function ($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('delivery_time_slot::shop.default.customers.account.orders.slot');
        });
    }
}
