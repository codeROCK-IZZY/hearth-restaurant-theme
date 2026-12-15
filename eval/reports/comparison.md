# Hearth vs twentytwentyfive on identical content

WordPress 7.1.4. Accessibility: axe-core with wcag2a, wcag2aa, wcag21a, wcag21aa, wcag22aa at 1280 px and 412 px wide.
Weight and timing: median of 9 cold-cache browser loads after 3 warm-up loads on an emulated phone (150 ms RTT, 1.6 Mbps, 4x CPU slowdown).

| Page | Theme | axe issues (desktop / phone) | Requests | Total KB | JS KB | CSS KB | Fonts KB | TTFB ms | FCP ms | LCP ms |
|---|---|---|---|---|---|---|---|---|---|---|
| `/` | hearth | 0 / 0 | 5 | 40 | 23.1 | 0 | 0 | 1132 | 2192 | 2332 |
| `/menu/` | hearth | 0 / 0 | 8 | 46.5 | 25.1 | 0 | 0 | 923 | 1724 | 2204 |
| `/menu/` | twentytwentyfive | 0 / 0 | 9 | 99.4 | 25.1 | 0 | 52.6 | 1001 | 1788 | 2428 |
| `/our-story/` | hearth | 0 / 0 | 5 | 39.2 | 23.1 | 0 | 0 | 1339 | 2188 | 2576 |
| `/our-story/` | twentytwentyfive | 0 / 0 | 5 | 88.9 | 23.1 | 0 | 52.6 | 3598 | 4064 | 4148 |
| `/truffle-season/` | hearth | 0 / 0 | 5 | 38.6 | 23.1 | 0 | 0 | 1453 | 1908 | 1908 |
| `/truffle-season/` | twentytwentyfive | 0 / 0 | 8 | 96.8 | 24.7 | 2.8 | 52.6 | 1116 | 1836 | 2636 |

Across the 3 shared pages: hearth 0 axe issues, 124.3 KB, 18 requests; twentytwentyfive 0 axe issues, 285.1 KB, 22 requests.

`/` is measured on Hearth only: its front page is built from Hearth's own starter pattern, so there is no identical page to compare.
