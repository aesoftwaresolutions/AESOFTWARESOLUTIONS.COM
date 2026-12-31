#!/usr/bin/env bash
# Guardrail: catch silent checkout/sale leaks before they ship.
#
# Fails (exit 1) if either:
#   1. A template calls ae_checkout_url('slug') with a slug that is NOT
#      defined in inc/checkout-links.php. Undefined slugs fall back to
#      /contact/, silently losing the sale.
#   2. A buy.stripe.com link is hardcoded anywhere OUTSIDE
#      inc/checkout-links.php. Inline links bypass the single source of
#      truth, escape every audit, and drift out of sync with Stripe.
#
# Run from the theme root:  bash scripts/check-checkout-links.sh
set -euo pipefail
cd "$(dirname "$0")/.."

LINKS="inc/checkout-links.php"
fail=0

used=$(grep -rhoE "ae_checkout_url\(\s*'[a-z0-9-]+'" --include=*.php . \
  | grep -oE "'[a-z0-9-]+'" | tr -d "'" | sort -u)
defined=$(grep -oE "^[[:space:]]*'[a-z0-9-]+'[[:space:]]*=>" "$LINKS" \
  | grep -oE "'[a-z0-9-]+'" | tr -d "'" | sort -u)

missing=$(comm -23 <(printf '%s\n' "$used") <(printf '%s\n' "$defined") || true)
if [ -n "$missing" ]; then
  echo "FAIL: ae_checkout_url() slug(s) used but not defined in $LINKS (these fall back to /contact/ and lose the sale):"
  echo "$missing" | sed 's/^/  - /'
  fail=1
fi

inline=$(grep -rnE "buy\.stripe\.com" --include=*.php . | grep -v "$LINKS" || true)
if [ -n "$inline" ]; then
  echo "FAIL: hardcoded buy.stripe.com link(s) outside $LINKS (move them into $LINKS and use ae_checkout_url()):"
  echo "$inline" | sed 's/^/  - /'
  fail=1
fi

if [ "$fail" -eq 0 ]; then
  echo "OK: every ae_checkout_url() slug resolves and no Stripe links are hardcoded outside $LINKS."
fi
exit "$fail"
