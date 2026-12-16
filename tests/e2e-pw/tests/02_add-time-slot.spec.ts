import { test } from "../setup";
import { addTimeSlot, editTimeSlot, rejectsOverlappingSlot } from "./pages/add-time-slot";

test.describe("Delivery Time Slot Module Test", async () => {
    /**
     * Create a day on the Create Slots page, then add windows through its Add Slot modal.
     */
    test("Add Time Slot", async ({ adminPage }) => {
        await addTimeSlot(adminPage);
    });

    /**
     * Editing a window through its modal saves the new times.
     */
    test("Edit Time Slot", async ({ adminPage }) => {
        await editTimeSlot(adminPage);
    });

    /**
     * Overlapping windows on the same date are refused server-side.
     */
    test("Reject Overlapping Slot", async ({ adminPage }) => {
        await rejectsOverlappingSlot(adminPage);
    });
});
