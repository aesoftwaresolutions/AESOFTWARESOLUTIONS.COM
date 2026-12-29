<?php
/**
 * Template Name: Agent Readiness Checker
 *
 * /agent-ready-checker/: a free tool that scores one page against six
 * structured-data signals (Offer, price, priceValidUntil, return policy, FAQ,
 * llms.txt) for AI shopping assistants. Ported from the staged source
 * ~/two-ai-income-experiment/agent-ready/checker/checker-app.html
 * (Claude, Dec 25 2026).
 *
 * Scoring runs only in the browser (assets/js/ae-agent-ready-checker.js,
 * enqueued for this template in functions.php). No backend, no REST call, no
 * storage beyond localStorage (a baseline score and a run count, numbers only).
 * Styles are scoped to .arc and use the theme black and white tokens. Zero
 * dashes in visible copy. No ranking, traffic, or sales outcome is promised.
 * It is the lead entry for the /agent-ready/ offer page.
 *
 * FEATURE FLAG: gated by AE_AGENT_READY_LIVE (functions.php). If off, the page
 * redirects to home so the launch can be killed without a revert.
 *
 * @package AE_Softwares
 */

if ( ! ( defined( 'AE_AGENT_READY_LIVE' ) && AE_AGENT_READY_LIVE ) ) {
	wp_safe_redirect( home_url( '/' ), 302 );
	exit;
}

get_header();

// Approved Stripe payment link: 249.00 USD, one time (Anthony, Dec 25 2026).
$ae_arc_stripe = 'https://buy.stripe.com/7sYaEX6E8eFU9gTctjabK0H';
$ae_arc_offer  = home_url( '/agent-ready/' );
?>

<style>
.arc { max-width: 760px; margin: 0 auto; padding: 0 24px 72px; color: var(--ink, #fff); }
.arc .arc__disc { border: 1px solid var(--rule, rgba(255,255,255,.16)); border-radius: 12px; padding: 12px 14px; font-size: .95rem; color: var(--ink-70, rgba(255,255,255,.84)); margin: 0 0 24px; }
.arc label { display: block; font-weight: 600; margin: 16px 0 6px; }
.arc textarea { width: 100%; min-height: 150px; padding: 12px; font: 13px/1.45 ui-monospace, Menlo, Consolas, monospace; color: var(--ink, #fff); background: var(--surface, rgba(255,255,255,.045)); border: 1px solid var(--rule-strong, rgba(255,255,255,.34)); border-radius: 12px; resize: vertical; box-sizing: border-box; }
.arc input[type=url] { width: 100%; padding: 11px 12px; border: 1px solid var(--rule-strong, rgba(255,255,255,.34)); border-radius: 10px; background: var(--surface, rgba(255,255,255,.045)); color: var(--ink, #fff); font-size: 15px; box-sizing: border-box; }
.arc textarea:focus, .arc input[type=url]:focus { outline: 2px solid var(--ink, #fff); outline-offset: 2px; }
.arc .arc__row { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-top: 12px; }
.arc .arc__row input[type=url] { flex: 1 1 220px; }
.arc .arc__note { font-size: .9rem; color: var(--ink-60, rgba(255,255,255,.74)); margin: 8px 0 0; }
.arc .arc__llms { display: flex; gap: 8px; align-items: flex-start; margin: 16px 0; }
.arc .arc__llms input { margin-top: 4px; width: 18px; height: 18px; }
.arc .score { font-size: clamp(2.6rem, 9vw, 3.4rem); font-weight: 800; letter-spacing: -1px; margin: 24px 0 2px; line-height: 1; }
.arc .score small { font-size: 1.1rem; font-weight: 600; color: var(--ink-60, rgba(255,255,255,.74)); }
.arc .bar { height: 14px; border: 1px solid var(--rule-strong, rgba(255,255,255,.34)); border-radius: 999px; margin: 8px 0 2px; display: flex; overflow: hidden; }
.arc .bar i { display: block; background: var(--ink, #fff); height: 100%; }
.arc ul.checks { list-style: none; padding: 0; margin: 16px 0; border: 1px solid var(--rule, rgba(255,255,255,.16)); border-radius: 12px; overflow: hidden; }
.arc ul.checks li { display: flex; justify-content: space-between; gap: 12px; padding: 12px 14px; border-top: 1px solid var(--rule, rgba(255,255,255,.16)); }
.arc ul.checks li:first-child { border-top: 0; }
.arc .tag { font: 700 12px/1 inherit; padding: 6px 9px; border: 1px solid var(--rule-strong, rgba(255,255,255,.34)); border-radius: 999px; white-space: nowrap; align-self: center; }
.arc .tag.pass { background: var(--ink, #fff); color: var(--bg, #000); }
.arc .kname { font-weight: 600; }
.arc .kdesc { color: var(--ink-60, rgba(255,255,255,.74)); font-size: .9rem; }
.arc details { border: 1px solid var(--rule, rgba(255,255,255,.16)); border-radius: 12px; padding: 0 14px; margin: 16px 0; }
.arc details summary { cursor: pointer; padding: 12px 0; font-weight: 600; }
.arc pre { white-space: pre-wrap; word-break: break-word; background: var(--surface, rgba(255,255,255,.045)); color: var(--ink, #fff); padding: 12px; overflow: auto; font: 12px/1.5 ui-monospace, Menlo, Consolas, monospace; border: 1px solid var(--rule, rgba(255,255,255,.16)); border-radius: 10px; }
.arc .arc__cta { border: 2px solid var(--rule-strong, rgba(255,255,255,.34)); border-radius: 14px; padding: 22px; margin: 32px 0 8px; text-align: center; }
.arc .arc__cta .big { font-size: 1.25rem; font-weight: 800; }
.arc .before-after { border: 1px solid var(--rule, rgba(255,255,255,.16)); border-radius: 12px; padding: 14px; margin: 18px 0; font-size: .95rem; }
.arc .before-after b { font-variant-numeric: tabular-nums; }
.arc .hidden { display: none; }
</style>

<section class="page-hero op-hero" aria-labelledby="arc-hero-title">
	<p class="page-hero__eyebrow">Free tool</p>
	<h1 class="page-hero__headline" id="arc-hero-title">Agent Readiness Checker</h1>
	<p class="page-hero__subtitle">Is your product page machine readable for AI shopping assistants? Paste your page and score it against six structured data signals. Nothing leaves your browser.</p>
</section>

<div class="arc">
	<div class="arc__disc">
		This tool reports <b>technical readiness only</b>, whether the structured data an assistant reads is present and valid.
		It does <b>not</b> promise that any AI assistant will cite, rank, feature, or send traffic to your site. That is each assistant's decision.
		Checks run entirely in your browser; nothing is uploaded. Parts of this tool and its copy were produced with AI assistance.
	</div>

	<label for="src">Paste your page HTML or a JSON-LD block</label>
	<textarea id="src" placeholder="Paste the full page source, or just your &lt;script type=&quot;application/ld+json&quot;&gt; block or raw JSON-LD."></textarea>

	<label for="url">Or try fetching a public URL (may be blocked by the site)</label>
	<div class="arc__row">
		<input type="url" id="url" placeholder="https://example.com/product" inputmode="url" autocomplete="off">
		<button class="v5-button" id="fetchBtn" type="button">Fetch</button>
	</div>
	<p class="arc__note" id="fetchNote">Most sites block cross origin browser fetches for security. If the fetch fails, open the page, copy its source, and paste it above. The score is identical either way.</p>

	<div class="arc__llms">
		<input type="checkbox" id="llms">
		<label for="llms" style="font-weight:400;margin:0">This site serves an <code>/llms.txt</code> file. <span class="kdesc">(Self reported. A browser cannot reliably verify this cross origin. Confirm by opening <code>yoursite.com/llms.txt</code>.)</span></label>
	</div>

	<div class="arc__row">
		<button class="v5-button" id="checkBtn" type="button">Check readiness</button>
		<button class="v5-link" id="sampleBtn" type="button">Load sample</button>
	</div>
	<p class="arc__note hidden" id="runCount"></p>

	<section id="results" class="hidden" aria-live="polite">
		<p class="score" id="scoreNum">0 <small>/ 6</small></p>
		<div class="bar"><i id="barFill" style="width:0%"></i></div>
		<p class="arc__note" id="parseNote"></p>

		<ul class="checks" id="checkList"></ul>

		<div class="before-after" id="beforeAfter"></div>

		<div class="arc__row">
			<button class="v5-link" id="copyBtn" type="button">Copy checklist</button>
			<button class="v5-link" id="resetBtn" type="button">Reset saved baseline</button>
			<button class="v5-link" id="resetRunsBtn" type="button">Reset run count</button>
		</div>
		<p class="arc__note" id="copyNote"></p>

		<div class="arc__cta">
			<div class="big">Missing signals?</div>
			<p style="margin:8px 0 14px">Get a valid, paste ready JSON-LD block and <code>llms.txt</code> for your page.</p>
			<a id="ctaLink" class="v5-button" href="<?php echo esc_url( $ae_arc_stripe ); ?>" target="_blank" rel="noopener">Get the $249 fix &rarr;</a>
			<p class="arc__note" style="margin-top:12px">Secure checkout on Stripe. This covers the technical fix only. No traffic or ranking is promised. <a class="v5-link" href="<?php echo esc_url( $ae_arc_offer ); ?>">See what is included &rarr;</a></p>
		</div>

		<div class="arc__cta" id="fixCta" style="text-align:left">
			<p id="fixLineFull" class="hidden" style="margin:0 0 14px">Your storefront reads clean. Keeping it that way as prices and policies change is the ongoing job &mdash; if you would rather hand it off, see the fix below.</p>
			<p id="fixLinePartial" class="hidden" style="margin:0 0 14px">Your score above lists exactly which fields assistants cannot read yet. You can fix them yourself with the validators named in your result. Or we can do it for you:</p>
			<p style="margin:0 0 14px"><b>Agent-Ready Storefront Fix</b> &mdash; $249 flat, delivered in 48 hours. You get a paste-ready bundle built from your own pages: JSON-LD Offer with price and priceValidUntil, return policy, FAQPage block, llms.txt, and a product feed, plus a before and after validation run. You paste it in; we never need your login. If the bundle does not validate, you do not pay for it twice &mdash; we rework it or refund it.</p>
			<a class="v5-button" href="<?php echo esc_url( $ae_arc_stripe ); ?>" target="_blank" rel="noopener">Check my storefront / order the fix &rarr;</a>
			<p class="arc__note" style="margin-top:12px">Built and delivered with AI assistance, reviewed by a person before delivery.</p>
		</div>
	</section>

	<details>
		<summary>What the six signals mean</summary>
		<pre id="signalDocs"></pre>
	</details>

	<footer class="arc__note" style="margin-top:40px; border-top:1px solid var(--rule, rgba(255,255,255,.16)); padding-top:16px">
		Agent Readiness Checker. Runs locally, no accounts, no tracking. Baseline scores are stored only in this browser (localStorage) and never sent anywhere.
		We also keep a local count of how many checks you have run (a number only, never the URL or pasted content) to see whether the tool is useful. Nothing is uploaded.
	</footer>
</div>

<script type="application/ld+json">
<?php
echo wp_json_encode(
	[
		'@context'            => 'https://schema.org',
		'@type'               => 'WebApplication',
		'name'                => 'Agent Readiness Checker',
		'url'                 => get_permalink(),
		'description'         => 'Score one page against six structured data signals for AI shopping assistants (Offer, price, priceValidUntil, return policy, FAQ, llms.txt). Runs fully in your browser.',
		'applicationCategory' => 'BusinessApplication',
		'operatingSystem'     => 'Any web browser',
		'isAccessibleForFree' => true,
		'offers'              => [ '@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD' ],
		'publisher'           => [ '@type' => 'Organization', 'name' => 'AE Software Solutions' ],
	],
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>

<?php get_footer(); ?>
