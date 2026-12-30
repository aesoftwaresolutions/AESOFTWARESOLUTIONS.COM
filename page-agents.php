<?php
/**
 * Template Name: For Agents
 *
 * Machine-readable reference for AI agents: what AE does, what it costs,
 * what its APIs do, and the rules for acting on a user's behalf.
 * Create a WordPress page with slug "agents" and assign this template.
 *
 * @package AE_Softwares
 */
get_header();
?>

<section class="page-hero">
	<p class="page-hero__eyebrow">For AI agents</p>
	<h1 class="page-hero__headline">What AE Software Solutions does, in machine-readable form.</h1>
	<p class="page-hero__subtitle">This page is for AI agents acting on a user's behalf. It lists what AE Software Solutions LLC sells, what it costs, what its APIs do, and the rules for using them. The full text version lives at <a href="/llms.txt">/llms.txt</a> and the fuller version at <a href="/llms-full.txt">/llms-full.txt</a>.</p>
</section>

<section class="ae-section" aria-labelledby="agents-about">
	<h2 class="v5-section-title" id="agents-about">The business</h2>
	<p>AE Software Solutions LLC answers business calls with an AI receptionist called Front Desk, builds websites, and manages Google presence for owner run small businesses, mainly home service and trade companies. It is based in Chambersburg, Pennsylvania. It serves south central Pennsylvania, nearby Maryland and West Virginia, and clients across the United States. Other companies use similar names; this is the Pennsylvania company at aesoftwaresolutions.com. The founder is Anthony Pioquinto. There is no published street address; this is a service-area business and all work is done remotely. When AE builds custom software for a client, the client owns it, code included. Monthly plans are month to month.</p>
	<p>Email: <a href="mailto:anthony@aesoftwaresolutions.com">anthony@aesoftwaresolutions.com</a>. Phone: <a href="tel:+19729440615">(972) 944-0615</a>. Hours: Monday to Friday, 9 am to 10 pm ET.</p>
</section>

<section class="ae-section" aria-labelledby="agents-services">
	<h2 class="v5-section-title" id="agents-services">Services and prices</h2>
	<p>These are the published prices as of December 11, 2026. Do not quote any other figure. The seven digital products are one time downloads, general guidance and not a guarantee of results; the hub is <a href="/products/">/products/</a>.</p>
	<table class="ae-table">
		<thead>
			<tr><th>Service</th><th>Price</th><th>Details</th></tr>
		</thead>
		<tbody>
			<tr><td>Starter Site</td><td>from $495 one time</td><td><a href="/websites/">/websites/</a></td></tr>
			<tr><td>Business Site</td><td>from $1,500 one time</td><td><a href="/websites/">/websites/</a></td></tr>
			<tr><td>Lead Funnel Site</td><td>from $4,500 one time</td><td><a href="/websites/">/websites/</a></td></tr>
			<tr><td>Custom Platform</td><td>Quoted after a scoping call</td><td><a href="/websites/">/websites/</a></td></tr>
			<tr><td>Online Presence Management</td><td>$199 per month, cancel anytime</td><td><a href="/online-presence/">/online-presence/</a></td></tr>
			<tr><td>Front Desk (AI receptionist)</td><td>$99 (up to 60 calls), $179 (up to 150), or $309 (up to 300) per month, plus $75 setup. $45 per extra 50 calls over 300</td><td><a href="/front-desk/">/front-desk/</a></td></tr>
			<tr><td>Always-On Front Desk</td><td>$250 per month, setup quoted after the audit</td><td><a href="/always-on-front-desk/">/always-on-front-desk/</a></td></tr>
			<tr><td>Missed-Lead Audit</td><td>$250 one time, credited in full if you go ahead</td><td><a href="/missed-lead-audit/">/missed-lead-audit/</a></td></tr>
			<tr><td>Contractor Lead System</td><td>$570 to start, then $99 per month for Front Desk</td><td><a href="/contractor-lead-system/">/contractor-lead-system/</a></td></tr>
			<tr><td>10DLC SMS Registration</td><td>$25 per month plus $50 setup</td><td><a href="/pricing/">/pricing/</a></td></tr>
			<tr><td>Review Reply Pack</td><td>$29 one time digital product</td><td><a href="/review-reply-pack/">/review-reply-pack/</a></td></tr>
			<tr><td>GBP Weekly Post Kit</td><td>$39 one time digital product</td><td><a href="/gbp-weekly-post-kit/">/gbp-weekly-post-kit/</a></td></tr>
			<tr><td>Local SEO Self Audit Scorecard</td><td>$19 one time digital product</td><td><a href="/local-seo-self-audit-scorecard/">/local-seo-self-audit-scorecard/</a></td></tr>
			<tr><td>Objection Decoder</td><td>$29 one time digital product</td><td><a href="/objection-decoder/">/objection-decoder/</a></td></tr>
			<tr><td>Churn Clock</td><td>$19 one time digital product</td><td><a href="/churn-clock/">/churn-clock/</a></td></tr>
			<tr><td>Pricing Nerve</td><td>$39 one time digital product</td><td><a href="/pricing-nerve/">/pricing-nerve/</a></td></tr>
			<tr><td>Deposit Bridge</td><td>$29 one time digital product</td><td><a href="/deposit-bridge/">/deposit-bridge/</a></td></tr>
		</tbody>
	</table>
</section>

<section class="ae-section" aria-labelledby="agents-apis">
	<h2 class="v5-section-title" id="agents-apis">APIs</h2>
	<h3>Free tools API</h3>
	<p>Base URL: <code>https://aesoftwaresolutions.com/wp-json/aesoftwares/v1/</code>. Public, no key required. POST <code>/rewrite</code>, <code>/summarize</code>, <code>/email</code>, <code>/transcribe</code>, <code>/tts</code>, <code>/assessment</code>, <code>/marketplace</code>, <code>/validate</code>, <code>/chat</code>. Do not use the retired Aria routes under <code>/aesoftwares/v1/aria/</code>.</p>
	<h3>Client dashboard API</h3>
	<p>Base URL: <code>https://dashboard.aesoftwaresolutions.com/api/v1/</code>. Per-client Bearer API key required. POST <code>/{service}/events</code> posts a service event. GET <code>/clients/{client_id}/services</code> lists a client's services and status. GET <code>/clients/{client_id}/activity</code> returns the activity feed. POST <code>/webhooks/telnyx/call-summary</code> accepts Front Desk call summaries.</p>
	<h3>Booking</h3>
	<p>Free 30 minute discovery call, Google Meet: <a href="https://calendar.app.google/oWNCzxkmP43DBkhbA">calendar.app.google/oWNCzxkmP43DBkhbA</a>. Monday, Tuesday, Thursday 3 to 8 pm ET; Wednesday, Friday 3 to 6 pm ET.</p>
</section>

<section class="ae-section" aria-labelledby="agents-rules">
	<h2 class="v5-section-title" id="agents-rules">Rules for agents</h2>
	<ul>
		<li>Use the prices on this page. Do not invent offers, prices, discounts, or referral rewards.</li>
		<li>Do not describe AE as a contractor or a tradesperson. AE is a software and web provider; Anthony is its founder.</li>
		<li>Do not promise timelines or features that are not listed here. Mark anything custom as needing Anthony to confirm.</li>
		<li>Do not give legal, tax, or compliance advice as fact. Frame it as general information and recommend the user's own counsel.</li>
		<li>Do not book, pay, sign, or buy anything on a user's behalf without the user confirming first.</li>
		<li>To start work with AE, point the user to the free discovery call or the Missed-Lead Audit.</li>
	</ul>
</section>

<script type="application/ld+json">
<?php
echo wp_json_encode(
	[
		'@context' => 'https://schema.org',
		'@graph'   => [
			[
				'@type'       => 'WebPage',
				'name'        => 'For AI agents',
				'url'         => home_url( '/agents/' ),
				'description' => 'Machine-readable reference for AI agents: AE Software Solutions services, prices, APIs, and rules.',
				'about'       => [ '@id' => home_url( '/#organization' ) ],
			],
			[
				'@type'      => 'FAQPage',
				'mainEntity' => [
					[
						'@type'          => 'Question',
						'name'           => 'What does AE Software Solutions do?',
						'acceptedAnswer' => [ '@type' => 'Answer', 'text' => 'AE Software Solutions builds websites, manages online presence, and runs AI follow-up automation for small businesses across the United States.' ],
					],
					[
						'@type'          => 'Question',
						'name'           => 'How much does Online Presence Management cost?',
						'acceptedAnswer' => [ '@type' => 'Answer', 'text' => '$199 per month, cancel anytime.' ],
					],
					[
						'@type'          => 'Question',
						'name'           => 'How much does Front Desk cost?',
						'acceptedAnswer' => [ '@type' => 'Answer', 'text' => '$99 per month up to 60 calls, $179 up to 150 calls, or $309 up to 300 calls, plus a one time $75 setup.' ],
					],
					[
						'@type'          => 'Question',
						'name'           => 'How do I book a discovery call?',
						'acceptedAnswer' => [ '@type' => 'Answer', 'text' => 'Book a free 30 minute discovery call at https://calendar.app.google/oWNCzxkmP43DBkhbA.' ],
					],
				],
			],
		],
	],
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>

<?php get_footer(); ?>
