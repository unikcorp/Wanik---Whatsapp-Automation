const { chromium } = require('playwright');

(async () => {
  const browser = await chromium.launch();

  for (const [label, width, height] of [['desktop', 1400, 1000], ['mobile', 390, 844]]) {
    const page = await browser.newPage({ viewport: { width, height } });
    await page.goto('http://127.0.0.1:8000/', { waitUntil: 'networkidle', timeout: 30000 });
    await page.waitForTimeout(1500); // let WOW.js animations settle
    await page.screenshot({
      path: `C:/Users/DELL/AppData/Local/Temp/claude/c--xampp-htdocs-wanik/a835eabb-9257-438a-8cf7-daa4336f4bfb/scratchpad/full-${label}.png`,
      fullPage: true
    });
    const height2 = await page.evaluate(() => document.body.scrollHeight);
    console.log(label, 'full page height:', height2);
    await page.close();
  }

  await browser.close();
})();
