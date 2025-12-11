const { test, expect } = require('@playwright/test');

const BASE = process.env.BASE_URL || 'http://127.0.0.1:8000';

test.describe('Superadmin Panel basic smoke', () => {
  test('Sidebar toggle hides and shows', async ({ page }) => {
    await page.goto(`${BASE}/superadmin/dashboard`);
    await page.waitForSelector('.sidebar');

    const sidebar = await page.$('.sidebar');
    expect(sidebar).not.toBeNull();

    const fixedToggle = await page.$('#sidebarToggleFixed');
    expect(fixedToggle).not.toBeNull();

    // Ensure sidebar is visible initially
    const sidebarHiddenBefore = await page.evaluate(() => document.querySelector('.sidebar').classList.contains('hidden'));
    // Click the fixed toggle to hide
    await fixedToggle.click();
    await page.waitForTimeout(300);
    const sidebarHiddenAfter = await page.evaluate(() => document.querySelector('.sidebar').classList.contains('hidden'));
    expect(sidebarHiddenAfter).toBe(true);

    // Click again to show
    await fixedToggle.click();
    await page.waitForTimeout(300);
    const sidebarHiddenFinal = await page.evaluate(() => document.querySelector('.sidebar').classList.contains('hidden'));
    expect(sidebarHiddenFinal).toBe(false);
  });

  test('Logs page assets load and interactions', async ({ page }) => {
    await page.goto(`${BASE}/superadmin/logs`);
    // CSS and JS should load
    const logsCss = await page.evaluate(() => {
      return Array.from(document.styleSheets).some(s => s.href && s.href.includes('cabarroguis/logs.css'));
    });
    expect(logsCss).toBe(true);

    const logsJsLoaded = await page.evaluate(() => !!window.logsManager);
    expect(logsJsLoaded).toBe(true);

    // If table exists, check a duration cell updates over time
    const durationExists = await page.$('.duration-cell');
    if (durationExists) {
      const before = await page.$eval('.duration-cell', el => el.textContent.trim());
      await page.waitForTimeout(5500);
      const after = await page.$eval('.duration-cell', el => el.textContent.trim());
      expect(after).not.toBe(before);
    }
  });

  test('Feedbacks page modal opens', async ({ page }) => {
    await page.goto(`${BASE}/superadmin/feedbacks`);
    // Wait for manager
    const hasManager = await page.evaluate(() => !!window.superAdminFeedbackManager);
    expect(hasManager).toBe(true);

    const viewBtn = await page.$('button.view-message, .view-message');
    if (viewBtn) {
      await viewBtn.click();
      // Modal should be visible
      const visible = await page.$eval('#messageModal', el => window.getComputedStyle(el).display !== 'none');
      expect(visible).toBe(true);
    }
  });
});
