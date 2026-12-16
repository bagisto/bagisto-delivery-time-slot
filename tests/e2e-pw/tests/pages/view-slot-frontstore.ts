import { expect } from "@playwright/test";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";
import { openProductFromSearch } from "../../utils/storefront";

export async function viewSlotFrontStore(adminPage) {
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
    const product = await getProductData();
    
    /**
     * Go to the home page
     */
    await adminPage.goto("");

    /**
     * Search for the created product and open the first result.
     */
    await openProductFromSearch(adminPage, product.name);

    /**
     * Verify that the "Check Delivery Availability" option is visible
     */
    await expect(
        adminPage.getByText("Check Delivery Availability")
    ).toBeVisible();
}
