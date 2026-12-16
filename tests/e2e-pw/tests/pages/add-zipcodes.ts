import { expect } from "@playwright/test";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

export async function addZipCodes(adminPage) {
    /**
     * Open the Zip Codes page
     */
    await adminPage.goto("admin/delivery/zipcodes");

    /**
     * Click the "Create New" button, which opens the create modal
     */
    await adminPage.getByRole("button", { name: "Create New" }).click();

    await adminPage.locator('input[name="zip_from"]').waitFor({ state: "visible" });
    await adminPage.locator('input[name="zip_to"]').waitFor({ state: "visible" });

    /**
     * Fill the zip code details
     */
    let from = Math.floor(1 + Math.random() * 99999); // 1–99999
    let to = Math.floor(1 + Math.random() * 99999); // 1–99999

    /**
     * Ensure 'from' is less than 'to'
     */
    if (from > to) {
        [from, to] = [to, from]; // swap values
    }

    /**
     * Convert to string and fill the input fields
     */
    const randomZipfrom = from.toString();
    const randomZipto = to.toString();

    await adminPage.locator('input[name="zip_from"]').fill(randomZipfrom);
    await adminPage.locator('input[name="zip_to"]').fill(randomZipto);

    /**
     * Store the zip code range in a JSON file for later use
     */
    const zipData = {
        zip_from: randomZipfrom,
        zip_to: randomZipto,
    };

    const dirPath = path.resolve(__dirname, "../data");
    if (!fs.existsSync(dirPath)) {
        fs.mkdirSync(dirPath, { recursive: true });
    }

    const filePath = path.resolve(dirPath, "zipcode.json");
    fs.writeFileSync(filePath, JSON.stringify(zipData, null, 2));

    /**
     * Select Status as "Active"
     */
    await adminPage.locator('select[name="status"]').selectOption("1");

    /**
     * Click the "Save Zip Code" button
     */
    await adminPage.getByRole("button", { name: "Save Zip Code" }).click();

    /**
     * Verify the "Zip Code created successfully" message is visible on the screen
     */
    await expect(adminPage.getByText("Zip Code created successfully.").first()).toBeVisible();
}
