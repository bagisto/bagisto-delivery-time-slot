import { test as base, expect, type Browser, type BrowserContextOptions, type Page } from "@playwright/test";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";
import { loginAsAdmin } from "../utils/admin";
import { stubImageCache } from "../utils/image-cache";

const __dirname = path.dirname(fileURLToPath(import.meta.url));

export const ADMIN_STATE_PATH = path.resolve(__dirname, "../.state/integration-admin.json");

/**
 * Browser-side failures collected while a test runs.
 */
export class PageMonitor {
    readonly problems: string[] = [];

    /**
     * Server errors the test expects and asserts on itself.
     */
    private readonly allowed: RegExp[] = [];

    constructor(page: Page) {
        const origin = new URL(process.env.APP_URL ?? "http://localhost").origin;

        page.on("pageerror", (error) => {
            this.problems.push(`Uncaught error on ${page.url()}: ${error.message}`);
        });

        page.on("response", (response) => {
            const url = response.url();

            if (
                response.status() >= 500
                && url.startsWith(origin)
                && ! this.allowed.some((pattern) => pattern.test(url))
            ) {
                this.problems.push(`${response.status()} from ${response.request().method()} ${url}`);
            }
        });
    }

    /**
     * Accept server errors from URLs a test deliberately provokes.
     */
    allow(pattern: RegExp): void {
        this.allowed.push(pattern);
    }
}

/**
 * Open a page, retrying once when the connection itself fails (`net::ERR_*`). The store is served
 * through a tunnel that occasionally drops a connection; an application error is never retried.
 */
async function gotoWithNetworkRetry(page: Page, url: string): Promise<void> {
    try {
        await page.goto(url);
    } catch (error) {
        if (! String(error).includes("net::ERR_")) {
            throw error;
        }

        await page.goto(url);
    }
}

type Fixtures = {
    adminPage: Page;
    shopPage: Page;
    newShopPage: (options?: BrowserContextOptions) => Promise<Page>;
    monitors: PageMonitor[];
};

/**
 * Open a page in its own browser context, with the image cache stubbed and a monitor attached.
 */
async function openPage(browser: Browser, monitors: PageMonitor[], options: BrowserContextOptions = {}): Promise<Page> {
    const context = await browser.newContext(options);

    await stubImageCache(context);

    const page = await context.newPage();

    monitors.push(new PageMonitor(page));

    return page;
}

export const test = base.extend<Fixtures>({
    monitors: async ({}, use) => {
        const monitors: PageMonitor[] = [];

        await use(monitors);

        expect(
            monitors.flatMap((monitor) => monitor.problems),
            "browser errors or server errors raised while the test ran",
        ).toEqual([]);
    },

    adminPage: async ({ browser, monitors }, use) => {
        const page = await openPage(
            browser,
            monitors,
            fs.existsSync(ADMIN_STATE_PATH) ? { storageState: ADMIN_STATE_PATH } : {},
        );

        await gotoWithNetworkRetry(page, "admin/dashboard");

        if (page.url().includes("admin/login")) {
            await loginAsAdmin(page);

            await page.context().storageState({ path: ADMIN_STATE_PATH });
        }

        await use(page);

        await page.context().close();
    },

    shopPage: async ({ browser, monitors }, use) => {
        const page = await openPage(browser, monitors);

        await use(page);

        await page.context().close();
    },

    newShopPage: async ({ browser, monitors }, use) => {
        const pages: Page[] = [];

        await use(async (options = {}) => {
            const page = await openPage(browser, monitors, options);

            pages.push(page);

            return page;
        });

        for (const page of pages) {
            await page.context().close();
        }
    },
});

export { expect };
