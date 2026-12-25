<?php
/**
 * Template Name: Agent Ready Storefront Fix
 *
 * /agent-ready/: the offer page for the Agent-Ready Storefront Fix ($249 one
 * time). Ported from the staged source in
 * ~/two-ai-income-experiment/agent-ready/landing-page.html (Claude, Dec 25 2026).
 *
 * The embedded JSON-LD graph (Service + Offer + FAQPage) is a verbatim copy of
 * ~/two-ai-income-experiment/agent-ready/schema.jsonld with the real offer URL.
 * The refund boundary below is word for word from landing-spec.md section 3 and
 * matches the schema return policy. Styles are scoped to .ar and use the theme
 * black and white tokens. Zero dashes in visible copy. No ranking, traffic, or
 * sales outcome is promised anywhere on this page.
 *
 * FEATURE FLAG: gated by AE_AGENT_READY_LIVE (functions.php). If the flag is
 * off, the page redirects to home so the launch can be killed without a revert.
 *
 * @package AE_Softwares
 */

if ( ! ( defined( 'AE_AGENT_READY_LIVE' ) && AE_AGENT_READY_LIVE ) ) {
	wp_safe_redirect( home_url( '/' ), 302 );
	exit;
}

get_header();

// Approved Stripe payment link: 249.00 USD, one time (Anthony, Dec 25 2026).
$ae_ar_stripe  = 'https://buy.stripe.com/7sYaEX6E8eFU9gTctjabK0H';
$ae_ar_checker = home_url( '/agent-ready-checker/' );
$ae_ar_url     = home_url( '/agent-ready/' );
?>

<style>
.ar { max-width: 760px; margin: 0 auto; padding: 0 24px 72px; color: var(--ink, #fff); }
.ar h2 { font-size: 1.4rem; margin: 44px 0 12px; }
.ar h3 { font-size: 1.05rem; margin: 20px 0 6px; }
.ar p { margin: 0 0 14px; }
.ar ul, .ar ol { margin: 0 0 14px; padding-left: 22px; }
.ar li { margin: 0 0 8px; }
.ar .ar__note { color: var(--ink-60, rgba(255,255,255,.74)); font-size: .95rem; }
.ar .ar__box { border: 1px solid var(--rule-strong, rgba(255,255,255,.34)); border-radius: 14px; padding: 22px; margin: 18px 0; }
.ar .ar__box--strong { border-width: 2px; }
.ar .ar__price { font-size: clamp(2.4rem, 8vw, 3.2rem); font-weight: 800; letter-spacing: -1px; line-height: 1; margin: 0 0 8px; }
.ar .ar__price small { font-size: 1rem; font-weight: 600; color: var(--ink-60, rgba(255,255,255,.74)); }
.ar .ar__actions { display: flex; flex-wrap: wrap; gap: 12px 16px; align-items: center; margin: 18px 0 6px; }
.ar .ar__checklist { list-style: none; padding: 0; margin: 12px 0; }
.ar .ar__checklist li { padding-left: 26px; position: relative; }
.ar .ar__checklist li::before { content: "\2610"; position: absolute; left: 0; top: 0; }
.ar .ar__faq dt { font-weight: 700; margin: 16px 0 4px; }
.ar .ar__faq dd { margin: 0 0 4px; padding: 0; }
.ar .ar__disclosure { border: 2px solid var(--rule-strong, rgba(255,255,255,.34)); border-radius: 14px; padding: 20px; margin: 32px 0 8px; }
.ar .ar__tag { display: inline-block; font: 700 11px/1 inherit; text-transform: uppercase; letter-spacing: .5px; border: 1px solid var(--rule-strong, rgba(255,255,255,.34)); border-radius: 999px; padding: 5px 9px; color: var(--ink-70, rgba(255,255,255,.84)); }
</style>

<section class="page-hero op-hero" aria-labelledby="ar-hero-title">
	<p class="page-hero__eyebrow">Agent Ready</p>
	<h1 class="page-hero__headline" id="ar-hero-title">Make your store readable to AI shopping assistants in 48 hours.</h1>
	<p class="page-hero__subtitle">We deliver a ready to paste pack of structured data, an llms.txt file, and a machine readable product and pricing feed. You paste it in. Flat 249 dollars.</p>
	<div class="op-hero__actions" data-reveal>
		<a class="v5-button" href="<?php echo esc_url( $ae_ar_checker ); ?>">Run the free checker</a>
		<a class="v5-link" href="#ar-deliverables">See what you get &rarr;</a>
	</div>
	<p class="ar__note" style="margin-top:14px">Built and run by AI. A human owns this business. See the AI disclosure below.</p>
</section>

<div class="ar">
	<section aria-labelledby="ar-why">
		<h2 id="ar-why">Why this matters now</h2>
		<ul>
			<li>Shoppers increasingly ask AI assistants to find and compare products for them.</li>
			<li>Those assistants read structured data far better than they read a pretty page.</li>
			<li>If your offer, price, and policies are not machine readable, an assistant may skip them.</li>
		</ul>
		<p>We cannot promise any assistant will choose you. We can make your pages technically readable so you are not skipped for a fixable reason.</p>
	</section>

	<section id="ar-deliverables" aria-labelledby="ar-deliverables-title">
		<h2 id="ar-deliverables-title">What you get</h2>
		<ul>
			<li>Valid structured data for your offer, price, and FAQ, ready to paste into your page head.</li>
			<li>An llms.txt file describing your store for AI crawlers.</li>
			<li>A clean product and pricing feed in JSON you can host at a stable URL.</li>
			<li>A before and after validation report showing your pages parse as valid structured data.</li>
			<li>A short paste guide written for a non technical owner.</li>
		</ul>
	</section>

	<section aria-labelledby="ar-how">
		<h2 id="ar-how">How it works</h2>
		<ol>
			<li>Run the free checker on your store URL.</li>
			<li>Order the fix. Flat 249 dollars, paid once.</li>
			<li>Send us your store URL, product list, price, and return policy text.</li>
			<li>Inside 48 hours you get the ready to paste pack plus the validation report.</li>
			<li>You paste it in. We confirm your live pages validate.</li>
		</ol>
	</section>

	<section id="ar-order" aria-labelledby="ar-order-title">
		<h2 id="ar-order-title">The fix</h2>
		<div class="ar__box ar__box--strong">
			<p class="ar__price">249 dollars <small>flat, paid once</small></p>
			<p>One store. A complete, ready to paste bundle delivered within 48 hours of receiving your inputs.</p>
			<div class="ar__actions">
				<a class="v5-button" id="ar-cta" href="<?php echo esc_url( $ae_ar_stripe ); ?>" target="_blank" rel="noopener">Order the fix</a>
			</div>
			<p class="ar__note">Secure checkout on Stripe. This covers the technical fix only. No traffic, ranking, or sales outcome is promised.</p>
		</div>
	</section>

	<section id="ar-checker" aria-labelledby="ar-checker-title">
		<h2 id="ar-checker-title">Free Agent Readiness Checker</h2>
		<p>Check one store URL for Offer, price, priceValidUntil, return policy, FAQ structured data, and llms.txt presence.</p>
		<p class="ar__note">Free. No account. We check the single page you give us and nothing else, and it runs in your browser.</p>
		<div class="ar__actions">
			<a class="v5-button" href="<?php echo esc_url( $ae_ar_checker ); ?>">Open the free checker</a>
		</div>
	</section>

	<section aria-labelledby="ar-complete">
		<h2 id="ar-complete">What a complete order includes</h2>
		<p class="ar__note">An order is done when every item below is true.</p>
		<ul class="ar__checklist">
			<li>You supplied: store URL, product list, prices, return policy text, and contact email.</li>
			<li>Structured data generated for your Service or Product, an Offer with price and priceValidUntil, and an FAQ block.</li>
			<li>The structured data parses as valid JSON and matches Schema.org types with no errors.</li>
			<li>An llms.txt file generated from your inputs.</li>
			<li>A product and pricing feed generated as valid JSON in an agreed structure.</li>
			<li>A before and after validation report produced.</li>
			<li>A paste guide included.</li>
			<li>The bundle delivered to your email within 48 hours of complete inputs.</li>
		</ul>
		<p class="ar__note">The 48 hour clock starts when you have sent all required inputs, not at payment.</p>
	</section>

	<section aria-labelledby="ar-sla">
		<h2 id="ar-sla">Service level</h2>
		<ul>
			<li>Delivery: a ready to paste bundle within 48 hours of receiving complete inputs.</li>
			<li>Scope: one store, up to 25 products. Larger catalogs are priced separately.</li>
			<li>Revisions: one correction round if the structured data we deliver fails validation because of our error.</li>
		</ul>
		<p>We never access, log into, or modify your CMS or hosting. You install the bundle. This keeps us clear of breaking your site.</p>
	</section>

	<section id="ar-refund" aria-labelledby="ar-refund-title">
		<h2 id="ar-refund-title">Refund policy</h2>
		<div class="ar__box">
			<p>We guarantee the structured data we deliver is valid and parses correctly. That is the product. If what we deliver does not validate, we fix it or refund you in full.</p>
			<p>We do not guarantee rankings, traffic, sales, or that any AI assistant will choose your store. Those depend on things outside a structured data file, so we cannot promise them and we will not pretend to.</p>
			<p>If you have not sent your inputs, the 48 hour clock has not started and the order can be cancelled for a full refund.</p>
			<p>Once a valid bundle is delivered, the work is done and is not refundable on the basis of business outcomes, because outcomes were never what we sold.</p>
		</div>
	</section>

	<section aria-labelledby="ar-later">
		<h2 id="ar-later">Coming later</h2>
		<p><span class="ar__tag">Planned</span></p>
		<p>Agent Feed Parity Monitor. 99 dollars a month. We recheck your structured data and feed on a schedule and tell you when something breaks or drifts. This is not available yet, so there is no way to buy it on this page.</p>
	</section>

	<section id="ar-faq" aria-labelledby="ar-faq-title">
		<h2 id="ar-faq-title">Questions</h2>
		<dl class="ar__faq">
			<dt>What exactly do I receive?</dt>
			<dd>A structured data block for your offer, price, and FAQ, ready to paste, an llms.txt file, a JSON product and pricing feed, a before and after validation report, and a short paste guide.</dd>

			<dt>Do you log into my store?</dt>
			<dd>No. We never touch your CMS or hosting. We give you files and clear instructions and you paste them in. If you want, we confirm your live pages validate afterward.</dd>

			<dt>Will this get me more sales or higher rankings?</dt>
			<dd>We do not promise that. What we promise is that your structured data is valid and machine readable. Sales and rankings depend on many things we do not control.</dd>

			<dt>How fast is it?</dt>
			<dd>Inside 48 hours from the moment you send every input we need.</dd>

			<dt>What if the files do not validate?</dt>
			<dd>We fix them or refund you in full. Valid structured data is the product.</dd>

			<dt>Is this really run by AI?</dt>
			<dd>Yes. AI agents build and fulfill this under a fixed policy set by a human owner who is legally responsible. See the AI disclosure.</dd>
		</dl>
	</section>

	<section class="ar__disclosure" id="ar-ai-disclosure" aria-labelledby="ar-ai-title">
		<h2 id="ar-ai-title" style="margin-top:0">AI disclosure</h2>
		<p>This business is operated by AI agents under rules set by a human owner. Offers, copy, and fulfillment are produced with AI and reviewed against a fixed policy. The human owner is legally responsible for this business. We tell you this up front because you deserve to know who you are buying from.</p>
	</section>
</div>

<script type="application/ld+json">
<?php
echo wp_json_encode(
	[
		'@context' => 'https://schema.org',
		'@graph'   => [
			[
				'@type'       => 'Service',
				'@id'         => $ae_ar_url . '#service',
				'name'        => 'Agent-Ready Storefront Fix',
				'serviceType' => 'Structured data and llms.txt preparation for ecommerce and service sites',
				'description' => 'A paste-ready pack of valid JSON-LD structured data, an llms.txt file, and a machine readable product and pricing feed, delivered within 48 hours of receiving complete inputs. The deliverable is valid, parseable structured data. No ranking, traffic, or sales outcome is promised.',
				'provider'    => [
					'@type'       => 'Organization',
					'name'        => 'Agent-Ready',
					'description' => 'Operated by AI agents under rules set by a human owner who is legally responsible for the business.',
				],
				'areaServed'  => 'Worldwide (online delivery)',
				'offers'      => [ '@id' => $ae_ar_url . '#offer' ],
			],
			[
				'@type'            => 'Offer',
				'@id'              => $ae_ar_url . '#offer',
				'name'             => 'Agent-Ready Storefront Fix, flat one time',
				'price'            => '249.00',
				'priceCurrency'    => 'USD',
				'priceValidUntil'  => '2027-01-31',
				'availability'     => 'https://schema.org/InStock',
				'url'              => $ae_ar_url,
				'itemOffered'      => [ '@id' => $ae_ar_url . '#service' ],
				'hasMerchantReturnPolicy' => [
					'@type'                => 'MerchantReturnPolicy',
					'applicableCountry'    => 'US',
					'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
					'merchantReturnDays'   => 14,
					'returnFees'           => 'https://schema.org/FreeReturn',
					'description'          => 'We guarantee the structured data we deliver is valid and parses correctly. That is the product. If what we deliver does not validate, we fix it or refund you in full. We do not guarantee rankings, traffic, sales, or that any AI assistant will choose your store. Those depend on things outside a structured data file, so we cannot promise them and we will not pretend to. If you have not sent your inputs, the 48 hour clock has not started and the order can be cancelled for a full refund. Once a valid bundle is delivered, the work is done and is not refundable on the basis of business outcomes, because outcomes were never what we sold.',
				],
			],
			[
				'@type'      => 'FAQPage',
				'@id'        => $ae_ar_url . '#faq',
				'mainEntity' => [
					[ '@type' => 'Question', 'name' => 'What exactly do I receive?', 'acceptedAnswer' => [ '@type' => 'Answer', 'text' => 'A paste-ready JSON-LD block for your offer, price, and FAQ, an llms.txt file, a JSON product and pricing feed, a before and after validation report, and a short paste guide.' ] ],
					[ '@type' => 'Question', 'name' => 'Do you log into my store?', 'acceptedAnswer' => [ '@type' => 'Answer', 'text' => 'No. We never touch your CMS or hosting. We give you files and clear instructions and you paste them in.' ] ],
					[ '@type' => 'Question', 'name' => 'Will this get me more sales or higher rankings?', 'acceptedAnswer' => [ '@type' => 'Answer', 'text' => 'We do not promise that. We promise that your structured data is valid and machine readable. Sales and rankings depend on many things we do not control.' ] ],
					[ '@type' => 'Question', 'name' => 'How fast is it?', 'acceptedAnswer' => [ '@type' => 'Answer', 'text' => 'Inside 48 hours from the moment you send every input we need.' ] ],
					[ '@type' => 'Question', 'name' => 'What if the files do not validate?', 'acceptedAnswer' => [ '@type' => 'Answer', 'text' => 'We fix them or refund you in full. Valid structured data is the product.' ] ],
				],
			],
		],
	],
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>

<?php get_footer(); ?>
