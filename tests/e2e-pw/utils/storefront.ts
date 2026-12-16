import { expect } from "@playwright/test";

const NOT_FOUND_HINT =
    "No storefront search result for the product named in tests/data/product.json. " +
    "That file is only rewritten at the end of 04_create-product, so a failure there " +
    "leaves the previous run's product name behind and every downstream test searches " +
    "for a product this database never had. Fix 04_create-product first.";

/**
 * Open the first product in the storefront search results.
 *
 * Clicking the result directly would wait out the full test timeout when the
 * search returns nothing, which turns a dependency failure into an opaque
 * 90s hang. Asserting on the results first fails fast and says why.
 */
export async function openProductFromSearch(page, productName: string) {
    /**
     * The storefront renders two "Search products here" inputs — desktop and
     * mobile — and the hidden one isn't actionable, so always target the first.
     */
    const search = page.getByPlaceholder("Search products here").first();

    await search.fill(productName);
    await search.press("Enter");

    const results = page.locator('img[id^="image-"]');

    await expect(results.first(), NOT_FOUND_HINT).toBeVisible({
        timeout: 15 * 1000,
    });

    await results.first().click();
}
