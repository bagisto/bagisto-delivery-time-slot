import path from "path";
import { fileURLToPath } from "url";
import type { BrowserContext } from "@playwright/test";

const __dirname = path.dirname(fileURLToPath(import.meta.url));

const PLACEHOLDER_PATH = path.resolve(__dirname, "../fixtures/placeholder.png");

/**
 * Bagisto generates the `/cache/**` image derivatives on demand through PHP.
 * In a throwaway CI container the source files are frequently absent, so every
 * one of the 25+ images on a listing page answers 404. A 404'd `<img>` has no
 * intrinsic size, which means Playwright's actionability check never settles
 * and `img[id^="image-"]` clicks hang until the test timeout.
 *
 * Serving the derivatives from a local placeholder keeps the elements sized and
 * clickable, and takes the repeated image generation off the single php-fpm
 * pool that the rest of the suite is waiting on.
 */
export async function stubImageCache(context: BrowserContext) {
    await context.route("**/cache/**", async (route) => {
        await route.fulfill({
            status: 200,
            contentType: "image/png",
            path: PLACEHOLDER_PATH,
        });
    });
}
