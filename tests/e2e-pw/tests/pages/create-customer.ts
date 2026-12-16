import { expect } from "playwright/test";

export async function createCustAccount(adminPage) {
  /**
   * Go to the home page
   */
  await adminPage.goto("");

  await adminPage.getByRole("button", { name: "Profile" }).click();
  await adminPage.getByRole("link", { name: "Sign Up" }).click();
  await adminPage.waitForLoadState("networkidle");

  /**
   * Fill in the registration form
   */
  await adminPage.getByRole("textbox", { name: "First Name" }).fill("customer");
  await adminPage.getByRole("textbox", { name: "Last Name" }).fill("one");
  await adminPage
    .getByRole("textbox", { name: "Email" })
    .fill("cust@example.com");
  await adminPage
    .getByRole("textbox", { name: "Password", exact: true })
    .fill("123456");
  await adminPage
    .getByRole("textbox", { name: "Confirm Password" })
    .fill("123456");
  await adminPage.getByRole("button", { name: "Register" }).click();

  /**
   * Verify registration — pass whether the account was just created OR already exists.
   * (Keeps the test idempotent on re-runs against a persisted database.)
   */
  const created = adminPage.getByText("Account created successfully").first();
  const exists = adminPage.getByText("already been taken").first();

  await expect(created.or(exists)).toBeVisible();
}
