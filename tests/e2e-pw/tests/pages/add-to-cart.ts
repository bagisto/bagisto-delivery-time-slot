import fs from "fs";
import path from "path";
import { expect } from "playwright/test";
import { fileURLToPath } from "url";
import { customerLogin } from "./cust-login";
import { openProductFromSearch } from "../../utils/storefront";

export async function addProductToCart(adminPage) {
    /**
     * @returns Product Data from JSON file
     */

    const __filename = fileURLToPath(import.meta.url);
    const __dirname = path.dirname(__filename);

    async function getProductData() {
        const filePath = path.resolve(__dirname, "../data/product.json");
        const rawData = fs.readFileSync(filePath, "utf-8");
        return JSON.parse(rawData);
    }
    const productName = (await getProductData()).name;

    await customerLogin(adminPage);

    /**
     * Search for the created product and open the first result.
     *
     * The bare `input[aria-label="Search products here"]` locator matched both the
     * desktop and mobile search boxes, which is a strict-mode violation.
     */
    await openProductFromSearch(adminPage, productName);
    await adminPage.waitForLoadState("networkidle");

    /**
     * Click the "Add To Cart" button
     */
    await adminPage.getByRole("button", { name: "Add To Cart" }).click();

    /**
     * Verify that the product was added to the cart successfully
     */
    await expect(adminPage.getByText("Item Added Successfully").first()).toBeVisible();
}
