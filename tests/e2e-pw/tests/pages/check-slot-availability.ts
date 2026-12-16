import { expect } from "@playwright/test";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";
import { openProductFromSearch } from "../../utils/storefront";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

async function getProductData() {
  const filePath = path.resolve(__dirname, "../data/product.json");
  const rawData = fs.readFileSync(filePath, "utf-8");
  return JSON.parse(rawData);
}

async function getZipData() {
  const filePathZip = path.resolve(__dirname, "../data/zipcode.json");
  const zipData = fs.readFileSync(filePathZip, "utf-8");
  return JSON.parse(zipData);
}

export async function checkSlotAvailability(adminPage) {
  await adminPage.goto("");
  const product = await getProductData();
  const zipData = await getZipData();

  /**
   * Search for the created product and open the first result.
   */
  await openProductFromSearch(adminPage, product.name);

  /**
   * Deterministic, because the store accumulates a zip range on every run: a random number that
   * falls outside this run's fixture can still be serviceable through an earlier range, which made
   * the old random assertion flip between passes.
   *
   * `zip_from`/`zip_to` are varchar columns compared as strings, so an 8-digit value sits above
   * every 5-digit range and is reliably unserviceable.
   */
  const zipField = adminPage.getByPlaceholder("e.g. 123456");
  const check = adminPage.getByText("Check Availability");

  /**
   * In range → the slots for that area are listed.
   */
  await zipField.fill(String(zipData.zip_from));
  await check.click();

  await expect(adminPage.getByText("Available Delivery Slots")).toBeVisible();

  /**
   * Outside every range → the widget says so.
   */
  await zipField.fill("99999999");
  await check.click();

  await expect(
    adminPage.getByText("No delivery slots available for this area.")
  ).toBeVisible();
}
