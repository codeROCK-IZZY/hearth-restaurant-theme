// Measures one active theme on a running WordPress: accessibility (axe-core, WCAG 2.2 A/AA)
// at desktop and phone widths, and page weight plus load timing on an emulated mid-range
// phone (Lighthouse's "slow 4G" numbers: 150 ms RTT, 1.6 Mbps down, 4x CPU slowdown).
//
// Usage: node eval/measure.cjs <base-url> <theme> <out.json> <paths> [screenshot-dir]
//   paths is a comma-separated list such as "/,/menu/,/our-story/".
// BROWSER_CHANNEL=msedge uses an installed Edge; empty uses Playwright's Chromium.
'use strict';
const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright-core');

const [base, theme, outFile, pathList, shotDir] = process.argv.slice(2);
const paths = pathList.split(',');
const RUNS = Number(process.env.RUNS || 5);
const AXE_TAGS = ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'];
const axeSource = fs.readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');
const PHONE = { width: 412, height: 823 };
const DESKTOP = { width: 1280, height: 860 };

const median = (xs) => {
  const s = [...xs].sort((a, b) => a - b);
  const m = Math.floor(s.length / 2);
  return s.length % 2 ? s[m] : (s[m - 1] + s[m]) / 2;
};

async function axe(browser, url, viewport) {
  const context = await browser.newContext({ viewport });
  const page = await context.newPage();
  const res = await page.goto(url, { waitUntil: 'load' });
  await page.addScriptTag({ content: axeSource });
  const result = await page.evaluate(
    (tags) => window.axe.run(document, { runOnly: { type: 'tag', values: tags }, resultTypes: ['violations'] }),
    AXE_TAGS,
  );
  await context.close();
  return {
    status: res.status(),
    violations: result.violations.map((v) => ({
      id: v.id,
      impact: v.impact,
      nodes: v.nodes.length,
      help: v.help,
      targets: v.nodes.slice(0, 3).map((n) => n.target.join(' ')),
    })),
  };
}

async function loadOnce(browser, url) {
  const context = await browser.newContext({ viewport: PHONE, deviceScaleFactor: 2.6, isMobile: true, hasTouch: true });
  await context.addInitScript(() => {
    window.__lcp = 0;
    new PerformanceObserver((list) => {
      for (const e of list.getEntries()) window.__lcp = e.startTime;
    }).observe({ type: 'largest-contentful-paint', buffered: true });
  });
  const page = await context.newPage();
  const cdp = await context.newCDPSession(page);
  await cdp.send('Network.enable');
  await cdp.send('Network.setCacheDisabled', { cacheDisabled: true });
  await cdp.send('Network.emulateNetworkConditions', {
    offline: false,
    latency: 150,
    downloadThroughput: (1.6 * 1024 * 1024) / 8,
    uploadThroughput: (750 * 1024) / 8,
  });
  await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 });
  const types = new Map();
  const bytes = { total: 0, document: 0, script: 0, stylesheet: 0, font: 0, image: 0, other: 0 };
  let requests = 0;
  cdp.on('Network.responseReceived', (e) => types.set(e.requestId, e.type));
  cdp.on('Network.loadingFinished', (e) => {
    requests += 1;
    const kind = (types.get(e.requestId) || 'Other').toLowerCase();
    const key = kind in bytes ? kind : 'other';
    bytes[key] += e.encodedDataLength;
    bytes.total += e.encodedDataLength;
  });
  await page.goto(url, { waitUntil: 'load' });
  await page.waitForTimeout(1500);
  const timing = await page.evaluate(() => {
    const nav = performance.getEntriesByType('navigation')[0];
    const fcp = performance.getEntriesByName('first-contentful-paint')[0];
    return { lcp: window.__lcp, fcp: fcp ? fcp.startTime : 0, load: nav.loadEventEnd, ttfb: nav.responseStart };
  });
  await context.close();
  return { requests, bytes, ...timing };
}

(async () => {
  const channel = process.env.BROWSER_CHANNEL || undefined;
  const browser = await chromium.launch({ channel });
  const out = { theme, base, runs: RUNS, axe_tags: AXE_TAGS, pages: {} };
  for (const p of paths) {
    const url = base + p;
    const desktop = await axe(browser, url, DESKTOP);
    const phone = await axe(browser, url, PHONE);
    // Warm-up loads first, so whichever theme is measured first does not pay for cold PHP
    // opcache and database caches.
    for (let i = 0; i < 3; i += 1) await loadOnce(browser, url);
    const loads = [];
    for (let i = 0; i < RUNS; i += 1) loads.push(await loadOnce(browser, url));
    const pick = (f) => median(loads.map(f));
    out.pages[p] = {
      status: desktop.status,
      axe: { desktop: desktop.violations, phone: phone.violations },
      requests: pick((l) => l.requests),
      kb: Object.fromEntries(Object.keys(loads[0].bytes).map((k) => [k, +(pick((l) => l.bytes[k]) / 1024).toFixed(1)])),
      ttfb_ms: Math.round(pick((l) => l.ttfb)),
      lcp_ms: Math.round(pick((l) => l.lcp)),
      fcp_ms: Math.round(pick((l) => l.fcp)),
      load_ms: Math.round(pick((l) => l.load)),
    };
    if (shotDir) {
      const name = p === '/' ? 'home' : p.replace(/\//g, '');
      for (const [label, viewport] of [['desktop', DESKTOP], ['phone', { width: 390, height: 844 }]]) {
        const context = await browser.newContext({ viewport, deviceScaleFactor: 1 });
        const page = await context.newPage();
        await page.goto(url, { waitUntil: 'load' });
        await page.waitForTimeout(400);
        fs.mkdirSync(shotDir, { recursive: true });
        await page.screenshot({ path: path.join(shotDir, `${theme}-${name}-${label}.png`), fullPage: true });
        await context.close();
      }
    }
    const pg = out.pages[p];
    const count = (vs) => vs.reduce((n, v) => n + v.nodes, 0);
    console.log(`${theme} ${p}: ${pg.status}, axe ${count(pg.axe.desktop)}/${count(pg.axe.phone)} nodes, ${pg.requests} req, ${pg.kb.total} KB, TTFB ${pg.ttfb_ms} ms, LCP ${pg.lcp_ms} ms`);
  }
  await browser.close();
  fs.mkdirSync(path.dirname(outFile), { recursive: true });
  fs.writeFileSync(outFile, JSON.stringify(out, null, 2) + '\n');
})().catch((e) => {
  console.error(e);
  process.exit(1);
});
