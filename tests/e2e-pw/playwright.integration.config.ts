import { defineConfig, devices } from "@playwright/test";
import dotenv from "dotenv";
import path from "path";
import { fileURLToPath } from "url";
import { findUpSync } from "find-up";

const __dirname = path.dirname(fileURLToPath(import.meta.url));

dotenv.config({ path: findUpSync(".env") });

/**
 * Cross-extension integration suite.
 *
 * Exercises Delivery Time Slot together with the Customer Document, Group Buy, GST and Product
 * Stock Alert extensions installed in the same store, plus the core flows they hook into. The specs
 * share one store and build on each other's data, so they run serially in file order.
 *
 * Run from this directory:
 *   npx playwright test --config=playwright.integration.config.ts
 *
 * Set MAILHOG_API_URL (for example http://127.0.0.1:8025) to also assert the e-mails the store
 * sends; without it those assertions are skipped.
 */
export default defineConfig({
    testDir: path.join(__dirname, "integration"),

    testMatch: "**/*.integration.ts",

    timeout: 3 * 60 * 1000,

    expect: { timeout: 20 * 1000 },

    outputDir: "./test-results/integration",

    fullyParallel: false,

    workers: 1,

    forbidOnly: !!process.env.CI,

    retries: 0,

    reportSlowTests: null,

    reporter: [
        ["list"],
        ["html", { outputFolder: "./playwright-report/integration", open: "never" }],
    ],

    use: {
        baseURL: `${process.env.APP_URL}/`.replace(/\/+$/, "/"),
        screenshot: { mode: "only-on-failure", fullPage: true },
        video: "retain-on-failure",
        trace: "retain-on-failure",
    },

    projects: [
        {
            name: "chromium",
            use: { ...devices["Desktop Chrome"] },
        },
    ],
});
