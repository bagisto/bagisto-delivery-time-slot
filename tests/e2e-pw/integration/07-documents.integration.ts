import { expect, test } from "./fixtures";
import { setHiddenCheckbox } from "./support/admin";
import { loginCustomer } from "./support/shop";
import { requireState, uniqueSuffix, writeState } from "./support/state";
import type { Page } from "@playwright/test";

const PDF = Buffer.from("%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF\n");

type Upload = { name: string; mimeType: string; buffer: Buffer };

/**
 * Fill and submit the admin document form for a document every customer can download.
 */
async function submitDocument(page: Page, name: string, file: Upload): Promise<void> {
    await page.goto("admin/documents/create");

    await page.waitForLoadState("networkidle");

    const nameInput = page.locator('input[name="name"]').first();

    await nameInput.fill(name);

    await expect(nameInput).toHaveValue(name);

    await page.locator('select[name="type"]').first().selectOption("product");
    await page.locator('textarea[name="description"]').first().fill("Shared by the integration suite.");
    await page.locator('input[name="path"]').first().fill("3");

    await setHiddenCheckbox(page, 'input[name="status"][type="checkbox"]', true);

    await page.locator('input[type="file"]').first().setInputFiles(file);

    await page.getByRole("button", { name: "Save Document" }).click();
}

test.describe.configure({ mode: "serial" });

test.describe("customer documents alongside group buy accounts", () => {
    test("the admin shares a product document with every customer", async ({ adminPage }) => {
        const name = `Integration Warranty ${uniqueSuffix()}`;

        await submitDocument(adminPage, name, { name: "warranty.pdf", mimeType: "application/pdf", buffer: PDF });

        await expect(adminPage.getByText("Document uploaded successfully").first()).toBeVisible();

        writeState((state) => {
            state.documents.shared = name;
        });
    });

    test("a file type outside the allowed list is refused", async ({ adminPage }) => {
        const name = `Integration Rejected ${uniqueSuffix()}`;

        await submitDocument(adminPage, name, { name: "notes.txt", mimeType: "text/plain", buffer: Buffer.from("plain text") });

        await expect(adminPage.getByText("Document uploaded successfully")).toHaveCount(0);

        await adminPage.goto("admin/documents");

        const search = adminPage.getByPlaceholder("Search", { exact: true }).filter({ visible: true });

        const searched = adminPage.waitForResponse((response) => response.url().includes("admin/documents?") && response.ok());

        await search.fill(name);
        await search.press("Enter");

        await searched;

        await expect(adminPage.locator("div.row").filter({ hasText: name })).toHaveCount(0);
    });

    test("the customer's account lists Documents next to Groups, and the shared file downloads", async ({ shopPage }) => {
        const { customers, documents, products } = requireState();

        await loginCustomer(shopPage, customers.author);

        await shopPage.goto("customer/account/profile");

        const navigation = shopPage.locator("#main");

        await expect(navigation.getByRole("link", { name: "Documents" }).first()).toBeVisible();
        await expect(navigation.getByRole("link", { name: "Groups" }).first()).toBeVisible();

        await shopPage.goto("customer/documents");

        await shopPage.waitForLoadState("networkidle");

        const row = shopPage.locator("div.row:visible").filter({ hasText: documents.shared });

        await expect(row.first()).toBeVisible();

        const download = shopPage.waitForEvent("download");

        await row.first().locator(".icon-download").click();

        expect((await download).suggestedFilename()).toMatch(/\.(pdf|zip)$/);

        await shopPage.goto("groups");

        await expect(shopPage.getByText(products.groupBuy.name).first()).toBeVisible();
    });
});
