const { test, expect } = require('@playwright/test');

const BASE = process.env.BASE_URL || 'http://127.0.0.1:8000';

test.describe('Manage Admins smoke', () => {
  test('Manage Admins page loads and Add Admin modal opens', async ({ page }) => {
    await page.goto(`${BASE}/superadmin/manage-admins`);
    await page.waitForSelector('.admin-table, .manage-admins-container', { timeout: 5000 }).catch(() => null);

    // Check presence of Add Admin button
    const addBtn = await page.$('button#addAdminBtn, a#addAdminBtn, .add-admin-btn');
    expect(addBtn).not.toBeNull();

    // If there is an Add Admin modal, try opening it
    if (addBtn) {
      await addBtn.click();
      await page.waitForTimeout(300);
      // Look for modal or form
      const modalVisible = await page.evaluate(() => {
        const modal = document.getElementById('addAdminModal') || document.querySelector('.modal, .add-admin-modal');
        return modal ? window.getComputedStyle(modal).display !== 'none' : false;
      });
      expect(modalVisible).toBe(true);

      // If form fields exist try entering a sample admin (will not submit to backend in test)
      const nameInput = await page.$('input[name="name"], #adminName');
      if (nameInput) await nameInput.fill('Test Admin');
      const emailInput = await page.$('input[name="email"], #adminEmail');
      if (emailInput) await emailInput.fill(`test.admin+${Date.now()}@example.com`);

      // Close modal if close button exists
      const closeBtn = await page.$('#closeAddAdminModal, .modal .close, .close-modal');
      if (closeBtn) await closeBtn.click();
    }
  });
});
