# DeliveryTimeSlot Module

Bagisto **v2.5.2** module (module version v2.5.2.0) that lets admins define delivery **time slots** (date / day / start–end / quota / min‑prep‑days) and serviceable **zip‑code ranges**, and makes the customer pick a slot at checkout. The chosen slot is persisted against the order and surfaced in the customer's order view, the admin order and invoice pages, order emails, and an admin "Delivery Orders" datagrid. Self‑contained — it integrates with core Bagisto **only** through container bindings, konekt/concord model override, `view_render_event` injection and order email templates resolved through prepended `shop`/`admin` view namespaces (no core files edited, nothing published over core views; the checkout slot UI is injected at runtime, not a published blade override).

## Architecture Overview

```
Admin                                            Storefront (customer)
  Delivery › Time Slots (one row per date)         Product page
    v-time-slots: datagrid, copy, minimum days       event products.view.additional_actions.after
    v-day-slots: one date's slots, modal editor      → shop.default.product.delivery  (zip availability checker)
    → TimeSlotController                             → GET api/product/delivery-time-slot → ProductController
      → delivery_time_slots                        Checkout (onepage)
  Delivery › Zip Codes (datagrid + modal CRUD)       event shipping_methods.before
    → ZipCodeController                              → shop.default.checkout.slot  (v-delivery-time-slots date pills)
      → delivery_time_slots_zip_codes                  GET  …/delivery-time-slot/available   (slots + cart selection)
  Delivery › Delivery Orders (datagrid)                POST …/delivery-time-slot             (save slot, quota-checked)
                                                     ── MANDATORY-SLOT GATE ──
                                                     client: holds $parent.currentStep on 'shipping' until a slot is chosen
                                                     server: OnepageController@storeOrder → 403 if required & missing
  Order placed → checkout.order.save.after → Cart::recordOrderSlot() → delivery_time_slots_orders row
```

Integration is via four mechanisms, all in the service provider: **container bindings** (subclass + rebind core controllers/listeners), **concord `registerModel`** (override the Sales `Order` model, plus `resolveRelationUsing` on the core model), **`view_render_event` `addTemplate`** (inject UI without overriding core blades), and **prepended view namespaces** (`prependNamespace('admin'|'shop', …)` so the module's order email templates win over core's).

## Directory Structure

```
src/
├── Cart.php                                  # Plain service (not a Cart subclass): saveDeliveryMethod(), prepareDataForOrder(), recordOrderSlot()
├── Config/
│   ├── system.php                            # Core config group: enable_time_slot, total_days, time_format, error message
│   ├── acl.php                               # Admin ACL entries (delivery_time_slot.*); every admin route must be mapped here
│   ├── admin-menu.php                         # Admin menu entry (merged only when the feature is enabled)
│   └── vite.php                              # bagisto-vite viter registration ('delivery-time-slot' assets)
├── Console/Commands/
│   ├── InstallDeliveryTimeSlot.php           # php artisan delivery-time-slot:install (migrate + publish assets + optimize:clear)
├── Contracts/{DeliveryTimeSlots,DeliveryTimeSlotsOrders,ZipCode}.php   # concord contracts
├── Database/Migrations/
│   ├── 2020_..._create_delivery_time_slots_table.php          # status, delivery_date, delivery_day, start/end_time(text), minimum_time_required, time_delivery_quota
│   ├── 2020_..._create_delivery_time_slots_orders_table.php   # time_slot_id (set null on delete), order_id, customer_id, delivery_date/day, start/end_time
│   ├── 2023_..._alter_cart_table.php                          # adds cart.delivery_time_slots (selected slot id on the cart)
│   └── 2025_..._delivery_time_slots_zip_code.php              # zip_from, zip_to, status
├── DataGrids/Admin/
│   ├── TimeSlotDataGrid.php                  # Time Slots page: one row per delivery date
│   ├── DaySlotDataGrid.php                   # Day page: the slots of one date
│   ├── DeliveryOrdersDataGrid.php            # Orders-with-slots grid (customer_name escaped via e()); hidden time_slot_id filter
│   └── ZipCodeDataGrid.php
├── Enums/
│   └── TimeFormatEnum.php                    # '12 hours' / '24 hours' (stored time_format values) + options() for system.php
├── Helpers/
│   └── TimeSlot.php                          # getOrderTimeSlot(orderId): formats a placed order's slot for views
├── Http/
│   ├── Controllers/
│   │   ├── Admin/TimeSlotController.php       # index, create, storeDay, edit, updateDay, storeSlot, copy, deletes, mass actions, updateMinimumTime, deliveryOrders, legacy store
│   │   ├── Admin/ZipCodeController.php        # Zip CRUD + mass actions (numeric, at most 20 digits, zip_to gte zip_from)
│   │   ├── Shop/API/OnepageController.php     # OVERRIDE: getDeliveryTimeSlots, availableSlots, storeDeliveryTime, isBookable, isSlotRequired, storeOrder gate
│   │   └── Shop/API/ProductController.php     # getZipDeliverySlots (product-page availability by zip)
│   ├── Middleware/DeliveryTimeSlotMiddleware.php   # abort(404) when the feature is disabled (alias: delivery_time_slot)
│   └── Requests/{SlotRequest,CopySlotsRequest,DeliveryTimeSlotRequest}.php
├── Listeners/
│   ├── Shop/Order.php                         # afterCreated: recordOrderSlot(), then the customer email
│   └── Admin/Order.php                        # afterCreated: recordOrderSlot(), then the admin email
├── Models/                                    # DeliveryTimeSlots, DeliveryTimeSlotsOrders, ZipCode, Order (+ concord Proxies)
├── Providers/
│   ├── DeliveryTimeSlotServiceProvider.php    # The wiring hub (bindings, concord override, routes, view namespaces, asset publish — see Key Components)
│   ├── EventServiceProvider.php               # All view_render_event injections (see Integration Points)
│   └── ModuleServiceProvider.php              # konekt concord module (registers the 3 models)
├── Repositories/
│   ├── DeliveryTimeSlotsRepository.php        # getDayStatus, getIdsByDates, get/updateMinimumTimeRequired, findOverlapping, hasPastSlots + dateFormat() for system.php
│   ├── DeliveryTimeSlotsOrdersRepository.php  # getBookedCounts(slotIds) (one grouped query), countBooked(slotIds)
│   └── ZipCodeRepository.php                  # isServiceable(zipcode): digit-only values compare as numbers, anything else as text
├── Resources/
│   ├── lang/<23 locales>/app.php
│   └── views/
│       ├── admin/time-slots/{index,create,edit}.blade.php   # v-time-slots (dates grid, copy, minimum days) and v-day-slots (one date's slots)
│       ├── admin/time-slots/partials/day-form.blade.php     # v-delivery-day-form: date + status, shared by create and edit
│       ├── admin/timeslots/delivery-orders.blade.php       # Delivery Orders datagrid page
│       ├── admin/sales/timeslot.blade.php                  # Slot panel injected into the admin order view
│       ├── admin/sales/timeslot-inline.blade.php           # Slot line injected into the admin invoice view
│       ├── admin/zipcodes/index.blade.php                  # v-zip-codes: datagrid with create/edit modals
│       ├── admin/emails/orders/*.blade.php                  # Override core admin order emails (v2.5.2 core + one @include of the slot partial)
│       ├── emails/orders/delivery-slot.blade.php            # Shared slot block included by every email override
│       ├── components/{style,shop-style}.blade.php         # Admin CSS (Vite + inline) and storefront CSS
│       ├── components/{date,time}.blade.php                # Unused date/time pickers
│       ├── shop/default/checkout/slot.blade.php            # v-delivery-time-slots: checkout date pills + the client gate
│       ├── shop/default/product/delivery.blade.php         # v-available-delivery-slots: product-page zip availability cards
│       ├── shop/default/customers/account/orders/slot.blade.php   # Slot on the customer order view
│       └── shop/default/emails/orders/*.blade.php           # Override core shop order emails (v2.5.2 core + one @include of the slot partial)
└── Routes/
    ├── admin-routes.php                       # admin/delivery/* (slots + zipcodes), middleware ['admin','delivery_time_slot']
    └── api.php                                # api/checkout/onepage/* + api/product/* (shop API)
tests/
└── e2e-pw/                                    # Playwright: tests/ (13 sequential specs) + integration/ (8 specs with the other extensions)
```

## Key Components

### `Providers\DeliveryTimeSlotServiceProvider` — the wiring hub
- `register()`: merges `system.php`→`core`, `acl.php`→`acl`, `vite.php`→`bagisto-vite.viters`.
- `boot()`: aliases the `delivery_time_slot` middleware, registers `EventServiceProvider` + `ModuleServiceProvider` (concord), loads migrations/lang/views, prepends `Resources/views/admin` to the `admin` and `Resources/views/shop/default` to the `shop` view namespace, registers the `delivery-time-slot` anonymous component path, mounts the admin + api routes, `manageBindings()`, commands, `publishAssets()`, `overrideModels()`, and merges the admin menu **only when `enable_time_slot` is on** (skipped in the console and until `storage/installed` exists).
- `manageBindings()` (the container overrides — this is how the module hooks core without editing it):
  | Core abstract | Bound to | Why |
  |---|---|---|
  | `Webkul\Admin\Listeners\Order` | `Listeners\Admin\Order` | record the slot + admin order email |
  | `Webkul\Shop\Http\Controllers\API\OnepageController` | `…\Shop\API\OnepageController` | slot endpoints + mandatory-slot `storeOrder` gate |
  | `Webkul\Shop\Listeners\Order` | `Listeners\Shop\Order` | record the slot + customer email |
- `overrideModels()`: `concord->registerModel(Webkul\Sales\Contracts\Order, Models\Order)`, plus `Webkul\Sales\Models\Order::resolveRelationUsing('deliveryTimeSlotsOrders', …)` so the relation still works when another extension overrides the Order model.

### `Http\Controllers\Shop\API\OnepageController` (override of core onepage)
Inherits core `storeAddress`/`storeShippingMethod`/`storePaymentMethod` unchanged. Adds:
- `getDeliveryTimeSlots(): array` — builds the available-slot structure (status=1, date ≥ today + `minimum_time_required`, limited to the first `total_days` dates, Intl-formatted, with a per-slot booked `quota` counted in one grouped query). Returns `SlotsNotAvailable` + `message` when empty.
- `availableSlots(): JsonResponse` — `{success, message, slots, selected}` (selected = the cart's current `delivery_time_slots`). Consumed by the checkout component.
- `storeDeliveryTime(): JsonResponse` — saves the chosen slot to the cart; **403 unless `isBookable()`**.
- `isBookable(int $slotId): bool` — the slot is still on offer and its booked count is below `time_delivery_quota` (quota `0` is never bookable, `null` is unlimited).
- `isSlotRequired(): bool` — feature enabled, the cart has stockable items **and** slots are available. Virtual-only carts need no slot.
- `storeOrder()` — **server side of the mandatory-slot gate**: 403 if a slot is required and the cart has none, or the chosen one is no longer bookable. The check and `parent::storeOrder()` run under a cache lock per slot, so two simultaneous orders cannot both take the last place (409 when the lock times out).

### `Resources/views/shop/default/checkout/slot.blade.php` — `v-delivery-time-slots` (the checkout UI + client gate)
- Injected at `bagisto.shop.checkout.onepage.shipping_methods.before`; renders inside the core `v-checkout`, so `this.$parent` is the checkout component.
- Date pills with the selected date's windows beneath and remaining-capacity badges; fetches from `availableSlots`, pre-selects the cart's slot, POSTs the choice to `storeDeliveryTime`.
- **Client gate:** `$watch`es `$parent.currentStep`; once shipping is processed but no slot is chosen (and slots are required), it sets `currentStep` back to `'shipping'` so **payment stays hidden**. Selecting a slot sets `currentStep = 'payment'`. No-ops to "not gated" if slots aren't available, the feature is off, or `$parent` isn't the checkout component.

### `Cart` + `Listeners\Shop\Order` (order persistence)
- `Cart::saveDeliveryMethod($slot)` writes `cart.delivery_time_slots`; `prepareDataForOrder($order)` builds the slot-order payload from the **order's own cart**, so Buy Now orders and orders created by a payment webhook keep their slot.
- On `checkout.order.save.after`, whichever of `Listeners\Admin\Order` and `Listeners\Shop\Order` runs first calls `Cart::recordOrderSlot($order)`, which writes the `delivery_time_slots_orders` row once. Each listener then sends its own new-order email; neither calls `parent::afterCreated`.

### Admin `TimeSlotController` + `admin/time-slots/*`
- **Time Slots** (`index`): one datagrid row per delivery date, newest first, with slot count, bookings / capacity and status. Copy to another date, delete and bulk activate/deactivate/delete act on whole dates. The global minimum-days field (`time-slot/minimum-time`) is here too.
- **Create Slots** (`create` → `storeDay`): picks a date and status, then opens that date's page. A date is not stored on its own — it exists through its slots.
- **Day page** (`edit`): the date's slots, added and edited one at a time in a modal (`time-slot/save`, overlap-checked). Saving the page applies the status to every slot and moves them when the date changed; a move is refused when the target date has slots or any slot is booked.
- Past dates are locked; a booked slot cannot be deleted or have its quota set below its bookings.
- The legacy `POST admin/delivery/time-slot` (`store`) bulk endpoint is not used by the UI.

## Integration Points (view_render_event injections)

| Event | Template | Surface |
|---|---|---|
| `bagisto.admin.layout.head.after` | `…components.style` | admin CSS (icon font) |
| `bagisto.admin.sales.order.right_component.after` | `…admin.sales.timeslot` | slot panel on the admin **order** view |
| `bagisto.admin.sales.invoice.channel_name.after` | `…admin.sales.timeslot-inline` | slot line on the admin **invoice** view |
| `bagisto.shop.layout.head.after` | `…components.shop-style` | storefront CSS |
| `bagisto.shop.products.view.additional_actions.after` | `…shop.default.product.delivery` | product-page zip availability checker |
| `bagisto.shop.checkout.onepage.shipping_methods.before` | `…shop.default.checkout.slot` | **checkout slot picker** |
| `bagisto.shop.customers.account.orders.view.shipping_method.after` | `…shop.default.customers.account.orders.slot` | slot on the customer order view |

> Note: module view references include the `shop/default/` path segment (e.g. `delivery_time_slot::shop.default.checkout.slot`) — the views live under `Resources/views/shop/default/…`, and the namespace maps flatly.

## Routes

| Method | URI | Name | Controller |
|---|---|---|---|
| GET | `admin/delivery/time-slot` | `admin.timeslot.index` | `TimeSlotController@index` |
| POST | `admin/delivery/time-slot` | `admin.time_slot.store` | `@store` (legacy) |
| GET | `admin/delivery/time-slot/create` | `admin.time_slot.create` | `@create` |
| POST | `admin/delivery/time-slot/day` | `admin.time_slot.store_day` | `@storeDay` |
| GET | `admin/delivery/time-slot/{date}/edit` | `admin.time_slot.edit` | `@edit` |
| PUT | `admin/delivery/time-slot/{date}` | `admin.time_slot.update_day` | `@updateDay` |
| DELETE | `admin/delivery/time-slot/{date}` | `admin.time_slot.delete_day` | `@deleteDay` |
| POST | `admin/delivery/time-slot/save` | `admin.time_slot.save` | `@storeSlot` |
| DELETE | `admin/delivery/time-slot/slot/{id}` | `admin.time_slot.delete` | `@deleteSlot` |
| POST | `admin/delivery/time-slot/slots/mass-delete` | `admin.time_slot.slots.mass_delete` | `@massDeleteSlots` |
| POST | `admin/delivery/time-slot/slots/mass-update-status` | `admin.time_slot.slots.mass_update_status` | `@massUpdateSlotsStatus` |
| POST | `admin/delivery/time-slot/copy` | `admin.time_slot.copy` | `@copy` |
| POST | `admin/delivery/time-slot/minimum-time` | `admin.time_slot.minimum_time` | `@updateMinimumTime` |
| POST | `admin/delivery/mass-delete` | `admin.time_slot.mass_delete` | `@massDelete` (whole dates) |
| POST | `admin/delivery/mass-update-status` | `admin.time_slot.mass_update_status` | `@massUpdateStatus` (whole dates) |
| GET | `admin/delivery/time-delivery/orders` | `admin.timeslot.delivery.orders` | `@deliveryOrders` |
| (GET/POST/PUT/DELETE) | `admin/delivery/zipcodes…` | `admin.delivery_time_slot.zipcodes.*` | `ZipCodeController` |
| GET | `api/checkout/onepage/delivery-time-slot/available` | `shop.checkout.onepage.delivery_time_slot.available` | `OnepageController@availableSlots` |
| POST | `api/checkout/onepage/delivery-time-slot` | `shop.checkout.onepage.delivery_time_slot.store` | `@storeDeliveryTime` |
| GET | `api/product/delivery-time-slot` | `shop.delivery_time_slot.zipcode.check` | `ProductController@getZipDeliverySlots` |

Admin routes use `['admin','delivery_time_slot']` middleware (the latter 404s when disabled). Core onepage routes (`addresses`, `shipping-methods`, `payment-methods`, `orders`) are served by the **bound** module `OnepageController`.

## Data Flow

### Checkout (mandatory slot → payment)
```
address → shipping method chosen → core shows payment step (currentStep='payment')
  → slot.blade watcher: slots required & none chosen → currentStep := 'shipping' (payment hidden)
  → customer picks a slot → POST storeDeliveryTime (quota-checked) → cart.delivery_time_slots set
  → slot.blade: currentStep := 'payment' → payment revealed
  → Place Order → OnepageController@storeOrder: 403 if required & missing or no longer bookable, else parent → order created
  → checkout.order.save.after → Cart::recordOrderSlot() → delivery_time_slots_orders row
```

### Product-page availability
```
GET api/product/delivery-time-slot?zipcode=NNNNN
  → ProductController: zip in an active [zip_from..zip_to] range?  (serviceability gate only — slots are not per-zip)
  → reuses getDeliveryTimeSlots() → {success, slots}
```

## Configuration

System config group **`delivery_time_slot.settings.general`** (Admin › Configure › Delivery Time Slot › Settings; channel‑based):

| Key | Type | Purpose |
|---|---|---|
| `enable_time_slot` | boolean | Master on/off (gates menu, middleware, checkout/server gate) |
| `total_days` | text (int) | How many upcoming delivery **dates** to show |
| `time_format` | select | `12 hours` / `24 hours` display (`TimeFormatEnum` values) |
| `time_slot_error_message` | textarea (locale) | Message when no slot is available |

The lead time (`minimum_time_required`) is stored on every slot and edited globally on the Time Slots page.

## Artisan Commands

```bash
php artisan delivery-time-slot:install     # migrate (package path) + vendor:publish --force (assets only) + optimize:clear
```

## Publishing / View Overrides

`publishAssets()` publishes only the built **assets** (`publishable/themes` → `public/themes`, tag `public`). The **order email templates** are not published: `boot()` calls `prependNamespace('admin', Resources/views/admin)` and `prependNamespace('shop', Resources/views/shop/default)`, so `admin/emails/orders/*` and `shop/default/emails/orders/*` override the core `admin::`/`shop::emails.orders.*` views directly (an active theme's views are still searched first). Those 11 files are the only paths under the two directories that match a core view — keep it that way, or any new file there becomes an accidental override. Each is the v2.5.2 core email plus one `@include('delivery_time_slot::emails.orders.delivery-slot', ['order' => …])`; re-base on core when Bagisto changes them. Copies published by earlier versions to `resources/views/vendor/{shop,admin}/emails/orders/` can be deleted. Nothing overrides the checkout, order, invoice or shipment pages — those are injected via events.

## Dependencies

- **konekt/concord ^1.18** — module/model registration (`registerModel` to override the Sales `Order`).
- **Bagisto core packages** (not edited): `Shop` (onepage controllers, listeners, checkout views), `Checkout` (Cart facade/model), `Sales` (Order, OrderRepository), `Admin` (order listener, datagrid, layout events), `Payment`, `Shipping`, `DataGrid`, `Customer`, `Core`.
- Laravel 13 / PHP 8.4+ with `intl`. The checkout/product Vue components are inline; the admin CSS and icon fonts are built with Vite (`npm run build` writes to `public/themes/delivery-time-slot/build` of the Bagisto root found above the package, or `BAGISTO_ROOT`; copy it into `publishable/themes/delivery-time-slot/build` before committing).

## Testing

- **Playwright e2e** in `tests/e2e-pw/` — 13 **sequential, stateful** specs under `tests/` (config → add slot → zipcode → product → front views → customer → login → cart → checkout → verify slot/order → slot management) with page objects under `tests/pages/`. Run: `cd tests/e2e-pw && npm install && npm run install:browsers && npm test` (`test:slots`, `test:checkout`, `test:headed`, `test:ui`, `test:debug`, `report` also exist). `APP_URL` comes from the Bagisto root `.env`; admin login is `admin@example.com` / `admin123`.
  - The suite assumes a **clean DB** (create-customer / add-slot are sequential and data-dependent); selectors use stable `data-dts` hooks.
- **Integration suite** in `tests/e2e-pw/integration/` — 8 specs that run the module together with Group Buy, GST, Product Stock Alert and Customer Document. Run: `npx playwright test --config=playwright.integration.config.ts`. Those extensions are sold separately, so CI does not run it; set `MAILHOG_API_URL` to assert emails.
- **CI** — `.github/workflows/playwright.yml` runs the 13 specs against the `webkul/bagisto:2.5.2` image on MySQL, MariaDB and PostgreSQL. `.github/scripts/boot-bagisto.sh` boots the image and installs the package from the checkout; it also works locally.
- **No PHPUnit/Pest suite** for this module. Deterministic checks during development use `php artisan view:cache`, `route:list`, `tinker --execute="view()->exists(…)/trans(…)"`, and `php -l`.

## Development Notes

- **Module‑only constraint:** all changes stay inside this package; integration is via bindings/events/concord at runtime — never edit core, never publish a checkout override.
- View references carry the `shop/default/` segment because the views live there; admin views are flat under `admin/`.
- The checkout gate couples to core `v-checkout` internals via `this.$parent` (optional‑chained); if a future core release restructures the checkout component tree it degrades to "not gated" (server `storeOrder` still enforces).
- `trans()`/`@lang` everywhere; 23 locales — add new keys to every locale.

## Known Pitfalls / Open Items

- **Provider order:** `DeliveryTimeSlotServiceProvider` must come after Bagisto's providers in `bootstrap/providers.php`. Loaded earlier (as Composer auto-discovery would), Sales registers its own `Order` model last and wins. Do not add `extra.laravel.providers` to `composer.json`.
- **Alphanumeric zip codes:** `ZipCodeRepository::isServiceable()` compares digit-only values as numbers and anything else as text, but the admin form only accepts numeric bounds, so alphanumeric postal codes cannot be configured.
- **Binding conflict with Group Buy:** Group Buy also binds `OnepageController`; whichever provider registers last wins, and when it is Group Buy the server-side `storeOrder` gate does not run.
- **Emails and Delivery Orders ignore `time_format`** — emails print the raw `Y-m-d` / `HH:MM:SS` values and the datagrid uses `G:i`.
- **Email override precedence:** another extension that prepends its own copies of the order emails and registers later wins. With GST installed the slot is missing from the created/invoiced/canceled/refunded emails (the integration spec marks this `test.fail`).
- **The admin shipment view has no slot output.**
- **Nested view render events:** the product-page zip check and the checkout slot picker fire their own `view_render_event` hooks inside an outer one. Core's `ViewRenderEventManager` clears the outer event's params when the nested one renders, so another extension's template rendered after ours on the same event receives none.
