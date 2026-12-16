import { expect, test } from "./fixtures";
import { setHiddenCheckbox } from "./support/admin";
import { uniqueSuffix } from "./support/state";
import type { Page } from "@playwright/test";

/**
 * ACL keys granted to the restricted role: the dashboard to land on, and the areas each extension
 * adds. Bagisto's Bouncer refuses any admin route missing from the ACL map for such a role.
 */
const GRANTED = ["dashboard", "documents", "delivery_time_slot", "group_buy", "psa", "settings.gst"];

const PASSWORD = "Integration@123";

const PDF = Buffer.from("%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF\n");

/**
 * Sign in to the admin panel in a context of its own.
 */
async function loginAdmin(page: Page, email: string, password: string): Promise<void> {
    await page.goto("admin/login");

    await page.fill('input[name="email"]', email);
    await page.fill('input[name="password"]', password);
    await page.press('input[name="password"]', "Enter");

    await page.waitForURL("**/admin/dashboard");
}

test.describe.configure({ mode: "serial" });

test.describe("a restricted admin role granted every extension", () => {
    const email = `integration.staff.${uniqueSuffix()}@example.com`;

    const roleName = `Integration Extensions ${uniqueSuffix()}`;

    test("the admin creates the role and a user holding it", async ({ adminPage }) => {
        await adminPage.goto("admin/settings/roles/create");

        await adminPage.waitForLoadState("networkidle");

        await adminPage.locator('input[name="name"]').fill(roleName);
        await adminPage.locator('textarea[name="description"]').fill("Access to the five integrated extensions only.");

        await adminPage.locator('select[name="permission_type"]').selectOption("custom");

        for (const key of GRANTED) {
            await setHiddenCheckbox(adminPage, `input[type="checkbox"][name^="permissions"][value="${key}"]`, true);
        }

        await adminPage.getByRole("button", { name: "Save Role" }).click();

        await expect(adminPage.getByText("Roles Created Successfully").first()).toBeVisible();

        await adminPage.goto("admin/settings/users");

        await adminPage.getByRole("button", { name: "Create User" }).click();

        await adminPage.locator('input[name="name"]').fill("Integration Staff");
        await adminPage.locator('input[name="email"]').fill(email);
        await adminPage.locator('input[name="password"]').fill(PASSWORD);
        await adminPage.locator('input[name="password_confirmation"]').fill(PASSWORD);
        await adminPage.locator('select[name="role_id"]').selectOption({ label: roleName });

        await setHiddenCheckbox(adminPage, 'input[type="checkbox"][name="status"]', true);

        await adminPage.getByRole("button", { name: "Save User" }).click();

        await expect(adminPage.getByText("User created successfully.").first()).toBeVisible();
    });

    test("the restricted user reaches every extension page", async ({ newShopPage }) => {
        const page = await newShopPage();

        await loginAdmin(page, email, PASSWORD);

        for (const path of [
            "admin/documents",
            "admin/documents/create",
            "admin/delivery/time-slot",
            "admin/delivery/zipcodes",
            "admin/delivery/time-delivery/orders",
            "admin/group-buy/products",
            "admin/group-buy/groups",
            "admin/psa",
            "admin/settings/gst",
        ]) {
            const response = await page.goto(path);

            expect(response?.status(), path).toBe(200);
        }

        const sample = await page.request.get("admin/settings/gst/download-sample");

        expect(sample.status(), "GST sample CSV").toBe(200);
    });

    test("the restricted user can save a customer document", async ({ newShopPage }) => {
        const page = await newShopPage();

        await loginAdmin(page, email, PASSWORD);

        await page.goto("admin/documents/create");

        await page.waitForLoadState("networkidle");

        const name = `Integration Staff Document ${uniqueSuffix()}`;

        await page.locator('input[name="name"]').first().fill(name);
        await page.locator('select[name="type"]').first().selectOption("marketing");
        await page.locator('input[name="path"]').first().fill("2");

        await setHiddenCheckbox(page, 'input[name="status"][type="checkbox"]', true);

        await page.locator('input[type="file"]').first().setInputFiles({ name: "brochure.pdf", mimeType: "application/pdf", buffer: PDF });

        const stored = page.waitForResponse((response) => response.url().includes("admin/documents/store"));

        await page.getByRole("button", { name: "Save Document" }).click();

        expect((await stored).status()).toBeLessThan(400);

        await expect(page.getByText("Document uploaded successfully").first()).toBeVisible();
    });
});
