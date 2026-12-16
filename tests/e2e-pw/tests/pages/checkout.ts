import { expect, type Response } from "@playwright/test";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";
import { customerLogin } from "./cust-login";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

export async function checkoutProduct(adminPage) {
  /**
   * A failed order POST otherwise shows up only as a timeout on the confirmation page.
   */
  adminPage.on("console", (m) => m.type() === "error" && console.log("  [browser]", m.text()));
  adminPage.on("pageerror", (e) => console.log("  [pageerror]", e.message));

  /**
   * Name the request that fails. A bare "500" in the console says nothing about which endpoint
   * broke, and a 500 that never reaches the Laravel log is not a PHP exception at all.
   */
  adminPage.on("response", async (r) => {
    if (r.status() < 400) return;

    let body = "";

    try {
      body = (await r.text()).replace(/\s+/g, " ").slice(0, 300);
    } catch {
      body = "(body unavailable)";
    }

    console.log(`  [http ${r.status()}] ${r.request().method()} ${r.url()}\n      ${body}`);
  });


  /**
   * Drop the order written by an earlier run, so the later specs never check a stale order.
   */
  const orderFile = path.resolve(__dirname, "../data/order.json");

  if (fs.existsSync(orderFile)) {
    fs.unlinkSync(orderFile);
  }

  /**
   * Login as customer and go to the home page
   */
  await customerLogin(adminPage);
  await adminPage.goto("");

  /**
   * Go to the cart and proceed to checkout
   */
  await adminPage.getByRole("button", { name: "Shopping Cart" }).click();
  await expect(adminPage.getByRole("link", { name: "Continue to Checkout" })).toBeVisible();
  await adminPage.getByRole("link", { name: "Continue to Checkout" }).click();

 /**
  * Address step — resilient to BOTH a fresh customer (new-address form) and one that
  * already has a saved address (select the existing card). Then Proceed.
  */
  const companyField = adminPage.getByRole('textbox', { name: 'Company Name' });
  const billingRadio = adminPage.locator('input[name="billing.id"]').first();

  // The address step renders a shimmer first; wait until the form OR saved cards appear.
  await Promise.race([
    companyField.waitFor({ state: 'visible' }).catch(() => {}),
    billingRadio.waitFor({ state: 'attached' }).catch(() => {}),
  ]);

  if (await companyField.isVisible().catch(() => false)) {
    // No saved address → fill the new-address form.
    await companyField.fill('Webkul');
    await adminPage.getByRole('textbox', { name: 'First Name' }).fill('John');
    await adminPage.getByRole('textbox', { name: 'Last Name' }).fill('Deo');
    await adminPage.getByRole('textbox', { name: 'Email' }).fill('cust@example.com');
    await adminPage.getByRole('textbox', { name: 'Street Address' }).fill('Test road');
    await adminPage.locator('select[name="billing\\.country"]').selectOption('AU');
    await adminPage.getByRole('textbox', { name: 'State' }).fill('Test');
    await adminPage.getByRole('textbox', { name: 'City' }).fill('Test');
    await adminPage.getByRole('textbox', { name: 'Zip/Postcode' }).fill('123456');
    await adminPage.getByRole('textbox', { name: 'Phone' }).fill('1234567890');
    await adminPage.getByRole("button", { name: "Save" }).click();
  } else {
    // Saved address already present → make sure one is selected (use-for-shipping is on by default).
    await billingRadio.waitFor({ state: 'attached' });
    await adminPage.locator(`label[for="${await billingRadio.getAttribute('id')}"]`).first().click();
  }

  await adminPage.getByRole("button", { name: "Proceed" }).click();

  /**
   * Delivery slot first — the picker now renders above the shipping methods, so the customer
   * chooses when they want delivery before how it ships.
   *
   * The picker is a row of date pills with only the selected date's windows beneath it, so a
   * date has to be picked before a time is reachable.
   */
  const pill = adminPage.locator('[data-dts="date-pill"]').first();
  await expect(pill).toBeVisible();
  await pill.click();

  // skip any window already at capacity
  const slot = adminPage.locator('[data-dts="time-option"][data-dts-full="false"]').first();
  await expect(slot).toBeVisible();

  /**
   * The confirmation shows only once the server stored the slot, and the first save on a cold store
   * can outlast the assertion timeout, so wait for that request itself.
   */
  const slotSaved = adminPage.waitForResponse(
    (r: Response) => r.url().includes("/api/checkout/onepage/delivery-time-slot") && r.request().method() === "POST"
  );

  await slot.click();

  expect((await slotSaved).ok(), "delivery slot was stored").toBeTruthy();

  // the confirmation only shows while its own date is open, which it is here
  await expect(adminPage.getByText("Selected:").first()).toBeVisible();

  // Select the first available shipping method (robust: by radio name, not layout position).
  const shippingRadio = adminPage.locator('input[name="shipping_method"]').first();
  await shippingRadio.waitFor({ state: "attached" }); // radio is visually hidden; its label is the clickable part

  /**
   * Selecting a method only ticks the radio; the cart is updated by a separate POST. Wait for that
   * request rather than the checkbox state, or the next step can race ahead of the server.
   */
  const shippingSaved = adminPage.waitForResponse(
    (r: Response) => r.url().includes("/api/checkout/onepage/shipping-methods") && r.request().method() === "POST"
  );

  await adminPage.locator(`label[for="${await shippingRadio.getAttribute("id")}"]`).first().click();

  await shippingSaved;

  /**
   * Payment methods load after a shipping method is chosen, and the section can still be
   * collapsed for a moment. Waiting only for the radio to be *attached* let the click land on a
   * hidden label, leaving no payment method set — Place Order then did nothing and the test timed
   * out on the confirmation page. Wait for the label to be visible and confirm the radio took.
   */
  const codLabel = adminPage.locator('label[for="cashondelivery"]').first();

  await codLabel.waitFor({ state: "visible", timeout: 30000 });

  /**
   * The real cause of the intermittent failure: ticking the radio does not store the payment
   * method — Bagisto POSTs it separately. Place Order fired before that landed, so the server had
   * no payment method and returned 500 "Please specify a payment method."
   */
  const paymentSaved = adminPage.waitForResponse(
    (r: Response) => r.url().includes("/api/checkout/onepage/payment-methods") && r.request().method() === "POST"
  );

  await codLabel.click();

  const paymentResponse = await paymentSaved;

  expect(paymentResponse.ok(), "payment method was stored").toBeTruthy();

  await expect(adminPage.locator("#cashondelivery")).toBeChecked();

  /**
   * Place the order and verify the success message
   */
  const placeOrder = adminPage.getByRole("button", { name: "Place Order" });

  await expect(placeOrder).toBeEnabled();
  await placeOrder.click();

  /**
   * The success assertion used to be commented out, so this test passed even when no order was
   * placed. Wait on the confirmation *content* rather than the URL: the order is placed over AJAX
   * and the client then navigates, so waiting for a URL races with that redirect.
   */
  await expect(adminPage.getByText("Thank you for your order!").first()).toBeVisible({
    timeout: 60000,
  });

  const orderText = await adminPage.getByText(/Your order id is/i).first().textContent();
  const orderId = (orderText ?? "").match(/\d+/)?.[0] ?? "";

  expect(orderId).not.toEqual("");

  const dirPath = path.resolve(__dirname, "../data");

  if (! fs.existsSync(dirPath)) {
    fs.mkdirSync(dirPath, { recursive: true });
  }

  fs.writeFileSync(path.resolve(dirPath, "order.json"), JSON.stringify({ orderId }, null, 2));
}