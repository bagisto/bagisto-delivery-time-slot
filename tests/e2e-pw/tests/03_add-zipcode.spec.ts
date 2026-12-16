import { test } from "../setup";
import { addZipCodes } from "./pages/add-zipcodes";

test.describe("Delivery Time Slot Module Test", async () => {
    /**
     * Add Zip Codes
     */
    test("Create Zip Codes", async ({ adminPage }) => {
        await addZipCodes(adminPage);
    });
});