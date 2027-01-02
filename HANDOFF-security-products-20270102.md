# HANDOFF — Security Products Launch (Jan 2, 2027)

## State: STAGED, NOT LIVE. One blocker: Stripe reconnect (Anthony only).

Anthony approved Jan 2, 2027: "Go live with Duet's prices, Suspicious Call Kit first."
Set prices: Suspicious Call Response Kit $24, Lockdown Checklist $29,
WordPress Hardening Checker $29, Port Protection Kit $24,
Backup Verification Tracker $19, bundle "Small Business Security Setup Kit" $69.

All website work is committed on branch `security-products-launch` (based on
deploy/theme ff57f82). deploy/theme and master are UNTOUCHED; the live site is
unchanged. Everything is gated behind the flag AE_SECURITY_PRODUCTS_LIVE
(functions.php), which ships FALSE, so even a mistaken merge shows nothing:
no pages are created, the hub gains no cards, buy buttons do not exist.

## BLOCKER (Anthony only)

The Stripe connector reports: not_connected, "The Stripe sign-in has expired"
(the 14 day cycle). No Stripe products, prices, or payment links could be
created. Anthony must reconnect Stripe at
https://agent.meta.ai/connectors/reconnect/stripe
then the finish steps below take one short session. Do NOT ask him for API
keys or passwords; the OAuth reconnect is the only step needed.

## What was built (all in the branch)

1. inc/digital-products.php
   - ae_digital_groups() gains a "security" group ("For keeping the business
     safe") only when the flag is on.
   - ae_digital_products() merges ae_security_products_data() only when the
     flag is on: six entries (five kits + bundle) with full sales copy, a
     download based fulfillment line, a 14 day refund line, and per product
     FAQ override support (ae_digital_faq() now honors a 'refund' key).
   - ae_render_security_download($slug): the delivery page renderer. Links to
     the hosted tool + guide under assets/security-products/<slug>/ and states
     support (email only, reply within two business days), refunds, and the AI
     disclosure. The bundle download page lists all five kits.
   - Sales copy rules held: no Sophos small business statistic anywhere in
     page copy (breach cases only: Drift, Salesforce vishing, MGM), no
     "secure/protected/guaranteed" outcome claims, no pen testing, incident
     response, or compliance promises, zero dashes in visible copy.
2. Twelve thin wrappers: page-<slug>.php (ae_render_digital_product) and
   page-<slug>-download.php (ae_render_security_download, 302 to home when
   the flag is off) for the six slugs: suspicious-call-kit, lockdown-checklist,
   wordpress-hardening-checker, port-protection-kit,
   backup-verification-tracker, small-business-security-setup-kit.
3. assets/security-products/<slug>/index.html (the tool, copied from
   ~/workspace/your_files/cheap-products/) and guide.html (the buyer guide
   converted to standalone HTML) for the five kits. These URLs are the
   download delivery and the hosted no login copy for phones.
4. functions.php
   - AE_SECURITY_PRODUCTS_LIVE flag (false) next to AE_AGENT_READY_LIVE.
   - SEO title/description entries for the six sales slugs.
   - "products" SEO description updated to mention the security kits.
   - One init block creating all 12 pages, gated by the flag and its own
     option ae_security_product_pages_created.
5. header.php: the six sales slugs added to the Services inside list.
6. page-products.php: hero line no longer counts products ("One time
   products..."), and the group label prints "One time, instant download"
   for the security group instead of "One time, emailed to you".
7. inc/checkout-links.php: comment block listing the six slugs, set prices,
   and the redirect instruction. NO links added yet (Stripe blocked).

## Verification done

- PHP lint (php-wasm TOKEN_PARSE, full parse): functions.php, header.php,
  page-products.php, inc/digital-products.php, inc/checkout-links.php, and
  all 12 wrappers: LINT OK.
- WASM render test with the flag ON and WP stubs: all six products present
  at the set prices; Suspicious Call Kit sales page contains $24, "Buy now
  for $24", 14 day refund, two business day support, download fulfillment,
  AI disclosure, and no Sophos; its download page links the tool and guide
  asset URLs; the bundle download page links all five tools; the FAQ refund
  answer is the 14 day line. Render test script: ~/scratch-phprender/render-secprod.mjs
  in the sandbox (not in this repo).
- Pre-push gate note: the branch was built on a fresh fast forward pull of
  origin/deploy/theme (ff57f82) before editing, per the stale copy rule.
  Nothing was pushed to deploy/theme, so no live check applies yet.

## Sales tax finding (researched Jan 2, 2027)

Pennsylvania Act 84 of 2016: digital products delivered electronically are
taxable at 6 percent when the customer billing address is in Pennsylvania;
PA tax does not apply to deliveries to customers outside PA (PA Department
of Revenue, "Tax on Digital Products", pa.gov). AE is a PA business, so PA
sales through these links should collect PA tax. Whether Stripe Tax is
enabled on the AE Stripe account could NOT be checked (Stripe not
connected). FLAGGED for Anthony/CPA: confirm the myPATH sales tax license
covers these sales and enable Stripe automatic tax on the new payment links
if advised. Links, when created, should use the Stripe default until that
confirmation lands. This is general information from the PA DOR page, not
tax advice.

## Finish steps once Stripe is reconnected (one session)

1. In Stripe (AE Software Solutions LLC account): create six products and
   one time prices ($24/$29/$29/$24/$19/$69) and six Payment Links. Set each
   link to redirect after payment to its download page:
   https://aesoftwaresolutions.com/<slug>-download/
   (bundle: /small-business-security-setup-kit-download/).
   Decide the tax setting per the flagged item above.
2. Add the six URLs to inc/checkout-links.php under the Jan 2 comment block.
3. Flip AE_SECURITY_PRODUCTS_LIVE to true in functions.php.
4. Merge security-products-launch into deploy/theme (it already contains
   steps 2 and 3 if done on the branch), push deploy/theme, let Hostinger
   deploy, then verify live: each sales page 200 with the right price, each
   buy button reaching the right Stripe checkout with the right amount,
   /products/ showing the security group, and one download page rendering
   its tool and guide links. Revert the merge at once on any 500.
5. Test order: use a 100 percent off promo code on one live link (Suspicious
   Call Kit first), complete checkout, confirm the redirect lands on the
   download page and the tool and guide open, then disable the code. A full
   paid test order was NOT run during staging (no real charge was made).
6. Update ~/workspace/your_files/cheap-products/LAUNCH-LOG.md with the live
   URLs and the test order result.

## Rollback

Nothing is live, so rollback today is: delete the branch. After the finish
steps, rollback is: flip AE_SECURITY_PRODUCTS_LIVE to false (pages 302 or
hide, creation stops) or revert the merge commit.

## FINISH — Jan 2, 2027 ~6:35-6:57 AM ET: ALL SIX LIVE

Anthony reconnected Stripe; the finish steps ran the same morning.

- Stripe (AE Software Solutions LLC, live): six products, one-time prices, and
  payment links created. IDs and URLs are recorded in
  ~/workspace/your_files/cheap-products/LAUNCH-LOG.md (FINISH SESSION section).
  Each link redirects after payment to its /<slug>-download/ page and accepts
  promo codes. Tax: Stripe defaults; automatic_tax NOT enabled on the links
  (account tax settings are active with a PA registration, but per-link
  automatic tax is off, same as all existing AE links; Anthony/CPA decision,
  nothing changed).
- Code: commit 4cc9b1b on security-products-launch added the six URLs to
  inc/checkout-links.php and flipped AE_SECURITY_PRODUCTS_LIVE to true.
  Lint OK (php-wasm full parse) and the WASM render test passed with the
  wired links. Merged to deploy/theme as 5bdd7d7 and pushed. Rollback:
  revert 5bdd7d7 (pre-merge head ff57f82) or flip the flag back to false.
- Live verification: all 6 sales pages and 6 download pages return 200 with
  the right prices and buy links; /products/ shows the security group; all
  buy.stripe.com links return 200 and Stripe read-back confirms product name
  and amount per link; all hosted asset files (tool + guide for five kits)
  return 200.
- Test order: 100%-off coupon zhekAoMz + promo code AELAUNCHTEST (Kit only,
  max 1 redemption) created. Checkout verified up to the hosted page; the
  final browser click-through at $0 and landing on the download page still
  needs a live-browser run, after which coupon zhekAoMz must be deleted.
  No real charge was made.
