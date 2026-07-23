const { chromium } = require('playwright');

(async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage({ viewport: { width: 1400, height: 1000 } });
  await page.goto('http://127.0.0.1:8000/', { waitUntil: 'networkidle', timeout: 30000 });

  const selectors = ['.tp-hero__thumb-2 > img', '.tp-hero__img-1 img', '.tp-hero__img-2 img'];
  for (const sel of selectors) {
    const el = await page.$(sel);
    const box = await el.boundingBox();
    console.log(sel, '=>', JSON.stringify(box));
  }

  const heroEl = await page.$('.tp-hero__thumb-2');
  await heroEl.scrollIntoViewIfNeeded();
  await page.waitForTimeout(300);
  await page.screenshot({ path: 'C:/Users/DELL/AppData/Local/Temp/claude/c--xampp-htdocs-wanik/a835eabb-9257-438a-8cf7-daa4336f4bfb/scratchpad/hero-image-shrunk.png', fullPage: false });

  await browser.close();
})();
