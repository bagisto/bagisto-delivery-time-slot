import { test } from "../setup";
import { verifyDeliveryOrder } from "./pages/verify-delivery-order";

test.describe("Delivery Time Slot Module Test", async () => {
    /**
     * Verify Order details in Admin Panel
     */
    test("Verify Order details", async ({ adminPage }) => {
        await verifyDeliveryOrder(adminPage);
    });
}); 
