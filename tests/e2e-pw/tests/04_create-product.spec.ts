import { test } from "../setup";
import { createProduct } from "./pages/product-creation";

test.describe("Delivery Time Slot Module Test", async () => {
  /**
   * Create Product
   */
  test("Create product", async ({ adminPage }) => {
    await createProduct(adminPage);
  });
});
