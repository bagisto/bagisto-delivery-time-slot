import { test } from "../setup";
import { configuration } from "./pages/configuration";

test.describe("Delivery Time Slot Module Test", async () => {
    /**
     * Configuration Setup
     */
    test("Delivery Time Slot", async ({ adminPage }) => {
        await configuration(adminPage);
    });
});