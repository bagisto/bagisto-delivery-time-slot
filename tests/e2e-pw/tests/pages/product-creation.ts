import { expect } from "@playwright/test";
import { fillInTinymce } from "../../utils/tinymc";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const randomID = Date.now();
function getRandomNumber(min: number, max: number): string {
    return Math.floor(Math.random() * (max - min + 1) + min).toString();
}

/**
 * Picks a value from Bagisto 2.4.9's custom attribute dropdown.
 *
 * These are not `<select>` elements: the control is a clickable `div[name="…"]` with a hidden
 * input holding the value, and the options live in a searchable panel rendered as the next
 * sibling. `selectOption()` therefore cannot drive them.
 */
async function selectAttributeOption(page, attribute: string, label?: string) {
    const toggle = page.locator(`div[name="${attribute}"]`).first();

    await toggle.scrollIntoViewIfNeeded();
    await toggle.click();

    const panel = toggle.locator("xpath=following-sibling::div[1]");
    await panel.waitFor({ state: "visible" });

    if (label) {
        await panel.getByPlaceholder("Search").fill(label);
    }

    // any valid value will do, so take the first option the panel offers
    await panel.locator("div.cursor-pointer").first().click();

    await expect(toggle).toBeVisible();
}

export async function createProduct(page) {
    /**
     * Navigate to Products
     */
    await page.goto("admin/catalog/products");

    /**
     * Start creating a new product. The page renders a placeholder button until Vue mounts the
     * create form, and a click on the placeholder does nothing, so retry until the modal opens.
     */
    const createButton = page.getByRole("button", { name: "Create Product" });
    const modalTitle = page.getByText("Create New Product");

    await expect(async () => {
        if (!(await modalTitle.isVisible())) {
            await createButton.click();
        }

        await expect(modalTitle).toBeVisible({ timeout: 2000 });
    }).toPass({ timeout: 30000 });

    /**
     * Fill basic product info
     */
    await page.locator('select[name="type"]').selectOption("Simple");
    await page.locator('select[name="attribute_family_id"]').selectOption("1");

    const skuCode = `SP${randomID}`;
    await page.locator('input[name="sku"]').fill(skuCode);
    await page.getByRole("button", { name: "Save Product" }).click();
    await page.waitForLoadState("networkidle");
    /**
     * Fill detailed product info
     */
    await page.waitForTimeout(4000);
    const productName = `MEN T-SHIRT ${randomID}`;
    await page.waitForTimeout(5000);
    await page.locator("#name").fill(productName);

    await selectAttributeOption(page, "color", "Red");
    await selectAttributeOption(page, "size", "S");

    /**
     * Description and metadata
     */
    await fillInTinymce(
        page,
        "#short_description_ifr",
        "Test short description"
    );
    await fillInTinymce(page, "#description_ifr", "Test description");
    await page.locator("#meta_title").fill("This is Meta Title");
    await page.locator("#meta_keywords").fill("Meta Keywords");
    await page.locator("#meta_description").fill("Meta Description");

    /**
     * Pricing and weight
     */
    const price = getRandomNumber(100, 5000);
    const cost = (0.2 * +price).toFixed(2);
    const special = (0.1 * +cost).toFixed(2);
    const weight = getRandomNumber(10, 100);

    await page.locator("#price").fill(price);
    await page.locator("#cost").fill(cost);
    await page.locator("#special_price").fill(special);
    await page.locator("#weight").fill(weight);

    await page.locator('input[name="inventories\\[1\\]"]').fill("22");

    /**
     * Save the product
     */
    await page.getByRole("button", { name: "Save Product" }).click();
     await expect(
            page.getByText("Product updated successfully").first()
    ).toBeVisible();


    const productData = {
        name: productName,
    };

   const dirPath = path.resolve(__dirname, "../data");
  if (!fs.existsSync(dirPath)) {
    fs.mkdirSync(dirPath, { recursive: true });
  }

  const filePath = path.resolve(dirPath, "product.json");
  fs.writeFileSync(filePath, JSON.stringify(productData, null, 2));


  return productName;
}
