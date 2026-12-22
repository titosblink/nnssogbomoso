const { chromium } = require('playwright');
const path = require('path');
const fs = require('fs');

const OUT = '/tmp/screenshots';
fs.mkdirSync(OUT, { recursive: true });

(async () => {
  const browser = await chromium.launch({ headless: true });
  const ctx = await browser.newContext({ viewport: { width: 1280, height: 800 } });
  const page = await ctx.newPage();

  const snap = async (name, url, wait) => {
    try {
      await page.goto(url, { waitUntil: 'networkidle', timeout: 15000 });
      if (wait) await page.waitForTimeout(wait);
      await page.screenshot({ path: path.join(OUT, name + '.png'), fullPage: false });
      console.log('OK: ' + name);
    } catch (e) { console.log('FAIL: ' + name + ' — ' + e.message.split('\n')[0]); }
  };

  // Public homepage
  await snap('01-homepage', 'http://localhost:8000/', 500);

  // Check result page
  await snap('02-checkresult', 'http://localhost:8000/checkresult', 300);

  // Login page
  await snap('03-login', 'http://localhost:8000/login', 300);

  // Login with credentials
  await page.goto('http://localhost:8000/login', { waitUntil: 'networkidle' });
  await page.fill('input[name="email"]', 'admin@nnss.edu.ng');
  await page.fill('input[name="password"]', 'password');
  await page.click('button[type="submit"]');
  await page.waitForURL('**/home', { timeout: 10000 }).catch(() => {});
  await page.waitForTimeout(500);
  await page.screenshot({ path: path.join(OUT, '04-dashboard.png') });
  console.log('OK: 04-dashboard');

  // Students list
  await snap('05-students', 'http://localhost:8000/students', 300);

  // Classes
  await snap('06-classes', 'http://localhost:8000/classes', 300);

  // Add student form
  await snap('07-addstudent', 'http://localhost:8000/addstudent', 300);

  // Users
  await snap('08-users', 'http://localhost:8000/users', 300);

  // Teachers
  await snap('09-teachers', 'http://localhost:8000/teachers', 300);

  // Change password
  await snap('10-changepassword', 'http://localhost:8000/changepassword', 300);

  // Broadsheet
  await snap('11-broadsheet', 'http://localhost:8000/broadsheet', 300);

  await browser.close();
  console.log('All done');
})();
