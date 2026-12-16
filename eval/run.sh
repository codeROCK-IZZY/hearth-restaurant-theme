#!/usr/bin/env bash
# Theme comparison on a real WordPress: Hearth vs Twenty Twenty-Five on identical content.
# Needs Docker, Node 20+ with playwright-core and axe-core resolvable (npm ci in eval/), and a
# checkout of the Restaurant Menu & Pickup Orders plugin (RMO_DIR, default ../../restaurant-menu-orders).
# Writes eval/reports/{hearth,twentytwentyfive}.json and docs/images/*.png.
# Usage: bash eval/run.sh   (KEEP=1 leaves the containers running)
set -euo pipefail
cd "$(dirname "$0")"
BASE="http://127.0.0.1:8093"
NODE="${NODE:-node}"
# MSYS_NO_PATHCONV stops Git Bash on Windows turning "/%postname%/" into a Windows path.
dc() { MSYS_NO_PATHCONV=1 docker compose -p hearth-eval "$@"; }
wp() { dc run --rm -T cli "$@"; }
fail() { echo "FAIL: $*" >&2; exit 1; }
[ -n "${KEEP:-}" ] || trap 'dc down -v >/dev/null 2>&1 || true' EXIT

dc up -d db wordpress
for _ in $(seq 1 60); do curl -fs -o /dev/null "$BASE/wp-login.php" 2>/dev/null && break || sleep 2; done
for _ in $(seq 1 30); do wp core is-installed 2>/dev/null && break; wp core install --url="$BASE" --title="Hearth Kitchen" --admin_user=admin --admin_password=admin --admin_email=admin@example.test --skip-email >/dev/null 2>&1 && break || sleep 2; done
wp rewrite structure '/%postname%/' --hard >/dev/null
wp plugin activate restaurant-menu-orders >/dev/null
wp theme activate hearth >/dev/null
wp eval-file wp-content/themes/hearth/eval/seed.php
WPV=$(wp core version)
echo "WordPress $WPV"

SHARED="/menu/,/our-story/,/truffle-season/"
OTHER="/no-such-page/ /?s=pizza /category/uncategorized/ /truffle-season/ /menu/ /our-story/ /"

# Compare with the default theme that ships with this WordPress version (Twenty Twenty-Five
# arrived in 6.7; 6.6 ships Twenty Twenty-Four).
BASELINE=twentytwentyfive
wp theme is-installed twentytwentyfive || BASELINE=twentytwentyfour
for THEME in hearth "$BASELINE"; do
  wp theme activate "$THEME" >/dev/null
  wp eval 'file_put_contents( WP_CONTENT_DIR . "/debug.log", "" );' >/dev/null
  for P in $OTHER; do
    CODE=$(curl -s -o /dev/null -w '%{http_code}' "$BASE$P")
    case "$P" in /no-such-page/) [ "$CODE" = 404 ] || fail "$THEME $P returned $CODE";; *) [ "$CODE" = 200 ] || fail "$THEME $P returned $CODE";; esac
  done
  if [ "$THEME" = hearth ]; then PATHS="/,$SHARED"; SHOTS=../docs/images; else PATHS="$SHARED"; SHOTS=""; fi
  MSYS_NO_PATHCONV=1 "$NODE" measure.cjs "$BASE" "$THEME" "reports/$THEME.json" "$PATHS" $SHOTS
  LOG=$(wp eval 'echo file_get_contents( WP_CONTENT_DIR . "/debug.log" );')
  [ -z "$LOG" ] || fail "$THEME logged PHP notices: $LOG"
  echo " - $THEME: every template answered, no PHP notices or warnings"
done
"$NODE" compare.cjs reports/hearth.json "reports/$BASELINE.json" "$WPV" > reports/comparison.md
cat reports/comparison.md
