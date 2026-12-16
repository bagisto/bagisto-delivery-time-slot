import { test } from "../setup";
import { checkoutProduct } from "./pages/checkout";

test.describe("Delivery Time Slot Module Test", async () => {
    /**
     * Checkout Product
     */
    test("Checkout the product", async ({ adminPage }) => {
        await checkoutProduct(adminPage);
    });
});