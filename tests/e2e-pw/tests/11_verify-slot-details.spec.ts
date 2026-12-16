import { test } from "../setup";
import { verifySlotDetails } from "./pages/verify-slot";

test.describe("Delivery Time Slot Module Test", async () => {
    /**
     * Verify Slot details in Order Details
     */
    test("Verify slot details in Order Details", async ({ adminPage }) => {
        await verifySlotDetails(adminPage);
    });
});
