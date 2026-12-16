import { expect, test } from "./fixtures";
import { saveConfiguration } from "./support/admin";
import { GSTIN } from "./support/constants";
import {
    addToCart,
    checkoutGrandTotal,
    expectOk,
    chooseDeliverySlot,
    choosePayment,
    chooseShipping,
    fillCheckoutAddress,
    INTRA_STATE_ADDRESS,
    loginCustomer,
    newCustomer,
    orderIdFromPath,
    placeOrder,
    proceedToShipping,
    registerCustomer,
} from "./support/shop";
import { requireState, writeState, type Customer } from "./support/state";
import type { Locator, Page } from "@playwright/test";

const DEAL_PRICE = 150;

/**
 * Open the group buy product and wait for the offer to load.
 */
async function openOffer(page: Page, urlKey: string): Promise<void> {
    const offer = page.waitForResponse((response) => response.url().includes("group-buy-product") && response.ok());

    await page.goto(urlKey);

    await offer;
}

/**
 * The card of the open group a customer started, on the group buy product page. The deal outlives
 * a single run, so groups from earlier runs are listed beside it.
 */
function groupStartedBy(page: Page, author: Customer): Locator {
    return page.locator("div.rounded-lg.border.p-4").filter({ hasText: `${author.firstName} ${author.lastName}` });
}

/**
 * Open an order in the admin panel and submit the invoice drawer with its default quantities.
 */
async function createInvoiceFromOrderPage(page: Page, orderId: string): Promise<void> {
    await page.goto(`admin/sales/orders/view/${orderId}`);

    await page.waitForLoadState("networkidle");

    await page.getByText("Invoice", { exact: true }).first().click();

    const submitted = page.waitForResponse((response) => response.url().includes(`admin/sales/invoices/create/${orderId}`) && response.request().method() === "POST");

    await page.getByRole("button", { name: "Create Invoice" }).click();

    await submitted;

    await page.waitForURL(new RegExp(`admin/sales/orders/view/${orderId}$`));
}

/**
 * Check out the group buy cart with a delivery slot, and return the order page path.
 */
async function checkoutGroupBuyCart(page: Page, customer: Customer): Promise<string> {
    await fillCheckoutAddress(page, customer, INTRA_STATE_ADDRESS);

    await proceedToShipping(page);

    await chooseDeliverySlot(page);
    await chooseShipping(page, "Free Shipping");
    await choosePayment(page);

    expect(await checkoutGrandTotal(page)).toBeCloseTo(DEAL_PRICE * 1.18, 2);

    return placeOrder(page);
}

test.describe.configure({ mode: "serial" });

test.describe("group buy together with delivery slots and GST", () => {
    test("a customer starts a group at the group price, taxed with GST and delivered in a slot", async ({ shopPage }) => {
        const { products } = requireState();

        const customer = newCustomer("Author");

        await registerCustomer(shopPage, customer);
        await loginCustomer(shopPage, customer);

        await openOffer(shopPage, products.groupBuy.urlKey);

        const added = shopPage.waitForResponse((response) => response.url().includes("/api/checkout/cart") && response.request().method() === "POST");

        await shopPage.getByRole("button", { name: /Buy - \$150\.00 Price & Create Group/ }).click();

        await expectOk(await added);

        const orderPath = await checkoutGroupBuyCart(shopPage, customer);

        writeState((state) => {
            state.customers.author = customer;
            state.orders.groupAuthor = orderPath;
        });

        await shopPage.goto("groups");

        await expect(shopPage.getByText(products.groupBuy.name).first()).toBeVisible();
    });

    test("a second customer joins the open group", async ({ shopPage }) => {
        const { customers, products } = requireState();

        const customer = newCustomer("Member");

        await registerCustomer(shopPage, customer);
        await loginCustomer(shopPage, customer);

        await openOffer(shopPage, products.groupBuy.urlKey);

        const groupCard = groupStartedBy(shopPage, customers.author);

        await expect(groupCard).toContainText("1 / 3");

        const added = shopPage.waitForResponse((response) => response.url().includes("/api/checkout/cart") && response.request().method() === "POST");

        await groupCard.getByRole("button", { name: "Buy Together" }).click();

        await expectOk(await added);

        const orderPath = await checkoutGroupBuyCart(shopPage, customer);

        writeState((state) => {
            state.customers.member = customer;
            state.orders.groupMember = orderPath;
        });

        await openOffer(shopPage, products.groupBuy.urlKey);

        await expect(groupCard).toContainText("2 / 3");
    });

    test("the admin order page shows the group, the delivery slot and GST side by side", async ({ adminPage }) => {
        const { orders, slot } = requireState();

        await adminPage.goto(`admin/sales/orders/view/${orderIdFromPath(orders.groupAuthor)}`);

        const groupPanel = adminPage.locator("p.p-2\\.5", { hasText: "Group Buy" }).locator("xpath=..");

        await expect(groupPanel).toContainText("Processing");

        await expect(adminPage.locator("p.p-2\\.5", { hasText: "Delivery Time Slot" })).toBeVisible();
        await expect(adminPage.getByText(`${slot!.start} - ${slot!.end}`).first()).toBeVisible();

        await expect(adminPage.getByText(`GST Registration No. ${GSTIN}`).first()).toBeVisible();

        await adminPage.goto("admin/group-buy/groups");

        await expect(adminPage).toHaveTitle("Group Buy");

        await adminPage.waitForLoadState("networkidle");
    });

    test("holding invoices for incomplete groups blocks only group orders", async ({ adminPage }) => {
        const { orders } = requireState();

        await saveConfiguration(adminPage, "group_buy/general", {
            "group_buy[general][settings][invoice_for_incomplete_group]": false,
        });

        try {
            await createInvoiceFromOrderPage(adminPage, orderIdFromPath(orders.groupAuthor));

            await expect(adminPage.getByText(/Cannot create invoice, relative group \(.+\) is not qualified\./).first()).toBeVisible();

            await expect(adminPage.getByText("Invoices (0)")).toBeVisible();

            await createInvoiceFromOrderPage(adminPage, orderIdFromPath(orders.intrastate));

            await expect(adminPage.getByText("Invoice created successfully").first()).toBeVisible();

            await expect(adminPage.getByText("Invoices (1)")).toBeVisible();
        } finally {
            await saveConfiguration(adminPage, "group_buy/general", {
                "group_buy[general][settings][invoice_for_incomplete_group]": true,
            });
        }
    });

    test("the invoice shows the GST details and the delivery slot, and prints", async ({ adminPage }) => {
        const { orders, slot } = requireState();

        await adminPage.goto(`admin/sales/orders/view/${orderIdFromPath(orders.intrastate)}`);

        const invoiceLink = adminPage.locator('a[href*="admin/sales/invoices/view/"]').first();

        await expect(invoiceLink).toBeVisible();

        const invoiceId = (await invoiceLink.getAttribute("href"))!.split("/").pop();

        await adminPage.goto(`admin/sales/invoices/view/${invoiceId}`);

        await expect(adminPage.getByText(`GST Registration No. ${GSTIN}`).first()).toBeVisible();
        await expect(adminPage.getByText(/SGST : \$9\.00/).first()).toBeVisible();
        await expect(adminPage.getByText(`${slot!.start} - ${slot!.end}`).first()).toBeVisible();

        const pdf = await adminPage.request.get(`admin/sales/invoices/print/${invoiceId}`);

        expect(pdf.status()).toBe(200);
        expect(pdf.headers()["content-type"]).toContain("application/pdf");
    });

    test("automatic invoicing at checkout still places orders (group buy's invoice listener)", async ({ adminPage, shopPage }) => {
        const { products } = requireState();

        await saveConfiguration(adminPage, "sales/payment_methods", {
            "sales[payment_methods][cashondelivery][generate_invoice]": true,
        });

        try {
            const customer = newCustomer("Autoinvoice");

            await registerCustomer(shopPage, customer);
            await loginCustomer(shopPage, customer);

            await addToCart(shopPage, products.gst.urlKey);

            await fillCheckoutAddress(shopPage, customer, INTRA_STATE_ADDRESS);

            await proceedToShipping(shopPage);

            await chooseDeliverySlot(shopPage);
            await chooseShipping(shopPage, "Free Shipping");
            await choosePayment(shopPage);

            const orderPath = await placeOrder(shopPage);

            await adminPage.goto(`admin/sales/orders/view/${orderIdFromPath(orderPath)}`);

            await expect(adminPage.getByText("Invoices (1)")).toBeVisible();
        } finally {
            await saveConfiguration(adminPage, "sales/payment_methods", {
                "sales[payment_methods][cashondelivery][generate_invoice]": false,
            });
        }
    });
});
