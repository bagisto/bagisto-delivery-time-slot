import { expect } from "@playwright/test";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

export async function verifyDeliveryOrder(adminPage) {
    /**
     * Go to the Delivery Orders page
     */
    await adminPage.goto("admin/delivery/time-delivery/orders");

    /**
     * Assert on the order number written by the checkout spec.
     *
     * The previous assertion looked for a hard-coded "Customer One", which does not hold: the
     * customer that actually checks out has no first or last name, so the grid's
     * CONCAT(first_name, ' ', last_name) column renders blank.
     */
    const filePath = path.resolve(__dirname, "../data/order.json");

    expect(
        fs.existsSync(filePath),
        "order.json is written by the checkout spec",
    ).toBeTruthy();

    const { orderId } = JSON.parse(fs.readFileSync(filePath, "utf-8"));

    await adminPage.goto("admin/delivery/time-delivery/orders");

    await expect(
        adminPage
            .getByRole("link", { name: `#${orderId}`, exact: true })
            .first(),
    ).toBeVisible();
}
