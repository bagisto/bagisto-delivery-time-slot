<?php

namespace Webkul\DeliveryTimeSlot\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Webkul\Admin\Listeners\Order as BaseAdminOrderListener;
use Webkul\Core\Http\Middleware\PreventRequestsDuringMaintenance;
use Webkul\DeliveryTimeSlot\Console\Commands\InstallDeliveryTimeSlot;
use Webkul\DeliveryTimeSlot\Http\Controllers\Shop\API\OnepageController;
use Webkul\DeliveryTimeSlot\Http\Middleware\DeliveryTimeSlotMiddleware;
use Webkul\DeliveryTimeSlot\Listeners\Admin\Order as DeliveryTimeSlotOrderListener;
use Webkul\DeliveryTimeSlot\Listeners\Shop\Order as DeliveryTimeSlotShopOrderListener;
use Webkul\DeliveryTimeSlot\Models\DeliveryTimeSlotsOrders;
use Webkul\DeliveryTimeSlot\Models\Order as DeliveryTimeSlotOrder;
use Webkul\Sales\Contracts\Order;
use Webkul\Sales\Models\Order as BaseOrder;
use Webkul\Shop\Http\Controllers\API\OnepageController as BaseOnepageController;
use Webkul\Shop\Listeners\Order as BaseShopOrderListener;

class DeliveryTimeSlotServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/system.php',
            'core'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/acl.php',
            'acl'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/vite.php',
            'bagisto-vite.viters'
        );
    }

    /**
     * Bootstrap services.
     *
     * The order e-mail templates under `Resources/views/admin/emails` and
     * `Resources/views/shop/default/emails` are resolved ahead of the core `admin` and `shop` views
     * of the same name through prepended view namespaces, instead of being published into the
     * application where they would go stale. A theme's own views still take precedence. Every other
     * touch point — the admin order and invoice pages, the storefront order page and the checkout
     * slot picker — is injected at runtime through `view_render_event` listeners, so the module ships
     * no other copy of a core Blade file.
     */
    public function boot(Router $router): void
    {
        $router->aliasMiddleware('delivery_time_slot', DeliveryTimeSlotMiddleware::class);

        $this->app->register(EventServiceProvider::class);

        $this->app->register(ModuleServiceProvider::class);

        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'delivery_time_slot');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'delivery_time_slot');

        $this->app['view']->prependNamespace('admin', __DIR__.'/../Resources/views/admin');

        $this->app['view']->prependNamespace('shop', __DIR__.'/../Resources/views/shop/default');

        Blade::anonymousComponentPath(__DIR__.'/../Resources/views/components', 'delivery-time-slot');

        Route::middleware('web')->group(__DIR__.'/../Routes/admin-routes.php');

        Route::middleware(['web', 'shop', PreventRequestsDuringMaintenance::class])->group(__DIR__.'/../Routes/api.php');

        $this->manageBindings();

        $this->manageCommands();

        $this->publishAssets();

        $this->overrideModels();

        $this->manageAdminMenu();
    }

    /**
     * Manage the commands.
     */
    public function manageCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallDeliveryTimeSlot::class,
            ]);
        }
    }

    /**
     * Manage the bindings.
     */
    public function manageBindings(): void
    {
        $this->app->bind(BaseAdminOrderListener::class, DeliveryTimeSlotOrderListener::class);

        $this->app->bind(BaseOnepageController::class, OnepageController::class);

        $this->app->bind(BaseShopOrderListener::class, DeliveryTimeSlotShopOrderListener::class);
    }

    /**
     * Override the existing models.
     *
     * Another module may register its own order model after this one, so the slot relation used
     * by the order e-mails is also resolved on the core model every order model extends.
     */
    public function overrideModels(): void
    {
        $this->app->concord->registerModel(
            Order::class, DeliveryTimeSlotOrder::class
        );

        BaseOrder::resolveRelationUsing(
            'deliveryTimeSlotsOrders',
            fn ($order) => $order->hasOne(DeliveryTimeSlotsOrders::class, 'order_id')
        );
    }

    /**
     * Register the admin menu entries.
     *
     * The menu is only relevant to admin HTTP requests of an installed store, so the configuration
     * lookup is skipped in console and before installation, when `core_config` may not exist yet.
     */
    public function manageAdminMenu(): void
    {
        if (
            $this->app->runningInConsole()
            || ! file_exists(storage_path('installed'))
        ) {
            return;
        }

        try {
            $enabled = core()->getConfigData('delivery_time_slot.settings.general.enable_time_slot');
        } catch (\Throwable) {
            return;
        }

        if (! $enabled) {
            return;
        }

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/admin-menu.php',
            'menu.admin'
        );
    }

    /**
     * Publish the assets.
     */
    protected function publishAssets(): void
    {
        $this->publishes([
            __DIR__.'/../../publishable/themes' => public_path('themes'),
        ], 'public');
    }
}
