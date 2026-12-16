import { test } from "./fixtures";
import { createGroupBuyDeal, createProduct, ensureDeliverySlot, isoDate, saveConfiguration } from "./support/admin";
import { GSTIN } from "./support/constants";
import { resetState, uniqueSuffix, writeState } from "./support/state";

test.describe.configure({ mode: "serial" });

test.describe("store set up with all five extensions enabled", () => {
    test.beforeAll(() => {
        resetState();
    });

    test("every extension is enabled and configured from the admin panel", async ({ adminPage }) => {
        await saveConfiguration(adminPage, "delivery_time_slot/settings", {
            "delivery_time_slot[settings][general][enable_time_slot]": true,
            "delivery_time_slot[settings][general][total_days]": "7",
            "delivery_time_slot[settings][general][time_format]": "24 hours",
        });

        await saveConfiguration(adminPage, "group_buy/general", {
            "group_buy[general][settings][status]": true,
            "group_buy[general][settings][group_count]": "5",
            "group_buy[general][settings][worktext]": "Buy together with other customers and unlock a lower group price.",
            "group_buy[general][settings][invoice_for_incomplete_group]": true,
        });

        await saveConfiguration(adminPage, "sales/gst", {
            "sales[gst][general][status]": true,
            "sales[gst][general][gst_in]": GSTIN,
            "sales[gst][general][production_from]": "UP",
            "sales[gst][general][gst_rates]": "5,11,18",
            "sales[gst][general][product_price]": "external",
            "sales[gst][general][display]": true,
            "sales[gst][general][show_gst_on_order]": true,
        });

        await saveConfiguration(adminPage, "general/psa", {
            "general[psa][settings][enable]": true,
        });

        await saveConfiguration(adminPage, "customer_document/general", {
            "customer_document[general][settings][status]": true,
            "customer_document[general][settings][size]": "5",
            "customer_document[general][settings][allowed_extensions]": "pdf,jpg,jpeg,png",
        });
    });

    test("a GST product is added to the catalogue", async ({ adminPage }) => {
        const suffix = uniqueSuffix();

        const product = await createProduct(adminPage, {
            name: `Integration GST Shirt ${suffix}`,
            sku: `int-gst-${suffix}`,
            price: 100,
            quantity: 500,
            gst: { rate: "18", hsn: "6109" },
        });

        writeState((state) => {
            state.products.gst = product;
        });
    });

    test("a GST product with a live group buy deal is added", async ({ adminPage }) => {
        const suffix = uniqueSuffix();

        const product = await createProduct(adminPage, {
            name: `Integration Group Jacket ${suffix}`,
            sku: `int-group-${suffix}`,
            price: 200,
            quantity: 500,
            gst: { rate: "18", hsn: "6201" },
        });

        await createGroupBuyDeal(adminPage, product.name, { price: 150, groupSize: 3, minQty: 1, maxQty: 5 });

        writeState((state) => {
            state.products.groupBuy = product;
        });
    });

    test("a virtual product is added", async ({ adminPage }) => {
        const suffix = uniqueSuffix();

        const product = await createProduct(adminPage, {
            type: "virtual",
            name: `Integration Gift Voucher ${suffix}`,
            sku: `int-virtual-${suffix}`,
            price: 50,
            quantity: 500,
        });

        writeState((state) => {
            state.products.virtual = product;
        });
    });

    test("an out-of-stock GST product is added", async ({ adminPage }) => {
        const suffix = uniqueSuffix();

        const product = await createProduct(adminPage, {
            name: `Integration Sold Out Cap ${suffix}`,
            sku: `int-oos-${suffix}`,
            price: 80,
            quantity: 0,
            gst: { rate: "18", hsn: "6505" },
        });

        writeState((state) => {
            state.products.outOfStock = product;
        });
    });

    test("delivery windows are open for the coming days", async ({ adminPage }) => {
        const slot = { date: isoDate(2), start: "06:00", end: "07:30" };

        await ensureDeliverySlot(adminPage, slot.date, slot.start, slot.end, 500);

        writeState((state) => {
            state.slot = slot;
        });
    });
});
