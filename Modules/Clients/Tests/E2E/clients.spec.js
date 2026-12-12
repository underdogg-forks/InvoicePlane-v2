import { test, expect } from '../../../Core/Tests/E2E/test.js';
import { tenantPath } from '../../../Core/Tests/E2E/tenant-path.js';
import { assertRealListContent } from '../../../Core/Tests/E2E/list-assertions.js';
import { registerRequiredFieldOmissionTests } from '../../../Core/Tests/E2E/required-field-helpers.js';

/**
 * Relations use the legacy (InvoicePlane v1.7.3) layouts — see
 * Modules/Clients/resources/views/filament/company/resources/relations/.
 * The layout/flow tests below are ported from the v1 Playwright suite
 * (ivpl173 tests/E2E/clients/{clients-controller,client-detail-view}.spec.js),
 * adapted to v2 URLs and field names.
 */
const uniq = (prefix) => `${prefix} ${Date.now()}-${Math.floor(Math.random() * 1000)}`;

/**
 * Creates a relation through the v1-style create page and returns its name,
 * number and the URL of its view page (where v1 also landed after saving).
 */
async function createRelation(page, { name = uniq('E2E Relation'), status = 'Active', type = 'Customer' } = {}) {
  await page.goto(tenantPath('/relations/create'));

  // .fill() doesn't reliably trigger the live(debounce: 500) hook that
  // auto-populates the required Unique Name field; type like a real user.
  await page.getByLabel('Customer Name').pressSequentially(name, { delay: 15 });
  await expect(page.getByLabel('Unique Name')).not.toHaveValue('', { timeout: 10000 });

  const number = `E2ER-${Date.now()}-${Math.floor(Math.random() * 1000)}`;
  await page.getByLabel('Relation Number').fill(number);
  await page.getByLabel('Type').click();
  await page.getByRole('option', { name: type, exact: true }).click();
  await page.getByLabel('Status').click();
  await page.getByRole('option', { name: status, exact: true }).click();
  await page.getByLabel('Registration Date').fill('2024-01-15');

  await Promise.all([page.waitForURL(/\/relations\/\d+$/), page.click('#btn-submit')]);

  return { name, number, viewUrl: page.url() };
}

test.describe('Relations (Customers)', () => {
  test('list page shows real, correctly-scoped seeded relations', async ({ page }) => {
    /* Arrange */
    await page.goto(tenantPath('/relations'));

    /* Act & Assert */
    // v1 table: the "Active" column renders a Yes/No status label per row.
    await assertRealListContent(page, /^(Yes|No)$/);
  });

  test('it renders the v1 client index layout', async ({ page }) => {
    /* Act */
    await page.goto(tenantPath('/relations'));

    /* Assert */
    await expect(page.locator('#headerbar .headerbar-title')).toHaveText('Clients');
    await expect(page.locator('#headerbar').getByRole('link', { name: 'New' })).toHaveAttribute('href', /\/relations\/create$/);
    for (const status of ['Active', 'Inactive', 'All']) {
      await expect(page.locator('#headerbar .index-options').getByRole('button', { name: status, exact: true })).toBeVisible();
    }
    await expect(page.locator('#filter_results table.table thead th:not(.select-col)')).toHaveText([
      'Active', 'Client Name', 'Relation Number', 'Type', 'Email Address', 'Contact', 'Balance', 'Options',
    ], { ignoreCase: true, useInnerText: true });
    await expect(page.locator('nav.navbar #filter')).toBeVisible();
  });

  test('it lists every active client and switches to inactive ones', async ({ page }) => {
    /* Arrange */
    const active = await createRelation(page, { name: uniq('Northwind') });
    const inactive = await createRelation(page, { name: uniq('Dormant'), status: 'Inactive' });

    /* Act */
    await page.goto(tenantPath('/relations'));
    await page.fill('#filter', 'Northwind');

    /* Assert: default tab is v1's "active" */
    await expect(page.getByRole('link', { name: active.name })).toBeVisible();

    /* Act */
    await page.fill('#filter', 'Dormant');

    /* Assert: an inactive client is not on the active tab … */
    await expect(page.locator('#filter_results tbody')).not.toContainText(inactive.name);

    /* Act */
    await page.locator('#headerbar .index-options').getByRole('button', { name: 'Inactive', exact: true }).click();

    /* Assert: … but is on the inactive one, flagged "No" */
    const row = page.locator('#filter_results tbody tr', { has: page.getByRole('link', { name: inactive.name }) });
    await expect(row).toBeVisible();
    await expect(row.locator('.label')).toHaveText('No');
  });

  test('it creates a client and lands on its detail page', async ({ page }) => {
    /* Act */
    const created = await createRelation(page, { name: uniq('Globex') });

    /* Assert: v1 redirected to clients/view after saving */
    await expect(page.locator('#headerbar .headerbar-title')).toHaveText(created.name);
    await expect(page.locator('#content')).toContainText(created.number);

    /* Act & Assert: and it is in the list */
    await page.goto(tenantPath('/relations'));
    await page.fill('#filter', created.number);
    const resultRow = page.locator('#filter_results tbody tr').first();
    await expect(resultRow).toContainText(created.number, { timeout: 10000 });
    await expect(resultRow).toContainText(created.name);
    await expect(resultRow.locator('.label')).toHaveText('Yes');
  });

  test('it renders the v1 client form with its panels and header buttons', async ({ page }) => {
    /* Act */
    await page.goto(tenantPath('/relations/create'));

    /* Assert */
    await expect(page.locator('#headerbar .headerbar-title')).toHaveText(/Form$/);
    await expect(page.locator('#btn-submit')).toHaveText(/Save/);
    await expect(page.locator('#btn-cancel')).toHaveText(/Cancel/);
    await expect(page.locator('#content .panel .panel-heading')).toHaveText([
      /Personal Information/i, /Contact Information/i, /Tax(es)? Information/i,
    ]);
  });

  test('it fails to create without a client name', async ({ page }) => {
    /* Arrange */
    await page.goto(tenantPath('/relations/create'));
    const number = `NAMELESS-${Date.now()}`;
    await page.getByLabel('Relation Number').fill(number);

    /* Act: the browser blocks the submit on the empty required field (as in v1) */
    await page.click('#btn-submit');

    /* Assert */
    const nameInput = page.getByLabel('Customer Name');
    expect(await nameInput.evaluate((el) => el.validity.valueMissing)).toBe(true);
    await expect(page).toHaveURL(/\/relations\/create$/);

    /* Assert: nothing was persisted */
    await page.goto(tenantPath('/relations'));
    await page.locator('#headerbar .index-options').getByRole('button', { name: 'All', exact: true }).click();
    await page.fill('#filter', number);
    await expect(page.locator('#filter_results tbody')).toContainText('No records found');
  });

  test('it goes back to the list when the cancel button of the client form is clicked', async ({ page }) => {
    /* Arrange */
    await page.goto(tenantPath('/relations/create'));
    await page.getByLabel('Relation Number').fill('NEVER-SAVED');

    /* Act */
    await page.click('#btn-cancel');

    /* Assert */
    await expect(page).toHaveURL(new RegExp(`${tenantPath('/relations')}$`));
  });

  test('it renders the edit form for the requested client and updates it', async ({ page }) => {
    /* Arrange */
    const target = await createRelation(page, { name: uniq('Editable') });
    const other = await createRelation(page, { name: uniq('Bystander') });

    /* Act */
    await page.goto(target.viewUrl);
    await page.locator('#headerbar').getByRole('link', { name: 'Edit' }).click();

    /* Assert */
    await expect(page).toHaveURL(/\/relations\/\d+\/edit$/);
    await expect(page.getByLabel('Customer Name')).toHaveValue(target.name);
    await expect(page.getByLabel('Relation Number')).toHaveValue(target.number);

    /* Act */
    const coc = `COC${Date.now()}`;
    await page.getByLabel('Chamber of Commerce Number').fill(coc);
    await page.click('#btn-submit');

    /* Assert */
    await expect(page.getByText('Saved', { exact: true })).toBeVisible();
    await page.goto(target.viewUrl);
    await expect(page.locator('#content')).toContainText(coc);
    await page.goto(other.viewUrl);
    await expect(page.locator('#content')).not.toContainText(coc);
  });

  test('it deletes a client from the options dropdown and keeps the others', async ({ page }) => {
    /* Arrange */
    const doomed = await createRelation(page, { name: uniq('Deletable') });
    const kept = await createRelation(page, { name: uniq('Kept') });

    /* Act */
    await page.goto(tenantPath('/relations'));
    await page.fill('#filter', doomed.number);
    const row = page.locator('#filter_results tbody tr', { has: page.getByRole('link', { name: doomed.name }) });
    await row.locator('.options .dropdown-toggle').click();
    await row.locator('.dropdown-menu').getByRole('button', { name: 'Delete' }).click();
    // Filament's confirmation modal replaces v1's window.confirm().
    await page.locator('.fi-modal-open').getByRole('button', { name: 'Delete', exact: true }).click();

    /* Assert */
    await expect(page.getByRole('link', { name: doomed.name })).toHaveCount(0);
    await page.fill('#filter', kept.number);
    await expect(page.getByRole('link', { name: kept.name })).toBeVisible();
  });

  test('it shows the v1 client detail page with tabs, totals and notes', async ({ page }) => {
    /* Arrange */
    const client = await createRelation(page, { name: uniq('Detail') });

    /* Assert: headerbar actions and tabs */
    for (const action of ['Create Quote', 'Create Invoice', 'Edit']) {
      await expect(page.locator('#headerbar').getByRole('link', { name: action })).toBeVisible();
    }
    await expect(page.locator('#submenu.nav-tabs li a')).toContainText(['Details', 'Quotes', 'Invoices', 'Payments']);

    /* Assert: a brand new client has billed nothing */
    const totals = page.locator('#client-details table.table-bordered');
    await expect(totals.locator('tr', { hasText: 'Total Billed' }).locator('.td-amount')).toHaveText(/0\.00$/);
    await expect(totals.locator('tr', { hasText: 'Total Balance' }).locator('.td-amount')).toHaveText(/0\.00$/);

    /* Act: add a note (v1 clients/ajax/save_client_note) */
    const note = `E2E note ${Date.now()}`;
    await page.fill('#client_note', note);
    await page.click('#save_client_note');

    /* Assert */
    await expect(page.locator('#notes_list')).toContainText(note);
    await expect(page.locator('#client_note')).toHaveValue('');

    /* Act: switch tab */
    await page.locator('#submenu.nav-tabs').getByRole('link', { name: 'Invoices' }).click();

    /* Assert */
    await expect(page.locator('#client-invoices')).toBeVisible();
    await expect(page.locator('#client-details')).toBeHidden();
    expect(client.viewUrl).toMatch(/\/relations\/\d+$/);
  });

  test('it returns 404 for an unknown client', async ({ page }) => {
    /* Act */
    const response = await page.goto(tenantPath('/relations/999999999'));

    /* Assert */
    expect(response.status()).toBe(404);
  });
});

/**
 * mind-the-gap-again: real frontend counterpart to this module's PHPUnit
 * "it_fails_to_create_X_without_required_Y" tests — for each field listed,
 * fills a valid create form except that one field and asserts the browser
 * rejects it. See Core/Tests/E2E/required-field-helpers.js.
 *
 * Fields are chosen explicitly. company_id (both resources) is left off: it's
 * injected by BelongsToCompany from the tenant, never a form field.
 */
registerRequiredFieldOmissionTests('Clients', {
  'company/relations': ['relation_type', 'relation_number', 'company_name', 'registered_at'],
  'company/contacts': ['relation_id', 'first_name', 'last_name'],
});
