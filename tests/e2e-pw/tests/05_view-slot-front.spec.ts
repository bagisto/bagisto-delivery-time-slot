import { test } from "../setup";
import { viewSlotFrontStore } from "./pages/view-slot-frontstore";

test.describe("Delivery Time Slot Module Test", async () => {
    /**
     * View Slot in Front Store
     */
    test("View Slot in Front Store", async ({ adminPage }) => {
        await viewSlotFrontStore(adminPage);
    });
});
