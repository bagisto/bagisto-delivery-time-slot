import { expect, type Page, type Response } from "@playwright/test";
import { uniqueSuffix, type Customer } from "./state";

/**
 * Assert a storefront request succeeded, reporting its status and body when it did not.
 */
export async function expectOk(response: Response): Promise<void> {
    if (response.ok()) {
        return;
    }

    const body = await response.text().catch(() => "");

    expect(response.ok(), `${response.request().method()} ${response.url()} answered ${response.status()}: ${body.slice(0, 500)}`).toBeTruthy();
}

export type Address = {
    country: string;
    state: string;
    city: string;
    postcode: string;
};

/**
 * Uttar Pradesh: the store's GST home state, so GST splits into CGST and SGST.
 */
export const INTRA_STATE_ADDRESS: Address = { country: "IN", state: "UP", city: "Noida", postcode: "201301" };

/**
 * Maharashtra: another Indian state, so GST applies as IGST.
 */
export const INTER_STATE_ADDRESS: Address = { country: "IN", state: "MH", city: "Mumbai", postcode: "400001" };

export function newCustomer(label: string): Customer {
    const suffix = uniqueSuffix();

    return {
        firstName: "Integration",
        lastName: `${label} ${suffix}`,
        email: `integration.${label.toLowerCase()}.${suffix}@example.com`,
        password: "Integration@123",
    };
}

export async function registerCustomer(page: Page, customer: Customer): Promise<void> {
    await page.goto("customer/register");

    await page.getByPlaceholder("First Name").fill(customer.firstName);
    await page.getByPlaceholder("Last Name").fill(customer.lastName);
    await page.getByPlaceholder("email@example.com").fill(customer.email);
    await page.getByPlaceholder("Password", { exact: true }).fill(customer.password);
    await page.getByPlaceholder("Confirm Password").fill(customer.password);

    const agreement = page.locator("#agreement");

    if (await agreement.count()) {
        await agreement.evaluate((element) => {
            if (! (element as HTMLInputElement).checked) {
                (element as HTMLInputElement).click();
            }
        });
    }

    await page.getByRole("button", { name: "Register" }).click();

    await expect(page).not.toHaveURL(/customer\/register/);
}

export async function loginCustomer(page: Page, customer: Customer): Promise<void> {
    await page.goto("customer/login");

    await page.getByPlaceholder("email@example.com").fill(customer.email);
    await page.getByPlaceholder("Password", { exact: true }).fill(customer.password);

    await page.getByRole("button", { name: "Sign In" }).click();

    await expect(page).not.toHaveURL(/customer\/login/);
}

/**
 * Add a product to the cart from its own page.
 */
export async function addToCart(page: Page, urlKey: string): Promise<void> {
    await page.goto(urlKey);

    const added = page.waitForResponse((response) => response.url().includes("/api/checkout/cart") && response.request().method() === "POST");

    await page.getByRole("button", { name: "Add To Cart" }).first().click();

    await expectOk(await added);
}

/**
 * Open the one-page checkout and fill a new billing address that is also used for shipping.
 */
export async function fillCheckoutAddress(page: Page, customer: Customer, address: Address): Promise<void> {
    await page.goto("checkout/onepage");

    await expect(page.getByPlaceholder("First Name")).toBeVisible();

    await page.getByPlaceholder("Company Name").fill("Integration Test");
    await page.getByPlaceholder("First Name").fill(customer.firstName);
    await page.getByPlaceholder("Last Name").fill(customer.lastName);
    await page.getByPlaceholder("email@example.com").fill(customer.email);
    await page.getByPlaceholder("Street Address").fill("1 Integration Road");

    await page.locator('select[name="billing.country"]').selectOption(address.country);
    await page.locator('select[name="billing.state"]').selectOption(address.state);

    await page.getByPlaceholder("City").fill(address.city);
    await page.getByPlaceholder("Zip/Postcode").fill(address.postcode);
    await page.getByPlaceholder("Telephone").fill("9876543210");

    const save = page.getByRole("button", { name: "Save" });

    if (await save.isVisible()) {
        await save.click();
    }
}

/**
 * Continue from the address to the shipping step.
 */
export async function proceedToShipping(page: Page): Promise<void> {
    const shippingRatesLoaded = page.waitForResponse(
        (response) => response.url().includes("/api/checkout/onepage/addresses") && response.request().method() === "POST",
    );

    await page.getByRole("button", { name: "Proceed" }).click();

    await expectOk(await shippingRatesLoaded);

    await expect(page.getByRole("heading", { name: "Shipping Method" })).toBeVisible();
}

/**
 * Choose the first open window in the delivery slot picker and return its time range.
 */
export async function chooseDeliverySlot(page: Page): Promise<string> {
    await expect(page.getByRole("heading", { name: "Delivery Time Slot" })).toBeVisible();

    const pill = page.locator('[data-dts="date-pill"]').first();

    await expect(pill).toBeVisible();

    await pill.click();

    const option = page.locator('[data-dts="time-option"][data-dts-full="false"]').first();

    await expect(option).toBeVisible();

    const stored = page.waitForResponse(
        (response) => response.url().includes("/api/checkout/onepage/delivery-time-slot") && response.request().method() === "POST",
    );

    await option.click();

    await expectOk(await stored);

    await expect(page.locator('[data-dts="time-option"][data-dts-selected="true"]')).toHaveCount(1);

    return (await option.locator("span").first().innerText()).trim();
}

/**
 * Choose a shipping method and wait until the cart stores it.
 */
export async function chooseShipping(page: Page, title = "Free Shipping"): Promise<void> {
    const stored = page.waitForResponse(
        (response) => response.url().includes("/api/checkout/onepage/shipping-methods") && response.request().method() === "POST",
    );

    await page.getByText(title).first().click();

    await expectOk(await stored);
}

/**
 * Choose a payment method (Cash On Delivery by default) and wait until the cart stores it.
 */
export async function choosePayment(page: Page, method = "cashondelivery"): Promise<void> {
    const label = page.locator(`label[for="${method}"]`).first();

    await expect(label).toBeVisible();

    const stored = page.waitForResponse(
        (response) => response.url().includes("/api/checkout/onepage/payment-methods") && response.request().method() === "POST",
    );

    await label.click();

    await expectOk(await stored);
}

/**
 * The grand total the checkout summary currently shows, as a number.
 */
export async function checkoutGrandTotal(page: Page): Promise<number> {
    const row = page.getByText("Grand Total", { exact: true }).first().locator("..");

    await expect(row).toContainText(/\d/);

    return parseFloat((await row.innerText()).replace(/[^\d.]/g, ""));
}

/**
 * Send a JSON POST from inside the page, with the session and CSRF token the storefront's own
 * requests carry, and return the raw response.
 */
export async function postFromPage(page: Page, path: string, body: object = {}): Promise<{ status: number; body: any }> {
    return page.evaluate(async ({ path, body }) => {
        const cookie = document.cookie.split("; ").find((entry) => entry.startsWith("XSRF-TOKEN="));

        const response = await fetch(path, {
            method: "POST",
            headers: {
                "Accept": "application/json",
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "X-XSRF-TOKEN": decodeURIComponent(cookie?.split("=")[1] ?? ""),
            },
            body: JSON.stringify(body),
        });

        const text = await response.text();

        let parsed: any = text;

        try {
            parsed = JSON.parse(text);
        } catch {}

        return { status: response.status, body: parsed };
    }, { path: `/${path}`, body });
}

/**
 * Place the order and return the path of the customer's order page.
 */
export async function placeOrder(page: Page): Promise<string> {
    const placed: Promise<Response> = page.waitForResponse(
        (response) => response.url().includes("/api/checkout/onepage/orders") && response.request().method() === "POST",
    );

    await page.getByRole("button", { name: "Place Order" }).click();

    await expectOk(await placed);

    await expect(page).toHaveURL(/checkout\/onepage\/success/);

    const link = page.getByRole("link", { name: /^\d+$/ }).first();

    await expect(link).toBeVisible();

    return new URL((await link.getAttribute("href"))!).pathname.replace(/^\//, "");
}

/**
 * The order id at the end of a customer order page path.
 */
export function orderIdFromPath(path: string): string {
    return path.split("/").pop()!;
}
