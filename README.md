# Bagisto Delivery Time Slot

Laravel Delivery Time Slot lets a store offer scheduled delivery.

![Version](https://img.shields.io/badge/Version-v2.5.2.0-green)
![Bagisto](https://img.shields.io/badge/Bagisto-v2.5.2-blue)

## Contents

- [Introduction](#introduction)
  - [For administrators](#for-administrators)
  - [For customers](#for-customers)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Console commands](#console-commands)
- [Building the assets](#building-the-assets)
- [License](#license)

## Introduction

Laravel Delivery Time Slot lets a store offer scheduled delivery. The admin defines the dates it
delivers on and the time windows within each date, each with its own capacity, and the customer
chooses one of those windows during checkout — before picking a shipping method.

The chosen slot follows the order everywhere it matters: the customer sees it on their order page
and in the confirmation email, and the admin sees it on the order and invoice screens and in a
dedicated Delivery Orders listing. Product pages also carry a pincode check so a shopper can see
whether the store delivers to them, and which windows are open, before adding to the cart.

Slot management is built around the way a delivery schedule is actually run: the listing shows one
row per date so a busy month stays readable, each date opens on its own page where its slots are
added and edited one at a time, and a day's schedule can be copied onto another date. Bookings and past dates are protected — a slot that customers have already booked cannot
be deleted or have its capacity cut below what is taken, and dates that have passed are read only.

### For administrators

- Delivery dates listed newest first, each with its slot count, bookings and capacity.
- Filter the list by delivery date and status.
- Add a delivery date, then the time windows on it; a window that overlaps another is refused.
- Copy a whole day's windows onto another date.
- Each slot saves on its own, so a failure never disturbs the others.
- Bulk activate, deactivate or delete from the mass-action menu.
- Per-slot capacity with a live booked count, and a link through to the orders that booked it.
- Past dates are locked — no editing, no deleting.
- A slot with bookings cannot be deleted, and its quota cannot be set below the number already
  booked; deactivating is the way to retire it.
- Delivery Orders listing with search, filters and sorting.
- Serviceable pincode ranges, managed as their own listing.
- Granular ACL permissions for viewing, editing, deleting, settings and zip codes.
- Configurable from the admin: enable or disable the feature, how many upcoming dates to
  show, 12- or 24-hour display, and the message shown when nothing is available.

### For customers

- Choose a delivery date and time at checkout, shown above the shipping method.
- Remaining capacity per window; full windows cannot be selected.
- The order cannot be placed without a slot while slots are available.
- Pincode availability check on the product page, listing the windows open for that area.
- The selected slot appears on the customer's order page and in order emails.
- Mobile friendly — the date picker scrolls horizontally and the layout adapts to small screens.

> **Note:** the pincode check on the product page is informational. It tells the shopper whether the
> store delivers to their area, but it does not by itself restrict checkout.

## Requirements

| Requirement | Version | Notes |
| --- | --- | --- |
| Bagisto | `v2.5.2` | |
| PHP | `8.4` or higher | |

## Installation

1. Require the package from the Bagisto root:

   ```bash
   composer require bagisto/laravel-delivery-time-slot
   ```

2. Register the service provider **last** in `bootstrap/providers.php`:

   ```php
   Webkul\DeliveryTimeSlot\Providers\DeliveryTimeSlotServiceProvider::class,
   ```

   The package is deliberately not auto-discovered: it overrides the core order model, so it has to
   load after Bagisto's own providers.

3. Run the installer:

   ```bash
   php artisan delivery-time-slot:install
   ```

   The installer runs the module's migrations, publishes its assets to
   `public/themes/delivery-time-slot` and clears the caches. The order email templates are loaded from
   the package itself, so nothing is written to `resources/views`.

Then enable the module as described in [Configuration](#configuration).

## Configuration

The settings live under **Configure → Delivery Time Slot → Settings**. They are saved per channel.
No slots are offered until **Display Total Days** is saved.

| Field | Controls |
| --- | --- |
| Enable | Turns the delivery time slot feature on or off |
| Display Total Days | How many upcoming delivery dates to show |
| Display Time Format | 12-hour or 24-hour display |
| Error Message | The message shown when no slot is available |

The **Minimum days required in order processing for shipment** lead time is set on the
**Delivery Time Slot → Time Slots** page.

## Console commands

| Command | Purpose |
| --- | --- |
| `delivery-time-slot:install` | Runs the migrations, publishes the assets, and clears the caches |

## Building the assets

The package ships prebuilt assets, so a normal install needs no Node. To rebuild them after changing
`src/Resources/assets`:

```bash
npm install
npm run build
```

The build writes to `public/themes/delivery-time-slot/build` of the Bagisto application above the
package. Set `BAGISTO_ROOT` when the package is cloned outside one.

## License

Released under the [MIT License](LICENSE).
