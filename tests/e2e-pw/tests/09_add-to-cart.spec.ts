import { test } from "../setup";
import { addProductToCart } from "./pages/add-to-cart";

test.describe("Delivery Time Slot Module Test", async () => {
    /**
     * Add Product to Cart
     */
    test("Add to cart", async ({ adminPage }) => {
        await addProductToCart(adminPage);
    });
});