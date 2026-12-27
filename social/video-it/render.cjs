// Redă clipul cadru cu cadru: deschide sablon.html, derulează cronologia GSAP cu window.seek(t) și fotografiază fiecare cadru.
//   node render.cjs            → build/cadre/*.jpg (30 de cadre pe secundă)
//   node render.cjs 1.2 6 12   → doar cadrele de la secundele date, în build/proba-*.png (pentru verificare)
const fs = require('fs'), path = require('path');
let pw; try { pw = require('playwright'); } catch (e) { pw = require('/opt/node22/lib/node_modules/playwright'); }
const B = path.join(__dirname, 'build'), FPS = 30;
(async () => {
  const timp = JSON.parse(fs.readFileSync(path.join(B, 'timp.json'), 'utf8'));
  const browser = await pw.chromium.launch();
  const page = await browser.newPage({ viewport: { width: 1080, height: 1920 }, deviceScaleFactor: 1 });
  const errs = []; page.on('pageerror', e => errs.push(e.message));
  await page.addInitScript(t => { window.TIMP = t; }, timp);
  await page.goto('file://' + path.join(__dirname, 'sablon.html'));
  await page.evaluate(() => document.fonts.ready);
  const probe = process.argv.slice(2).map(Number);
  if (probe.length) {
    for (const t of probe) { await page.evaluate(x => window.seek(x), t); await page.screenshot({ path: path.join(B, `proba-${String(t).replace('.', '_')}.png`) }); }
  } else {
    const dir = path.join(B, 'cadre'); fs.rmSync(dir, { recursive: true, force: true }); fs.mkdirSync(dir, { recursive: true });
    const n = Math.round(timp.duration * FPS);
    for (let i = 0; i < n; i++) {
      await page.evaluate(x => window.seek(x), i / FPS);
      await page.screenshot({ path: path.join(dir, String(i).padStart(5, '0') + '.jpg'), type: 'jpeg', quality: 92 });
      if (i % 150 === 0) console.log('cadru', i, '/', n);
    }
  }
  console.log('erori:', errs);
  await browser.close();
})();
