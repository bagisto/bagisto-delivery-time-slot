import { expect, type Page } from "@playwright/test";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";
import {
    createDayWithSlot,
    gridRows,
    openDayPage,
    openDayRow,
    openModal,
    openSlotPage,
    setPicker,
    slotRow,
    testDate,
    toISO,
} from "./add-time-slot";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

/**
 * The list shows one row per delivery date with the standard datagrid toolbar.
 */
export async function listsOneRowPerDay(adminPage: Page) {
    const date = testDate(3);

    await createDayWithSlot(adminPage, date, "08:00", "10:00", "4");

    await openSlotPage(adminPage);

    await expect(
        adminPage.getByText("Filter", { exact: true }).first(),
    ).toBeVisible();

    const row = await openDayRow(adminPage, date);

    const weekday = new Date(`${date}T00:00:00`).toLocaleDateString("en-US", {
        weekday: "long",
    });

    await expect(row.getByText(weekday, { exact: true })).toBeVisible();
    await expect(row.getByText("Active", { exact: true })).toBeVisible();
}

/**
 * A whole day's windows can be copied onto another date from the day's row.
 */
export async function copyDayToAnotherDate(adminPage: Page) {
    const source = testDate(4);
    const target = testDate(5);

    await createDayWithSlot(adminPage, source, "09:00", "11:00", "5");

    const row = await openDayRow(adminPage, source);

    await row.locator("span.icon-copy").click();

    const modal = openModal(adminPage);

    await setPicker(modal.getByPlaceholder("Copy to date"), target);

    const submit = modal.getByRole("button", { name: "Copy Slots" });

    await expect(submit).toBeEnabled();
    await submit.click();

    await expect(adminPage.getByText(/slot\(s\) copied/).first()).toBeVisible();

    await openDayPage(adminPage, target);

    await expect(slotRow(adminPage, "09:00", "11:00")).toBeVisible();
}

/**
 * Bulk status change through the mass-action dropdown on a day's page.
 */
export async function bulkDeactivate(adminPage: Page) {
    const date = testDate(6);

    await createDayWithSlot(adminPage, date, "13:00", "15:00", "6");

    await slotRow(adminPage, "13:00", "15:00")
        .locator('label[for^="mass_action_select_record_"]')
        .click();

    await adminPage.getByRole("button", { name: "Select Action" }).click();

    /**
     * The Status entry's name also carries its sub-menu arrow glyph, so match it by prefix.
     */
    await adminPage.getByRole("link", { name: /^Status/ }).hover();
    await adminPage
        .getByRole("link", { name: "Deactivate", exact: true })
        .click();

    await adminPage.getByRole("button", { name: "Agree", exact: true }).click();

    await expect(
        adminPage.getByText(/Status updated for/).first(),
    ).toBeVisible();
    await expect(
        slotRow(adminPage, "13:00", "15:00").getByText("Inactive", {
            exact: true,
        }),
    ).toBeVisible();
}

/**
 * Changing the date on a day's page moves its windows to the new date.
 */
export async function moveDayToAnotherDate(adminPage: Page) {
    const source = testDate(8);
    const target = testDate(9);

    await createDayWithSlot(adminPage, source, "16:00", "18:00", "2");

    await setPicker(adminPage.locator('input[name="delivery_date"]'), target);

    await adminPage.getByRole("button", { name: "Save", exact: true }).click();

    await adminPage.waitForURL(`**/delivery/time-slot/${target}/edit`);

    await expect(slotRow(adminPage, "16:00", "18:00")).toBeVisible();

    const listed = adminPage.waitForResponse(
        (response) =>
            response.url().includes("delivery/time-slot?") &&
            ["xhr", "fetch"].includes(response.request().resourceType()),
    );

    await adminPage.goto(
        `admin/delivery/time-slot?filters[delivery_date]=${source}`,
    );

    expect((await (await listed).json()).records).toHaveLength(0);
}

/**
 * A slot with orders against it cannot be deleted — deleting would strip the slot from the
 * customer's order — so its row offers no delete action.
 *
 * Runs after the checkout specs, which is when a booked slot exists.
 */
export async function bookedSlotIsNotDeletable(adminPage: Page) {
    const filePath = path.resolve(__dirname, "../data/order.json");

    expect(
        fs.existsSync(filePath),
        "order.json is written by the checkout spec",
    ).toBeTruthy();

    const { orderId } = JSON.parse(fs.readFileSync(filePath, "utf-8"));

    await adminPage.goto("admin/delivery/time-delivery/orders");

    const row = gridRows(adminPage)
        .filter({
            has: adminPage.getByRole("link", {
                name: `#${orderId}`,
                exact: true,
            }),
        })
        .first();

    await expect(row).toBeVisible();

    /**
     * The grid renders the delivery date as "28 July 2027".
     */
    const dateText = ((await row.textContent()) ?? "").match(
        /(\d{1,2}\s+\w+\s+\d{4})/,
    )?.[1];

    expect(dateText, "delivery date shown on the grid").toBeTruthy();

    await openDayPage(adminPage, toISO(new Date(dateText as string)));

    const booked = gridRows(adminPage)
        .filter({ has: adminPage.locator(`a[href*="time_slot_id"]`) })
        .first();

    await expect(booked).toBeVisible();
    await expect(booked.locator("span.icon-delete")).toHaveCount(0);
}
