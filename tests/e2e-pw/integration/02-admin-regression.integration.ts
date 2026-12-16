import { expect, test } from "./fixtures";
import { saveConfiguration } from "./support/admin";

/**
 * Every admin listing the five extensions add, next to the core pages they extend.
 */
const ADMIN_PAGES: { path: string; title: string }[] = [
    { path: "admin/dashboard", title: "Dashboard" },
    { path: "admin/sales/orders", title: "Orders" },
    { path: "admin/catalog/products", title: "Products" },
    { path: "admin/customers", title: "Customers" },
    { path: "admin/delivery/time-slot", title: "Time Slots" },
    { path: "admin/delivery/zipcodes", title: "Zip Codes" },
    { path: "admin/delivery/time-delivery/orders", title: "Delivery Orders" },
    { path: "admin/documents", title: "Documents" },
    { path: "admin/group-buy/products", title: "Group Buy Products" },
    { path: "admin/group-buy/groups", title: "Group Buy" },
    { path: "admin/settings/gst", title: "Goods and Services Tax" },
    { path: "admin/psa", title: "Product Stock Alerts" },
];

test.describe("admin panel with all five extensions", () => {
    for (const { path, title } of ADMIN_PAGES) {
        test(`${path} opens and loads its data`, async ({ adminPage }) => {
            const response = await adminPage.goto(path);

            expect(response?.status()).toBe(200);

            await expect(adminPage).toHaveTitle(title);

            await adminPage.waitForLoadState("networkidle");
        });
    }

    test("the sidebar lists every extension's menu", async ({ adminPage }) => {
        const menu = adminPage.locator("nav");

        for (const item of ["Delivery Time Slot", "Group Buy", "Documents", "Product Stock Alerts"]) {
            await expect(menu.getByText(item, { exact: true }).first()).toBeVisible();
        }
    });
});

test.describe("configuration pages keep every field type working", () => {
    /**
     * Navigate afresh rather than reload: a reload lets the browser restore the form controls'
     * previous state over what the page renders.
     */
    test("delivery settings survive a save (text and dropdown saved values)", async ({ adminPage }) => {
        await saveConfiguration(adminPage, "delivery_time_slot/settings", {
            "delivery_time_slot[settings][general][total_days]": "5",
            "delivery_time_slot[settings][general][time_format]": "12 hours",
        });

        await adminPage.goto("admin/configuration/delivery_time_slot/settings");

        const totalDays = adminPage.locator('input[name="delivery_time_slot[settings][general][total_days]"]');
        const timeFormat = adminPage.locator('select[name="delivery_time_slot[settings][general][time_format]"]');

        await expect(totalDays).toHaveValue("5");
        await expect(timeFormat).toHaveValue("12 hours");

        await saveConfiguration(adminPage, "delivery_time_slot/settings", {
            "delivery_time_slot[settings][general][total_days]": "7",
            "delivery_time_slot[settings][general][time_format]": "24 hours",
        });

        await adminPage.goto("admin/configuration/delivery_time_slot/settings");

        await expect(totalDays).toHaveValue("7");
        await expect(timeFormat).toHaveValue("24 hours");
    });

    test("SMTP fields show once the SMTP driver is chosen (fields depending on a dropdown)", async ({ adminPage }) => {
        await adminPage.goto("admin/configuration/emails/configure");

        await adminPage.locator('select[name="emails[configure][smtp][driver]"]').selectOption("smtp");

        await expect(adminPage.locator('input[name="emails[configure][smtp][host]"]')).toBeVisible();
        await expect(adminPage.locator('input[name="emails[configure][smtp][port]"]')).toBeVisible();
    });

    test("GST settings explain the GSTIN in plain text", async ({ adminPage }) => {
        await adminPage.goto("admin/configuration/sales/gst");

        await expect(adminPage.getByText(/cleartax\.in\/s\/know-your-gstin/).first()).toBeVisible();

        await expect(adminPage.getByText("<a href", { exact: false })).toHaveCount(0);
    });
});
