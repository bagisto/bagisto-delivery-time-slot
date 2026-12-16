import { test } from "../setup";
import { createCustAccount } from "./pages/create-customer";

test.describe("Delivery Time Slot Module Test", async () => {
    /**
     * Create Customer Account
     */
    test("Create Customer", async ({ adminPage }) => {
        await createCustAccount(adminPage);
    });
});