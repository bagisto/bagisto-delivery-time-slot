import { expect, type Page } from "@playwright/test";
import type { SeededProduct } from "./state";

export type ConfigValue = boolean | string | string[];

/**
 * Set a checkbox that Bagisto renders visually hidden behind a styled label. A programmatic click
 * fires the events Vue listens to, where `check({ force: true })` cannot click an element that has
 * no layout box.
 */
export async function setHiddenCheckbox(page: Page, selector: string, checked: boolean): Promise<void> {
    const box = page.locator(selector).first();

    await expect(box).toBeAttached();

    if ((await box.isChecked()) !== checked) {
        await box.evaluate((element) => (element as HTMLInputElement).click());
    }

    await expect(box).toBeChecked({ checked });
}

/**
 * Open a configuration section, set the given fields (keyed by input name) and save it.
 */
export async function saveConfiguration(page: Page, section: string, fields: Record<string, ConfigValue>): Promise<void> {
    await page.goto(`admin/configuration/${section}`);

    await page.waitForLoadState("networkidle");

    for (const [name, value] of Object.entries(fields)) {
        if (typeof value === "boolean") {
            await setHiddenCheckbox(page, `input[type="checkbox"][name="${name}"]`, value);

            continue;
        }

        const field = page.locator(`[name="${name}"]`).first();

        await expect(field).toBeAttached();

        const tag = await field.evaluate((element) => element.tagName.toLowerCase());

        if (tag === "select") {
            await field.selectOption(value);
        } else {
            await field.fill(value as string);
        }
    }

    await page.getByRole("button", { name: "Save Configuration" }).click();

    await expect(page.getByText("Configuration saved successfully").first()).toBeVisible();
}

/**
 * Fill a TinyMCE editor with real key events, so its model syncs back to the hidden textarea.
 */
async function fillTinymce(page: Page, iframeSelector: string, content: string): Promise<void> {
    await page.waitForSelector(iframeSelector);

    const body = page.frameLocator(iframeSelector).locator("body");

    await body.click();

    await body.pressSequentially(content);

    await expect(body).toContainText(content);
}

export type ProductOptions = {
    type?: "simple" | "virtual";
    name: string;
    sku: string;
    price: number;
    quantity: number;
    gst?: { rate: string; hsn: string };
};

/**
 * Create and publish a product through the admin catalogue, optionally with GST.
 */
export async function createProduct(page: Page, options: ProductOptions): Promise<SeededProduct> {
    await page.goto("admin/catalog/products");

    await page.getByRole("button", { name: /create product/i }).first().click();

    await page.locator('select[name="type"]').selectOption(options.type ?? "simple");
    await page.locator('select[name="attribute_family_id"]').selectOption("1");
    await page.locator('input[name="sku"]').fill(options.sku);

    await page.getByRole("button", { name: /save product/i }).first().click();

    await page.waitForURL("**/admin/catalog/products/edit/**");

    const id = page.url().match(/edit\/(\d+)/)![1];

    await page.waitForLoadState("networkidle");

    await page.locator("#product_number").fill(options.sku);
    await page.locator("#name").fill(options.name);

    await fillTinymce(page, "#short_description_ifr", `${options.name} short description.`);
    await fillTinymce(page, "#description_ifr", `${options.name} description.`);

    await page.locator("#price").fill(String(options.price));

    if ((options.type ?? "simple") === "simple") {
        await page.locator("#weight").fill("1");
    }

    await page.locator('input[name^="inventories"]').first().fill(String(options.quantity));

    for (const selector of ['input[name="channels[]"][type="checkbox"]', 'input[name="categories[]"][type="checkbox"]']) {
        if (await page.locator(selector).count()) {
            await setHiddenCheckbox(page, selector, true);
        }
    }

    if (options.gst) {
        await setHiddenCheckbox(page, 'input[name="gst_status"][type="checkbox"]', true);

        await page.locator("#gst_rate").selectOption(options.gst.rate);
        await page.locator("#hsn_code").fill(options.gst.hsn);
    }

    const urlKey = await page.locator("#url_key").inputValue();

    expect(urlKey).not.toBe("");

    await page.getByRole("button", { name: /save product/i }).first().click();

    await expect(page.getByText(/Product updated successfully/i).first()).toBeVisible();

    return {
        sku: options.sku,
        name: options.name,
        urlKey,
        price: options.price,
        id,
    };
}

function formatDateTime(date: Date): string {
    const pad = (value: number) => value.toString().padStart(2, "0");

    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:00`;
}

export type DealOptions = {
    price: number;
    groupSize: number;
    minQty?: number;
    maxQty?: number;
};

/**
 * Put a live group buy deal on an existing product: started yesterday, ending in a month.
 */
export async function createGroupBuyDeal(page: Page, productName: string, options: DealOptions): Promise<void> {
    const day = 24 * 60 * 60 * 1000;

    await page.goto("admin/group-buy/products/create");

    const searched = page.waitForResponse((response) => response.url().includes("group-buy/products/search") && response.ok());

    await page.getByRole("textbox", { name: /search product/i }).fill(productName);

    await searched;

    const row = page.locator("tr").filter({ hasText: productName }).first();

    await expect(row).toBeVisible();

    await row.locator("a.primary-button").first().click();

    const price = page.getByRole("textbox", { name: /group buy price/i });

    await expect(price).toBeVisible();

    await price.fill(String(options.price));

    await page.locator('input[name="start_date"]').fill(formatDateTime(new Date(Date.now() - day)));
    await page.locator('input[name="end_date"]').fill(formatDateTime(new Date(Date.now() + 30 * day)));

    await page.getByRole("textbox", { name: /minimum quantity/i }).fill(String(options.minQty ?? 1));
    await page.getByRole("textbox", { name: /maximum quantity/i }).fill(String(options.maxQty ?? 5));
    await page.getByRole("textbox", { name: /group size/i }).fill(String(options.groupSize));

    await setHiddenCheckbox(page, 'input[name="status"][type="checkbox"]', true);

    await page.getByRole("button", { name: /^save$/i }).first().click();

    await page.waitForURL("**/admin/group-buy/products");
}

/**
 * Set a flatpickr-backed input. The time pickers render a read-only alternate input, and the
 * picker reports a typed change only after a debounce, so the value goes through flatpickr itself.
 */
async function setPicker(page: Page, selector: string, value: string): Promise<void> {
    const input = page.locator(selector).last();

    await expect(input).toBeAttached();

    await input.evaluate((element, v) => (element as any)._flatpickr.setDate(v, true), value);
}

/**
 * Make sure a delivery window exists on a date: create the day on the Create Slots page, then add
 * the window through its Add Slot modal. A window left by a previous run is refused as overlapping,
 * which is accepted: the window is there either way.
 */
export async function ensureDeliverySlot(page: Page, date: string, start: string, end: string, quota: number): Promise<void> {
    await page.goto("admin/delivery/time-slot/create");

    await setPicker(page, 'input[name="delivery_date"]', date);

    await setHiddenCheckbox(page, 'input[type="checkbox"][name="status"]', true);

    await page.getByRole("button", { name: "Save", exact: true }).click();

    await page.waitForURL(`**/delivery/time-slot/${date}/edit`);

    await page.getByRole("button", { name: "Add Slot" }).click();

    await setPicker(page, 'input[name="start_time"]', start);
    await setPicker(page, 'input[name="end_time"]', end);

    await page.locator('input[name="time_delivery_quota"]').fill(String(quota));

    const saved = page.waitForResponse((response) => response.url().includes("time-slot/save") && response.request().method() === "POST");

    await page.locator("div.fixed.inset-0.overflow-y-auto").last().getByRole("button", { name: "Save", exact: true }).click();

    const response = await saved;

    if (response.status() === 422) {
        expect((await response.json()).message).toMatch(/overlaps an existing slot/i);

        return;
    }

    expect(response.status()).toBeLessThan(400);

    await expect(page.getByText("Delivery Time Slots Created Successfully.").first()).toBeVisible();
}

/**
 * ISO date (YYYY-MM-DD) a number of days from today.
 */
export function isoDate(daysFromToday: number): string {
    const date = new Date(Date.now() + daysFromToday * 24 * 60 * 60 * 1000);

    return [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, "0"),
        String(date.getDate()).padStart(2, "0"),
    ].join("-");
}
