# CHANGELOG for v2.5.2.0

This changelog consists of the bug & security fixes and new features being included in the releases listed below.

## **v2.5.2.0 (4th of December 2026)** - *Release*

* Compatible with Bagisto v2.5.2.
+ Added the Swahili (sw) locale, so the module ships every locale core does.
! The delivery slot is now booked from the order's own cart, so a Buy Now order or an order created by a payment webhook keeps the slot chosen at checkout and an order is never booked twice.
! Sorting the Time Slots grid by status no longer fails on PostgreSQL.
! The chosen slot is checked again when the order is placed, under a lock per slot so two simultaneous orders cannot both take its last place, so a slot that filled up, was deactivated, left the date window or was deleted after it was chosen can no longer be booked, and a crafted or non-numeric slot id is refused.
! Carts with only virtual or downloadable products no longer require a delivery slot, and an order request without a cart is left to the core redirect.
! The admin new-order email now shows the delivery slot.
! The Delivery Orders date filter now includes the start date of the range, and searching that grid no longer fails on PostgreSQL.
* The Delivery Orders grid shows the order number customers see (increment id), still linking to the order.
! Zip code ranges compare digit-only codes as numbers (a 100-2000 range now covers 300), bounds are limited to 20 digits, and the zip code mass actions validate their input.
* The admin menu skips its configuration lookup until the store is installed.
* Playwright suite updated for the 2.5.2 configuration comboboxes, with retries and a JSON report.
* CI runs on the webkul/bagisto:2.5.2 image.
