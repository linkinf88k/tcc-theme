#!/usr/bin/env node
// TCC mobile QA: node qa.js <base-url> [path ...]
const { chromium } = require('playwright');
const WIDTHS = [320, 360, 390, 412, 768, 1024, 1440];
const ALLOWED_SCROLLERS = ['e-rail'];
(async () => {
  const [base, ...paths] = process.argv.slice(2);
  if (!base) { console.log('usage: node qa.js <base-url> [path ...]'); process.exit(1); }
  const targets = (paths.length ? paths : ['']).map(p => new URL(p, base.endsWith('/') ? base : base + '/').href);
  const browser = await chromium.launch();
  let problems = 0;
  for (const url of targets) {
    console.log('\n## ' + url);
    for (const w of WIDTHS) {
      const page = await browser.newPage({ viewport: { width: w, height: w < 700 ? 844 : 900 } });
      const errors = [];
      page.on('pageerror', e => errors.push(e.message));
      page.on('console', m => { if (m.type() === 'error') errors.push(m.text()); });
      await page.goto(url, { waitUntil: 'networkidle' });
      const r = await page.evaluate(({ w, allowed }) => {
        const out = [];
        const vis = e => e.getClientRects().length && getComputedStyle(e).visibility !== 'hidden';
        const name = e => e.tagName.toLowerCase() + (typeof e.className === 'string' && e.className.trim() ? '.' + e.className.trim().split(/\s+/).join('.') : '');
        const clipped = e => { for (let a = e.parentElement; a && a !== document.body; a = a.parentElement) if (getComputedStyle(a).overflowX !== 'visible') return true; return false; };
        const doc = document.documentElement;
        if (doc.scrollWidth > w + 1) {
          const els = [...document.querySelectorAll('body *')].filter(e => getComputedStyle(e).position !== 'fixed' && e.getBoundingClientRect().right > w + 0.5 && !clipped(e));
          out.push(['OVERFLOW', doc.scrollWidth + 'px: ' + els.slice(-3).map(name).join(', ')]);
        }
        document.querySelectorAll('main *').forEach(e => {
          if (!vis(e)) return;
          const ox = getComputedStyle(e).overflowX;
          if ((ox === 'auto' || ox === 'scroll') && e.scrollWidth > e.clientWidth + 4 && !allowed.some(c => e.classList.contains(c)))
            out.push(['SCROLLER', name(e) + ' hides ' + (e.scrollWidth - e.clientWidth) + 'px']);
        });
        if (w <= 640) {
          const small = new Set();
          document.querySelectorAll('body *').forEach(e => {
            if (!vis(e) || e.closest('[aria-hidden="true"], .sr-only, .wordmark')) return;
            if (![...e.childNodes].some(n => n.nodeType === 3 && n.textContent.trim())) return;
            const fs = parseFloat(getComputedStyle(e).fontSize);
            if (fs < 13.95) small.add(name(e) + ' ' + fs.toFixed(1) + 'px "' + e.textContent.trim().slice(0, 24) + '"');
          });
          small.forEach(s => out.push(['SMALL-TEXT', s]));
          const taps = new Set();
          document.querySelectorAll('a, button, select, input:not([type=hidden])').forEach(e => {
            if (!vis(e) || e.closest('p, blockquote, .sr-only, .wordmark') || e.classList.contains('wordmark')) return;
            if (e.closest('.main-nav') && !document.body.classList.contains('nav-open')) return;
            const b = e.getBoundingClientRect();
            if (b.width && b.height < 43.5) taps.add(name(e) + ' ' + Math.round(b.height) + 'px "' + e.textContent.trim().slice(0, 24) + '"');
          });
          taps.forEach(t => out.push(['TAP', t]));
        }
        return { out, h: doc.scrollHeight, home: !!document.querySelector('.e-hero') };
      }, { w, allowed: ALLOWED_SCROLLERS });
      errors.forEach(e => r.out.push(['JS', e]));
      if (r.home && (w === 390 || w === 1440)) {
        const limit = w === 390 ? 11500 : 7500;
        r.out.push([r.h > limit ? 'HEIGHT' : 'height-ok', r.h + 'px (target ≤ ' + limit + ')']);
      }
      const bad = r.out.filter(([k]) => k !== 'height-ok');
      problems += bad.length;
      console.log(`  ${w}px: ${bad.length ? bad.length + ' issue(s)' : 'OK'}${r.out.filter(([k]) => k === 'height-ok').map(([, v]) => ' · height ' + v).join('')}`);
      bad.slice(0, 15).forEach(([k, v]) => console.log(`     ${k}: ${v}`));
      await page.close();
    }
  }
  await browser.close();
  console.log(problems ? `\n${problems} issue(s) found.` : '\nAll checks passed.');
  process.exit(problems ? 1 : 0);
})();
