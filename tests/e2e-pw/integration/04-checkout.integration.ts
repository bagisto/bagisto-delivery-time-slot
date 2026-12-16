import type { Locator } from "@playwright/test";
import { expect, test } from "./fixtures";
import { saveConfiguration } from "./support/admin";
import { GSTIN } from "./support/constants";
import { requireMailCatcher, waitForMail } from "./support/mail";
import {
    addToCart,
    checkoutGrandTotal,
    chooseDeliverySlot,
    choosePayment,
    chooseShipping,
    fillCheckoutAddress,
    INTER_STATE_ADDRESS,
    INTRA_STATE_ADDRESS,
    loginCustomer,
    newCustomer,
    orderIdFromPath,
    placeOrder,
    postFromPage,
    proceedToShipping,
    registerCustomer,
} from "./support/shop";
import { requireState, writeState } from "./support/state";

const SELECT_SLOT_MESSAGE = "Please select a delivery slot to continue.";

/**
 * The visible totals row with this label and amount. The order page renders its totals twice, for
 * the desktop and the mobile layout, and only one of them is shown.
 */
function totalsRow(content: Locator, label: string, amount: string): Locator {
    const pattern = new RegExp(`^\\s*${label}\\s*${amount.replace(/[$.]/g, "\\$&")}\\s*$`);

    return content.locator("div.flex").filter({ hasText: pattern }).filter({ visible: true }).first();
}

test.describe.configure({ mode: "serial" });

test.describe("checkout with delivery slots, GST and group buy active together", () => {
    test("the order is refused on the server until a delivery slot is chosen, then placed with GST", async ({ shopPage }) => {
        const { products, slot } = requireState();

        const customer = newCustomer("Intrastate");

        await registerCustomer(shopPage, customer);
        await loginCustomer(shopPage, customer);

        await addToCart(shopPage, products.gst.urlKey);

        await fillCheckoutAddress(shopPage, customer, INTRA_STATE_ADDRESS);

        await proceedToShipping(shopPage);

        await expect(shopPage.getByText(SELECT_SLOT_MESSAGE).first()).toBeVisible();

        const refused = await postFromPage(shopPage, "api/checkout/onepage/orders");

        expect(refused.status).toBe(403);
        expect(refused.body.message).toBe(SELECT_SLOT_MESSAGE);

        const window = await chooseDeliverySlot(shopPage);

        expect(window).toBe(`${slot!.start} - ${slot!.end}`);

        await chooseShipping(shopPage, "Free Shipping");
        await choosePayment(shopPage);

        expect(await checkoutGrandTotal(shopPage)).toBeCloseTo(products.gst.price * 1.18, 2);

        const orderPath = await placeOrder(shopPage);

        writeState((state) => {
            state.customers.intrastate = customer;
            state.orders.intrastate = orderPath;
        });
    });

    test("the customer's order page shows the delivery slot, the GST split and core actions", async ({ shopPage, adminPage }) => {
        const { customers, orders, slot } = requireState();

        await saveConfiguration(adminPage, "sales/eu_withdrawal", {
            "sales[eu_withdrawal][general][enabled]": true,
        });

        try {
            await loginCustomer(shopPage, customers.intrastate);

            await shopPage.goto(orders.intrastate);

            const content = shopPage.locator("#main");

            await expect(content.getByText(`${slot!.start} - ${slot!.end}`).filter({ visible: true }).first()).toBeVisible();

            await expect(content.getByText(GSTIN).filter({ visible: true }).first()).toBeVisible();

            for (const [label, amount] of [["SGST", "$9.00"], ["CGST", "$9.00"], ["IGST", "$0.00"]]) {
                await expect(totalsRow(content, label, amount)).toBeVisible();
            }

            await expect(content.getByText(/HSN: 6109/).filter({ visible: true }).first()).toBeVisible();

            await expect(content.getByRole("link", { name: "Withdraw from Contract" }).filter({ visible: true }).first()).toBeVisible();
        } finally {
            await saveConfiguration(adminPage, "sales/eu_withdrawal", {
                "sales[eu_withdrawal][general][enabled]": false,
            });
        }
    });

    test("the admin order page shows the delivery slot and the GST details", async ({ adminPage }) => {
        const { orders, slot } = requireState();

        await adminPage.goto(`admin/sales/orders/view/${orderIdFromPath(orders.intrastate)}`);

        await expect(adminPage.locator("p.p-2\\.5", { hasText: "Delivery Time Slot" })).toBeVisible();
        await expect(adminPage.getByText(`${slot!.start} - ${slot!.end}`).first()).toBeVisible();

        await expect(adminPage.getByText(`GST Registration No. ${GSTIN}`).first()).toBeVisible();

        for (const label of ["SGST", "CGST", "IGST"]) {
            await expect(adminPage.getByText(label, { exact: true }).first()).toBeVisible();
        }

        await adminPage.goto("admin/delivery/time-delivery/orders");

        await expect(adminPage.getByRole("link", { name: `#${orderIdFromPath(orders.intrastate)}`, exact: true })).toBeVisible();
    });

    test("the order confirmation e-mail carries the GST breakdown", async ({ request }) => {
        requireMailCatcher();

        const { customers } = requireState();

        const mail = await waitForMail(request, customers.intrastate.email, /Order Confirmation/i);

        for (const text of ["SGST", "$9.00", "CGST", "IGST", "$118.00"]) {
            expect(mail.body).toContain(text);
        }
    });

    /**
     * Known conflict, kept by decision: GST and Delivery Time Slot both prepend their copies of the
     * order e-mails to the `shop` and `admin` view namespaces, and GST's provider is registered
     * later, so its copies win and the slot is missing from the created, invoiced, canceled and
     * refunded e-mails. `test.fail()` keeps it visible and reports it once it starts passing.
     */
    test("the order confirmation e-mail carries the delivery slot", async ({ request }) => {
        test.fail(true, "GST's prepended e-mail templates take precedence over Delivery Time Slot's.");

        requireMailCatcher();

        const { customers, slot } = requireState();

        const mail = await waitForMail(request, customers.intrastate.email, /Order Confirmation/i);

        expect(mail.body).toContain(slot!.date);
    });

    test("an inter-state order is taxed as IGST", async ({ shopPage }) => {
        const { products } = requireState();

        const customer = newCustomer("Interstate");

        await registerCustomer(shopPage, customer);
        await loginCustomer(shopPage, customer);

        await addToCart(shopPage, products.gst.urlKey);

        await fillCheckoutAddress(shopPage, customer, INTER_STATE_ADDRESS);

        await proceedToShipping(shopPage);

        await chooseDeliverySlot(shopPage);
        await chooseShipping(shopPage, "Free Shipping");
        await choosePayment(shopPage);

        expect(await checkoutGrandTotal(shopPage)).toBeCloseTo(products.gst.price * 1.18, 2);

        const orderPath = await placeOrder(shopPage);

        await shopPage.goto(orderPath);

        const content = shopPage.locator("#main");

        await expect(totalsRow(content, "IGST", "$18.00")).toBeVisible();
        await expect(totalsRow(content, "SGST", "$0.00")).toBeVisible();

        writeState((state) => {
            state.customers.interstate = customer;
            state.orders.interstate = orderPath;
        });
    });

    test("a virtual product checks out without a delivery slot", async ({ shopPage }) => {
        const { products } = requireState();

        const customer = newCustomer("Virtual");

        await registerCustomer(shopPage, customer);
        await loginCustomer(shopPage, customer);

        await addToCart(shopPage, products.virtual.urlKey);

        await fillCheckoutAddress(shopPage, customer, INTRA_STATE_ADDRESS);

        const saved = shopPage.waitForResponse(
            (response) => response.url().includes("/api/checkout/onepage/addresses") && response.request().method() === "POST",
        );

        await shopPage.getByRole("button", { name: "Proceed" }).click();

        expect((await saved).ok()).toBeTruthy();

        await expect(shopPage.getByRole("heading", { name: "Delivery Time Slot" })).toHaveCount(0);

        await choosePayment(shopPage, "moneytransfer");

        const orderPath = await placeOrder(shopPage);

        writeState((state) => {
            state.customers.virtual = customer;
            state.orders.virtual = orderPath;
        });
    });
});
