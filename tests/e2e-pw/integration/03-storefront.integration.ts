import { expect, test } from "./fixtures";
import { addToCart, fillCheckoutAddress, INTRA_STATE_ADDRESS, loginCustomer, newCustomer, registerCustomer } from "./support/shop";
import { requireState, writeState } from "./support/state";

test.describe("storefront with all five extensions", () => {
    test("home, search and every seeded product page render", async ({ shopPage }) => {
        const { products } = requireState();

        expect((await shopPage.goto(""))?.status()).toBe(200);

        expect((await shopPage.goto(`search?query=${encodeURIComponent("Integration")}`))?.status()).toBe(200);

        for (const product of Object.values(products)) {
            const response = await shopPage.goto(product.urlKey);

            expect(response?.status(), product.urlKey).toBe(200);

            await expect(shopPage.getByRole("heading", { name: product.name, level: 1 })).toBeVisible();
        }
    });

    test("a guest sees the delivery check and is asked to log in for the group buy offer", async ({ shopPage }) => {
        const { groupBuy } = requireState().products;

        await shopPage.goto(groupBuy.urlKey);

        await expect(shopPage.getByRole("heading", { name: "Check Delivery Availability" })).toBeVisible();

        await expect(shopPage.getByRole("heading", { name: "Group Buy", exact: true })).toBeVisible();

        await expect(shopPage.getByRole("button", { name: "Login Here" })).toBeVisible();
    });

    test("a customer sees the delivery check, the group buy offer and GST on the same product page", async ({ shopPage }) => {
        const { groupBuy } = requireState().products;

        const customer = newCustomer("Browser");

        await registerCustomer(shopPage, customer);
        await loginCustomer(shopPage, customer);

        writeState((state) => {
            state.customers.browser = customer;
        });

        const offer = shopPage.waitForResponse((response) => response.url().includes("group-buy-product") && response.ok());

        await shopPage.goto(groupBuy.urlKey);

        await offer;

        await expect(shopPage.getByRole("heading", { name: "Check Delivery Availability" })).toBeVisible();

        await expect(shopPage.getByRole("button", { name: /Price & Create Group/i })).toBeVisible();

        await expect(shopPage.getByText("(Excluded GST - 18%)").first()).toBeVisible();
    });

    test("an out-of-stock product offers a stock alert and keeps the delivery check", async ({ shopPage }) => {
        const { customers, products } = requireState();

        await loginCustomer(shopPage, customers.browser);

        await shopPage.goto(products.outOfStock.urlKey);

        await expect(shopPage.getByRole("button", { name: "Notify me when available" })).toBeVisible();

        await expect(shopPage.getByRole("heading", { name: "Check Delivery Availability" })).toBeVisible();
    });

    test("the checkout cart summary stays visible on a phone", async ({ newShopPage }) => {
        const { customers, products } = requireState();

        const phone = await newShopPage({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });

        await loginCustomer(phone, customers.browser);

        await addToCart(phone, products.gst.urlKey);

        await fillCheckoutAddress(phone, customers.browser, INTRA_STATE_ADDRESS);

        /**
         * The theme shows a separate summary on phones (`hidden max-md:block`); a storefront
         * stylesheet re-declaring `.hidden` after the theme's kept it hidden.
         */
        const mobileSummary = phone.locator("div.hidden.max-md\\:block").filter({ hasText: "Cart Summary" });

        await expect(mobileSummary).toBeVisible();

        await expect(mobileSummary).toContainText(products.gst.name);
    });
});
