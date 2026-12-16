import { expect } from "@playwright/test";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";
import { salesOrderRow } from "./order-id";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

export async function verifySlotDetails(adminPage) {
    /**
     * The order placed by the checkout spec
     */
    const filePath = path.resolve(__dirname, "../data/order.json");

    expect(
        fs.existsSync(filePath),
        "order.json is written by the checkout spec",
    ).toBeTruthy();

    const { orderId } = JSON.parse(fs.readFileSync(filePath, "utf-8"));

    /**
     * Open Sales > Orders searched to that order
     */
    const row = await salesOrderRow(adminPage, orderId);

    /**
     * Open the order's details
     */
    await row.locator("span.icon-sort-right").first().click();

    await adminPage.waitForURL("**/admin/sales/orders/view/**");

    /**
     * Verify the presence of "Delivery Date/Day" in the order details
     */
    await expect(
        adminPage.getByText("Delivery Date/Day").first(),
    ).toBeVisible();
}
