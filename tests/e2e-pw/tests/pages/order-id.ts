import { expect, type Locator, type Page } from "@playwright/test";

/**
 * The Sales > Orders grid row of an order, found by the increment id the storefront shows.
 */
export async function salesOrderRow(
    adminPage: Page,
    incrementId: string,
): Promise<Locator> {
    await adminPage.goto(`admin/sales/orders?search=${incrementId}`);

    const row = adminPage
        .locator("div.row:not(.datagrid-head)")
        .filter({
            has: adminPage.getByText(`#${incrementId}`, { exact: true }),
        })
        .first();

    await expect(row).toBeVisible();

    return row;
}
