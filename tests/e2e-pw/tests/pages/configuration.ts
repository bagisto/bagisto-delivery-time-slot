import { expect } from "@playwright/test";
export async function configuration(adminPage) {
    /**
     * Click the "Configuration" button
     */
    await adminPage.getByRole("link", { name: "Configure" }).click();
    /**
     * Click the "Settings" link
     */
    await adminPage.locator('a:has-text("Set configuration setting")').click();

    /**
     * Enable the "Enable Time Slot" option
     */
    const toggle = adminPage.locator(".peer.h-5");

    if (!(await toggle.isChecked())) {
        await toggle.click();
    }

    /**
     * Fill the "Display Total Days" option
     */
    await adminPage
        .locator(
            'input[name="delivery_time_slot[settings][general][total_days]"]',
        )
        .fill("5");

    /**
     * Fill the "Time Slot Interval" option
     */
    const timeFormat = "delivery_time_slot[settings][general][time_format]";

    await adminPage.locator(`[role="combobox"][name="${timeFormat}"]`).click();

    await adminPage
        .locator(
            `[role="listbox"][id="${timeFormat}-options"] [role="option"][data-value="24 hours"]`,
        )
        .click();

    await expect(
        adminPage.locator(`input[type="hidden"][name="${timeFormat}"]`),
    ).toHaveValue("24 hours");

    /**
     * Fill the "Error Message"
     */
    await adminPage
        .getByRole("textbox", { name: "Error Message Default English" })
        .fill("Error Message!!");

    /**
     * Click the "Save Configuration" button
     */
    const saved = adminPage.waitForResponse(
        (response) =>
            response.request().method() === "POST" &&
            response.url().includes("admin/configuration/"),
    );

    await adminPage.getByRole("button", { name: "Save Configuration" }).click();

    expect((await saved).status()).toBeLessThan(400);

    /**
     * Verify the stored settings after a reload
     */
    await adminPage.reload();

    await expect(
        adminPage.locator(
            'input[name="delivery_time_slot[settings][general][total_days]"]',
        ),
    ).toHaveValue("5");

    await expect(
        adminPage.locator(`input[type="hidden"][name="${timeFormat}"]`),
    ).toHaveValue("24 hours");
}
