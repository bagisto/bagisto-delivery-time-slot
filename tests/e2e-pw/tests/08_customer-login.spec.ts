import { test } from "../setup";
import { customerLogin } from "./pages/cust-login";

test.describe("Delivery Time Slot Module Test", async () => {
    /**
     * Customer Login
     */
    test("Customer Login", async ({ adminPage }) => {
        await customerLogin(adminPage);
    });
});