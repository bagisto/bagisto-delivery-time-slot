import { test } from "../setup";
import {
    listsOneRowPerDay,
    copyDayToAnotherDate,
    bulkDeactivate,
    moveDayToAnotherDate,
    bookedSlotIsNotDeletable,
} from "./pages/slot-management";

test.describe("Delivery Time Slot Management", async () => {
    test("The list shows one row per delivery date", async ({ adminPage }) => {
        await listsOneRowPerDay(adminPage);
    });

    test("Copy a day's slots to another date", async ({ adminPage }) => {
        await copyDayToAnotherDate(adminPage);
    });

    test("Bulk deactivate through the mass-action dropdown", async ({ adminPage }) => {
        await bulkDeactivate(adminPage);
    });

    test("Changing a day's date moves its slots", async ({ adminPage }) => {
        await moveDayToAnotherDate(adminPage);
    });

    test("A booked slot cannot be deleted", async ({ adminPage }) => {
        await bookedSlotIsNotDeletable(adminPage);
    });
});
