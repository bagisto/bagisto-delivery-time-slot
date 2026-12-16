import { test } from "../setup";
import { checkSlotAvailability } from "./pages/check-slot-availability";

test.describe("Delivery Time Slot Module Test", async () => {
    /**
     * Check Slot Availability for Product
     */
    test("Check Slot Availability for Product", async ({ adminPage }) => {
        await checkSlotAvailability(adminPage);
    });
});
