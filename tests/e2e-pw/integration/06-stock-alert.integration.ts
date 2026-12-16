import { expect, test } from "./fixtures";
import { requireMailCatcher, waitForMail } from "./support/mail";
import {
    addToCart,
    checkoutGrandTotal,
    chooseDeliverySlot,
    choosePayment,
    chooseShipping,
    fillCheckoutAddress,
    INTRA_STATE_ADDRESS,
    loginCustomer,
    newCustomer,
    placeOrder,
    proceedToShipping,
    registerCustomer,
} from "./support/shop";
import { requireState, writeState } from "./support/state";

test.describe.configure({ mode: "serial" });

test.describe("stock alerts on a GST product with delivery slots", () => {
    test("a guest is not offered a stock alert, a customer can subscribe", async ({ shopPage }) => {
        const { products } = requireState();

        await shopPage.goto(products.outOfStock.urlKey);

        await expect(shopPage.getByRole("button", { name: "Notify me when available" })).toHaveCount(0);

        const customer = newCustomer("Alert");

        await registerCustomer(shopPage, customer);
        await loginCustomer(shopPage, customer);

        await shopPage.goto(products.outOfStock.urlKey);

        const subscribed = shopPage.waitForResponse((response) => response.url().includes("/psa/notify"));

        await shopPage.getByRole("button", { name: "Notify me when available" }).click();

        expect((await subscribed).ok()).toBeTruthy();

        await expect(shopPage.getByRole("button", { name: "Subscribed" })).toBeVisible();

        writeState((state) => {
            state.customers.alert = customer;
        });
    });

    test("restocking the product keeps its GST details and notifies the subscriber", async ({ adminPage }) => {
        const { customers, products } = requireState();

        await adminPage.goto(`admin/catalog/products/edit/${products.outOfStock.id}`);

        await adminPage.waitForLoadState("networkidle");

        await expect(adminPage.locator("#hsn_code")).toHaveValue("6505");

        await adminPage.locator('input[name^="inventories"]').first().fill("25");

        await adminPage.getByRole("button", { name: /save product/i }).first().click();

        await expect(adminPage.getByText(/Product updated successfully/i).first()).toBeVisible();

        await adminPage.goto(`admin/catalog/products/edit/${products.outOfStock.id}`);

        await expect(adminPage.locator("#hsn_code")).toHaveValue("6505");
        await expect(adminPage.locator("#gst_rate")).toHaveValue("18");

        await adminPage.goto("admin/psa");

        const row = adminPage.locator(".row").filter({ hasText: customers.alert.email });

        await expect(row.first()).toContainText("Notified");
    });

    test("the back-in-stock e-mail reaches the subscriber", async ({ request }) => {
        requireMailCatcher();

        const { customers, products } = requireState();

        const mail = await waitForMail(request, customers.alert.email, /back in stock/i);

        expect(mail.body).toContain(products.outOfStock.name);
    });

    test("the subscriber buys the restocked product with GST and a delivery slot", async ({ shopPage }) => {
        const { customers, products } = requireState();

        await loginCustomer(shopPage, customers.alert);

        await addToCart(shopPage, products.outOfStock.urlKey);

        await fillCheckoutAddress(shopPage, customers.alert, INTRA_STATE_ADDRESS);

        await proceedToShipping(shopPage);

        await chooseDeliverySlot(shopPage);
        await chooseShipping(shopPage, "Free Shipping");
        await choosePayment(shopPage);

        expect(await checkoutGrandTotal(shopPage)).toBeCloseTo(products.outOfStock.price * 1.18, 2);

        const orderPath = await placeOrder(shopPage);

        writeState((state) => {
            state.orders.restocked = orderPath;
        });
    });
});
