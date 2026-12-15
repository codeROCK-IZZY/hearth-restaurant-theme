// Turns the two measurement files into the comparison table in eval/reports/comparison.md.
'use strict';
const fs = require('fs');

const [aFile, bFile, wpVersion] = process.argv.slice(2);
const a = JSON.parse(fs.readFileSync(aFile, 'utf8'));
const b = JSON.parse(fs.readFileSync(bFile, 'utf8'));
const nodes = (vs) => vs.reduce((n, v) => n + v.nodes, 0);
const rules = (p) => [...new Set([...p.axe.desktop, ...p.axe.phone].map((v) => v.id))];

const lines = [];
lines.push(`# Hearth vs ${b.theme} on identical content`);
lines.push('');
lines.push(`WordPress ${wpVersion}. Accessibility: axe-core with ${a.axe_tags.join(', ')} at 1280 px and 412 px wide.`);
lines.push(`Weight and timing: median of ${a.runs} cold-cache browser loads after 3 warm-up loads on an emulated phone (150 ms RTT, 1.6 Mbps, 4x CPU slowdown).`);
lines.push('');
lines.push('| Page | Theme | axe issues (desktop / phone) | Requests | Total KB | JS KB | CSS KB | Fonts KB | TTFB ms | FCP ms | LCP ms |');
lines.push('|---|---|---|---|---|---|---|---|---|---|---|');
const pages = Object.keys(a.pages);
for (const p of pages) {
  for (const t of [a, b]) {
    const r = t.pages[p];
    if (!r) continue;
    lines.push(`| \`${p}\` | ${t.theme} | ${nodes(r.axe.desktop)} / ${nodes(r.axe.phone)}${rules(r).length ? ' (' + rules(r).join(', ') + ')' : ''} | ${r.requests} | ${r.kb.total} | ${r.kb.script} | ${r.kb.stylesheet} | ${r.kb.font} | ${r.ttfb_ms} | ${r.fcp_ms} | ${r.lcp_ms} |`);
  }
}
const shared = pages.filter((p) => b.pages[p]);
const sum = (t, f) => shared.reduce((n, p) => n + f(t.pages[p]), 0);
lines.push('');
lines.push(`Across the ${shared.length} shared pages: ${a.theme} ${sum(a, (r) => nodes(r.axe.desktop) + nodes(r.axe.phone))} axe issues, ` +
  `${sum(a, (r) => r.kb.total).toFixed(1)} KB, ${sum(a, (r) => r.requests)} requests; ` +
  `${b.theme} ${sum(b, (r) => nodes(r.axe.desktop) + nodes(r.axe.phone))} axe issues, ${sum(b, (r) => r.kb.total).toFixed(1)} KB, ${sum(b, (r) => r.requests)} requests.`);
lines.push('');
lines.push('`/` is measured on Hearth only: its front page is built from Hearth\'s own starter pattern, so there is no identical page to compare.');
process.stdout.write(lines.join('\n') + '\n');
