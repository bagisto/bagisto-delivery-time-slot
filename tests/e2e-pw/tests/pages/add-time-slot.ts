import {
    expect,
    type Locator,
    type Page,
    type Response,
} from "@playwright/test";

/**
 * ISO date (YYYY-MM-DD) offset from today.
 */
export function getDateISO(offset: number = 0): string {
    const d = new Date();

    d.setDate(d.getDate() + offset);

    return toISO(d);
}

/**
 * Local ISO date (YYYY-MM-DD) of a Date.
 */
export function toISO(d: Date): string {
    return [
        d.getFullYear(),
        String(d.getMonth() + 1).padStart(2, "0"),
        String(d.getDate()).padStart(2, "0"),
    ].join("-");
}

/**
 * A per-run day offset.
 *
 * A date that already holds a window refuses an overlapping one, so a date reused across runs
 * fails the add-slot assertions. This is random across a wide range, resolved once per worker.
 * Tests within a run stay distinct via `index`.
 */
const RUN_OFFSET = 60 + Math.floor(Math.random() * 2000);

/**
 * A far-future date reserved for one test, clear of anything the store already holds.
 */
export function testDate(index: number): string {
    return getDateISO(RUN_OFFSET + index * 3);
}

/**
 * Set a flatpickr-backed input. The time pickers render a read-only alternate input, and the
 * picker reports a typed change only after a debounce, so the value goes through flatpickr itself.
 */
export async function setPicker(input: Locator, value: string) {
    await expect(input).toBeAttached();

    await input.evaluate(
        (element, v) => (element as any)._flatpickr.setDate(v, true),
        value,
    );
}

/**
 * The open modal. Its content mounts only while open, so at most one matches.
 */
export function openModal(adminPage: Page): Locator {
    return adminPage.locator("div.fixed.inset-0.overflow-y-auto").last();
}

/**
 * Datagrid rows, without the header and loading placeholders.
 */
export function gridRows(adminPage: Page): Locator {
    return adminPage.locator("div.row:not(.datagrid-head):not(:has(.shimmer))");
}

/**
 * Opens the Time Slots page and waits for it to boot.
 */
export async function openSlotPage(adminPage: Page) {
    await adminPage.goto("admin/delivery/time-slot");

    await expect(
        adminPage.getByRole("link", { name: "Create Slots" }),
    ).toBeVisible();
}

/**
 * Opens the Time Slots grid filtered to one delivery date, so its row is the only one listed.
 */
export async function openDayRow(
    adminPage: Page,
    date: string,
): Promise<Locator> {
    await adminPage.goto(
        `admin/delivery/time-slot?filters[delivery_date]=${date}`,
    );

    const row = gridRows(adminPage).first();

    await expect(row).toBeVisible();
    await expect(gridRows(adminPage)).toHaveCount(1);

    return row;
}

/**
 * Opens one delivery date's page.
 */
export async function openDayPage(adminPage: Page, date: string) {
    await adminPage.goto(`admin/delivery/time-slot/${date}/edit`);

    await expect(
        adminPage.getByRole("button", { name: "Add Slot" }),
    ).toBeVisible();
}

/**
 * Creates a delivery day through the Create Slots page, which lands on that day's page.
 *
 * The page is opened with `goto`, which waits for the load event the admin app mounts on. A
 * click on the Create Slots link returns before that, and on a slow server the form had not
 * rendered within the assertion timeout.
 */
export async function createDay(adminPage: Page, date: string) {
    await adminPage.goto("admin/delivery/time-slot/create");

    await expect(adminPage.locator('input[name="delivery_date"]')).toHaveValue(
        "",
    );

    await setPicker(adminPage.locator('input[name="delivery_date"]'), date);

    await adminPage.getByRole("button", { name: "Save", exact: true }).click();

    await adminPage.waitForURL(`**/delivery/time-slot/${date}/edit`);

    await expect(
        adminPage.getByRole("button", { name: "Add Slot" }),
    ).toBeVisible();
}

/**
 * Fills and saves the slot modal on a day's page.
 */
export async function submitSlot(
    adminPage: Page,
    start: string,
    end: string,
    quota: string,
): Promise<Response> {
    const modal = openModal(adminPage);

    await setPicker(modal.locator('input[name="start_time"]'), start);
    await setPicker(modal.locator('input[name="end_time"]'), end);

    await modal.locator('input[name="time_delivery_quota"]').fill(quota);

    const saved = adminPage.waitForResponse(
        (response) =>
            response.request().method() === "POST" &&
            response.url().includes("delivery/time-slot/save"),
    );

    await modal.getByRole("button", { name: "Save", exact: true }).click();

    return saved;
}

/**
 * Adds a window to the day page that is open.
 */
export async function addSlot(
    adminPage: Page,
    start: string,
    end: string,
    quota = "3",
) {
    await adminPage.getByRole("button", { name: "Add Slot" }).click();

    expect((await submitSlot(adminPage, start, end, quota)).status()).toBe(200);

    /**
     * The modal animates out with its own Save button, which would clash with the page's.
     */
    await expect(openModal(adminPage)).toHaveCount(0);

    await expect(slotRow(adminPage, start, end)).toBeVisible();
}

/**
 * The row of one window on the day page.
 */
export function slotRow(adminPage: Page, start: string, end: string): Locator {
    return gridRows(adminPage)
        .filter({ hasText: start })
        .filter({ hasText: end });
}

/**
 * Creates a day with one window on it.
 */
export async function createDayWithSlot(
    adminPage: Page,
    date: string,
    start = "09:00",
    end = "12:00",
    quota = "5",
) {
    await createDay(adminPage, date);

    await addSlot(adminPage, start, end, quota);
}

/**
 * Main flow: create a day, add two windows, then edit one's times.
 */
export async function addTimeSlot(adminPage: Page) {
    const date = testDate(1);

    await createDayWithSlot(adminPage, date, "09:00", "12:00", "5");

    await addSlot(adminPage, "14:00", "17:00", "3");

    await expect(gridRows(adminPage)).toHaveCount(2);
}

/**
 * Editing a window through its modal saves the new times.
 */
export async function editTimeSlot(adminPage: Page) {
    const date = testDate(7);

    await createDayWithSlot(adminPage, date, "09:00", "12:00", "5");

    await slotRow(adminPage, "09:00", "12:00")
        .locator("span.icon-edit")
        .click();

    expect((await submitSlot(adminPage, "10:00", "13:00", "4")).status()).toBe(
        200,
    );

    await expect(slotRow(adminPage, "10:00", "13:00")).toBeVisible();
    await expect(slotRow(adminPage, "09:00", "12:00")).toHaveCount(0);
}

/**
 * The server refuses a window that overlaps one already on the same date.
 */
export async function rejectsOverlappingSlot(adminPage: Page) {
    const date = testDate(2);

    await createDayWithSlot(adminPage, date, "09:00", "12:00", "5");

    await adminPage.getByRole("button", { name: "Add Slot" }).click();

    await submitSlot(adminPage, "10:00", "13:00", "2");

    await expect(
        adminPage.getByText(/overlaps an existing slot/i).first(),
    ).toBeVisible();
}
