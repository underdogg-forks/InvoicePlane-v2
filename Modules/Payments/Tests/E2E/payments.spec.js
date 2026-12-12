import { test, expect } from '../../../Core/Tests/E2E/test.js';
import { tenantPath } from '../../../Core/Tests/E2E/tenant-path.js';
import { registerRequiredFieldOmissionTests } from '../../../Core/Tests/E2E/required-field-helpers.js';

/**
 * The payments screens are ports of the InvoicePlane v1.7.3 views
 * (payments/index.php, partial_payments_table.php, form.php) — these specs are
 * the v2 counterpart of v1's tests/E2E/payments/payments-controller.spec.js:
 * same hooks (#headerbar, #btn-submit, #filter_results, .options dropdown),
 * v2 URLs and Filament form fields.
 *
 * Not ported, because v2 has no backend for them: payment-methods-controller
 * (v2 payment methods are the PaymentMethod enum, no CRUD), the guest /
 * payment-information / PayPal / Stripe / provider-allowlist specs (no online
 * payment gateway or guest payment pages in v2), payments-ajax-controller
 * (v1 "Enter payment" modal — in v2 that is the invoices list "Enter Payment"
 * action, covered by the Invoices module).
 */

const PAYMENT_HEADERS = [
  'Payment Date',
  'Invoice Date',
  'Invoice',
  'Customer',
  'Amount',
  'Payment Method',
  'Status',
  'Note',
  'Options',
];

// A unique amount is the only per-run marker a payment row has (the list is
// filtered by invoice number, which several payments can share).
function uniqueAmount() {
  const cents = String(Date.now()).slice(-2);
  const whole = 1000 + (Math.floor(Date.now() / 100) % 9000);
  const raw = `${whole}.${cents}`;
  const shown = Number(raw).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

  return { raw, shown };
}

async function filterList(page, text) {
  // v1 navbar "#filter" box — feeds the list's table search.
  const filter = page.locator('#filter');
  await filter.click();
  await filter.pressSequentially(text, { delay: 30 });
}

/**
 * Creates a payment through the ported v1 form and returns its markers.
 * Leaves the browser on the payments list.
 */
async function createPayment(page) {
  await page.goto(tenantPath('/payments/create'));

  await page.getByRole('combobox', { name: /^invoice/i }).click();
  await page.keyboard.type('1', { delay: 30 });
  // The Invoice field's search results render as plain text
  // ("INV-123-4567 – Customer"), not native <option>s.
  const invoiceOption = page.getByRole('option', { name: /^INV-\d+-\d+ . / }).first();
  const invoiceNumber = (await invoiceOption.innerText()).trim().split(' ')[0];
  await invoiceOption.click();

  await page.getByLabel('Payment Date*').fill('2024-01-15');

  const amount = uniqueAmount();
  await page.getByLabel('Payment Amount*').fill(amount.raw);

  await page.getByLabel('Payment Method*').click();
  await page.getByRole('option', { name: 'Bank Transfer', exact: true }).click();

  await page.getByLabel('Payment Status*').click();
  await page.getByRole('option', { name: 'Completed', exact: true }).click();

  await Promise.all([
    page.waitForURL((url) => /\/payments\/?$/.test(url.pathname), { timeout: 20000 }),
    page.locator('#btn-submit').click(),
  ]);

  return { invoiceNumber, amount };
}

function paymentRow(page, amount) {
  return page.locator('#filter_results table tbody tr').filter({ hasText: amount.shown });
}

test.describe('Payments', () => {
  test('list page keeps the v1 layout and shows real, correctly-scoped seeded payments', async ({ page }) => {
    /* Arrange */
    await page.goto(tenantPath('/payments'));

    /* Act & Assert */
    await expect(page.locator('#headerbar .headerbar-title')).toHaveText('Payments');
    await expect(page.locator('#headerbar').getByRole('link', { name: 'New', exact: true }))
      .toHaveAttribute('href', new RegExp(`${tenantPath('/payments/create')}$`));
    await expect(page.locator('#headerbar .pager-buttons button')).toHaveCount(4);
    await expect(page.locator('#content.table-content #filter_results table.table thead th')).toHaveText(PAYMENT_HEADERS);

    const rows = page.locator('#filter_results table tbody tr');
    const rowCount = await rows.count();
    expect(rowCount, 'the seeded tenant has payments, but none rendered').toBeGreaterThan(0);

    for (let i = 0; i < rowCount; i++) {
      const cells = rows.nth(i).locator('td');
      // Payment date (v1 date format), an invoice link, a client link, a
      // currency amount and a real PaymentStatus — a row whose relations
      // failed to load would miss one of these.
      await expect(cells.nth(0)).toHaveText(/^\d{2}\/\d{2}\/\d{4}$/);
      await expect(cells.nth(2).getByRole('link')).toHaveText(/\S+/);
      await expect(cells.nth(3).getByRole('link')).toHaveText(/\S+/);
      await expect(cells.nth(4)).toHaveText(/\d+\.\d{2}$/);
      await expect(cells.nth(6)).toHaveText(/^(Completed|Failed|Pending|Refunded|Partially Refunded)$/);
      await expect(rows.nth(i).locator('.options .dropdown-toggle')).toHaveText(/Options/);
    }
  });

  test('pager moves to the next page of payments and back', async ({ page }) => {
    /* Arrange */
    await page.goto(tenantPath('/payments'));
    const firstRow = page.locator('#filter_results table tbody tr').first();
    const firstPageText = await firstRow.innerText();
    await expect(page.locator('.pager-prev')).toBeDisabled();

    /* Act */
    await page.locator('.pager-next').click();

    /* Assert */
    await expect(firstRow).not.toHaveText(firstPageText, { timeout: 10000, useInnerText: true });
    await expect(page.locator('.pager-prev')).toBeEnabled();

    /* Act & Assert */
    await page.locator('.pager-first').click();
    await expect(firstRow).toHaveText(firstPageText, { timeout: 10000, useInnerText: true });
  });

  test('the payment form keeps the v1 layout and cancel returns to the list', async ({ page }) => {
    /* Arrange */
    await page.goto(tenantPath('/payments'));

    /* Act */
    await page.locator('#headerbar').getByRole('link', { name: 'New', exact: true }).click();

    /* Assert */
    await expect(page).toHaveURL(new RegExp(`${tenantPath('/payments/create')}$`));
    await expect(page.locator('#headerbar .headerbar-title')).toHaveText('Payment Form');
    await expect(page.locator('#btn-submit')).toHaveText(/Save/);
    await expect(page.locator('#btn-cancel')).toHaveText(/Cancel/);
    // v1 field order: invoice, date, amount, payment method, note (+ v2 status / number).
    await expect(page.locator('#content .form-group')).toHaveCount(7);
    const fieldOrder = await page.locator('#content .form-group').evaluateAll((els) => els.map((el) => el.dataset.field));
    expect(fieldOrder).toEqual(['invoice_id', 'paid_at', 'payment_amount', 'payment_method', 'payment_status', 'note', 'payment_number']);

    /* Act & Assert */
    await page.locator('#btn-cancel').click();
    await expect(page).toHaveURL(new RegExp(`${tenantPath('/payments')}/?$`));
    await expect(page.locator('#headerbar .headerbar-title')).toHaveText('Payments');
  });

  test('creating a payment persists it and it appears in the list', async ({ page }) => {
    /* Act */
    const { invoiceNumber, amount } = await createPayment(page);

    /* Assert */
    await filterList(page, invoiceNumber);
    const row = paymentRow(page, amount);
    await expect(row).toHaveCount(1, { timeout: 10000 });
    await expect(row).toContainText(invoiceNumber);
    await expect(row).toContainText('01/15/2024');
    await expect(row).toContainText('Bank Transfer');
    await expect(row).toContainText('Completed');
  });

  test('it fails to create a payment without an amount', async ({ page }) => {
    /* Arrange */
    await page.goto(tenantPath('/payments/create'));
    await page.getByLabel('Payment Date*').fill('2024-01-15');

    /* Act */
    await page.locator('#btn-submit').click();

    /* Assert */
    // Native constraint validation blocks the submit: no navigation, and the
    // required amount input reports itself invalid.
    const amountInput = page.getByLabel('Payment Amount*');
    expect(await amountInput.evaluate((el) => el.checkValidity())).toBe(false);
    expect(await amountInput.evaluate((el) => el.validationMessage)).not.toBe('');
    await expect(page).toHaveURL(new RegExp(`${tenantPath('/payments/create')}$`));
  });

  test('editing a payment through the options dropdown updates it', async ({ page }) => {
    /* Arrange */
    const { invoiceNumber, amount } = await createPayment(page);
    await filterList(page, invoiceNumber);
    const row = paymentRow(page, amount);
    await expect(row).toHaveCount(1, { timeout: 10000 });

    /* Act */
    await row.locator('.options .dropdown-toggle').click();
    await row.locator('.dropdown-menu').getByRole('link', { name: 'Edit' }).click();

    /* Assert */
    await expect(page).toHaveURL(/\/payments\/\d+\/edit$/);
    await expect(page.locator('#headerbar .headerbar-title')).toHaveText('Payment Form');
    await expect(page.getByLabel('Payment Amount*')).toHaveValue(new RegExp(`^${amount.raw.replace('.', '\\.')}0*$`));

    /* Act */
    const updated = uniqueAmount();
    await page.getByLabel('Payment Amount*').fill(updated.raw);
    await page.getByLabel('Payment Status*').click();
    await page.getByRole('option', { name: 'Pending', exact: true }).click();
    await Promise.all([
      page.waitForURL((url) => /\/payments\/?$/.test(url.pathname), { timeout: 20000 }),
      page.locator('#btn-submit').click(),
    ]);

    /* Assert */
    await filterList(page, invoiceNumber);
    const updatedRow = paymentRow(page, updated);
    await expect(updatedRow).toHaveCount(1, { timeout: 10000 });
    await expect(updatedRow).toContainText('Pending');
    await expect(paymentRow(page, amount)).toHaveCount(0);
  });

  test('deleting a payment through the options dropdown removes it', async ({ page }) => {
    /* Arrange */
    const { invoiceNumber, amount } = await createPayment(page);
    await filterList(page, invoiceNumber);
    const row = paymentRow(page, amount);
    await expect(row).toHaveCount(1, { timeout: 10000 });

    /* Act */
    await row.locator('.options .dropdown-toggle').click();
    await row.locator('.dropdown-menu').getByRole('button', { name: 'Delete' }).click();
    // v1 asked with a native confirm(); v2 asks with Filament's confirmation modal.
    await page.locator('.fi-modal-open').getByRole('button', { name: /^(delete|confirm)$/i }).click();

    /* Assert */
    await expect(paymentRow(page, amount)).toHaveCount(0, { timeout: 10000 });

    /* Act & Assert */
    await page.goto(tenantPath('/payments'));
    await filterList(page, invoiceNumber);
    await expect(page.locator('#filter_results table tbody tr').first()).toBeVisible();
    await expect(paymentRow(page, amount)).toHaveCount(0);
  });
});

/**
 * mind-the-gap-again: real frontend counterpart to this module's PHPUnit
 * "it_fails_to_create_X_without_required_Y" tests — for each field listed,
 * fills a valid create form except that one field and asserts the browser
 * rejects it. See Core/Tests/E2E/required-field-helpers.js.
 *
 * Left off: company_id (tenant-injected); customer_id (copied from the chosen
 * invoice); payment_method / payment_status / payment_amount — the omission
 * driver can't fill the Invoice select (custom text-search results) as a
 * valid sibling; the amount omission is asserted by hand above and the
 * "creating a payment" test exercises all three.
 */
registerRequiredFieldOmissionTests('Payments', {
  'company/payments': ['invoice_id'],
});
