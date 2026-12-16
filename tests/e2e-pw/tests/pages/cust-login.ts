import { expect } from "@playwright/test";
import custData from "../pages/test-data.json" assert { type: "json" };

export async function customerLogin(adminPage) {
    /**
     * Open the sign-in page directly
     */
    await adminPage.goto("customer/login");

    /**
     * Fill the email, password fields
     */
    await adminPage
        .getByRole("textbox", { name: "Email" })
        .fill(custData.email);
    await adminPage
        .getByRole("textbox", { name: "Password", exact: true })
        .fill(custData.password);

    /**
     * Submit the sign-in form
     */
    await adminPage.getByRole("button", { name: "Sign In" }).click();

    /**
     * Verify that the login was successful: the store redirects away from the sign-in page
     */
    await adminPage.waitForURL((url) => ! url.pathname.includes("/customer/login"), { timeout: 60000 });

    await expect(adminPage.getByRole("heading", { name: "Customer Login" })).toHaveCount(0);
}
