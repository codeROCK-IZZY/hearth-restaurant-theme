// Every text/background pair the templates and patterns use must pass WCAG AA in the default
// palette and in each style variation (a variation swaps the palette, so a pair that passes in
// one can fail in another). Usage: node tests/contrast.cjs
'use strict';
const fs = require('fs');
const path = require('path');

const root = path.join(__dirname, '..');
const read = (f) => JSON.parse(fs.readFileSync(path.join(root, f), 'utf8'));

// [text, background, where it is used, minimum ratio]. 4.5 for body text, 3 for large text
// (24 px, or 18.66 px bold) and for focus outlines against the background they sit on.
const PAIRS = [
  ['ink', 'paper', 'body text', 4.5],
  ['muted', 'paper', 'secondary text, post dates', 4.5],
  ['cobalt', 'paper', 'links in content', 4.5],
  ['cobalt-deep', 'paper', 'headings', 3],
  ['header-text', 'cobalt-deep', 'header site title and navigation', 4.5],
  ['hero-text', 'cobalt', 'hero heading and outline button', 4.5],
  ['mustard', 'cobalt', 'hero kicker line (bold, 20 px)', 4.5],
  ['button-text', 'button-bg', 'buttons', 4.5],
  ['footer-text', 'footer-bg', 'footer text', 4.5],
  ['footer-accent', 'footer-bg', 'footer headings and phone link', 4.5],
  ['ink', 'mustard', 'enamel-sign quote', 4.5],
  ['cobalt', 'paper', 'focus outline', 3],
];

function luminance(hex) {
  const [r, g, b] = [1, 3, 5].map((i) => parseInt(hex.slice(i, i + 2), 16) / 255)
    .map((c) => (c <= 0.04045 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4));
  return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}
function ratio(a, b) {
  const [hi, lo] = [luminance(a), luminance(b)].sort((x, y) => y - x);
  return (hi + 0.05) / (lo + 0.05);
}

const base = read('theme.json');
const palette = (j) => Object.fromEntries(j.settings.color.palette.map((c) => [c.slug, c.color]));
const slugOf = (v, fallback) => (v && v.match(/color--([a-z-]+)/) ? v.match(/color--([a-z-]+)/)[1] : fallback);

const variations = [['default', base]].concat(
  fs.readdirSync(path.join(root, 'styles')).map((f) => [f, read(path.join('styles', f))]),
);
let failures = 0;
for (const [name, v] of variations) {
  const colors = { ...palette(base), ...(v.settings && v.settings.color ? palette(v) : {}) };
  const button = (v.styles && v.styles.elements && v.styles.elements.button) || base.styles.elements.button;
  // Roles the templates assign: header/hero/footer text is "paper", footer background is
  // "ink" and the footer accent is "mustard" (see parts/ and patterns/).
  colors['header-text'] = colors.paper;
  colors['hero-text'] = colors.paper;
  colors['footer-text'] = colors.paper;
  colors['footer-bg'] = colors.ink;
  colors['footer-accent'] = colors.mustard;
  colors['button-text'] = colors[slugOf(button.color.text, 'ink')];
  colors['button-bg'] = colors[slugOf(button.color.background, 'mustard')];
  for (const [fg, bg, where, min] of PAIRS) {
    const r = ratio(colors[fg], colors[bg]);
    const ok = r >= min;
    if (!ok) failures += 1;
    console.log(`${ok ? 'pass' : 'FAIL'}  ${name.padEnd(11)} ${r.toFixed(2).padStart(5)}:1 (needs ${min})  ${where}: ${colors[fg]} on ${colors[bg]}`);
  }
}
process.exit(failures ? 1 : 0);
