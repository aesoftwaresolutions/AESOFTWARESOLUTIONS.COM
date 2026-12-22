<?php
/**
 * Digital products (Dec 20 2026).
 *
 * Seven one time digital products sold on their own pages plus the /products/
 * hub. Visible copy comes verbatim from the approved sales copy and uses the
 * site "we" voice with zero dashes in visible text. Files are emailed after
 * payment; never an instant download.
 *
 * This file holds the product data, the shared fulfillment and AI disclosure
 * lines, and a renderer that outputs a full product page body reusing the
 * Contractor Lead System template classes (page-contractor-lead-system.php).
 * Checkout URLs come from ae_checkout_url() (inc/checkout-links.php); no Stripe
 * URL is ever hardcoded here.
 *
 * These are separate from inc/products.php (the Dec 11 core offer path) and do
 * not appear in the top nav.
 *
 * @package AE_Softwares
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared fulfillment line, shown on every product page and the hub.
 *
 * @return string
 */
function ae_digital_fulfillment() {
	return 'Pay securely through Stripe and we email your file from quickfix@aesoftwaresolutions.com within 24 hours. Reply to that email if anything is missing.';
}

/**
 * Shared AI disclosure, shown on every product page and the hub.
 *
 * @return string
 */
function ae_digital_disclosure() {
	return 'We built this product with AI assistance and reviewed it before listing. It is general guidance, not a guarantee of results.';
}

/**
 * Group labels for the hub and related sections.
 *
 * @return array<string, string>
 */
function ae_digital_groups() {
	return [
		'local'   => 'For local presence',
		'pricing' => 'For pricing and sales',
	];
}

/**
 * Product data, keyed by slug.
 *
 * @return array<string, array<string, mixed>>
 */
function ae_digital_products() {
	static $products = null;
	if ( null !== $products ) {
		return $products;
	}

	$products = [
		'review-reply-pack' => [
			'name'      => 'Review Reply Pack',
			'group'     => 'local',
			'price'     => '$29',
			'price_num' => '29.00',
			'headline'  => 'Answer every Google review in five minutes, without sounding like a robot.',
			'subhead'   => 'We give you 40 ready to send replies for every kind of review, from five star praise to angry one star complaints. You copy, adjust the tone, and paste, so no review ever sits ignored again.',
			'summary'   => '40 ready to send replies for every kind of Google review.',
			'who'       => 'Local service owners who know replies matter and hate writing them.',
			'inside'    => [
				'40 reply templates across all ratings',
				'Tone guide from warm to formal',
				'Never say list that keeps you policy safe',
				'Script for handling fake or unfair reviews',
				'Weekly review checklist that takes 15 minutes',
			],
			'sample_label' => 'One reply from the pack, for a hard one star review.',
			'sample'    => '"[Name], we are sorry. This is not the experience we want anyone to have. Please contact [owner name] at [phone] so we can look into it directly."',
			'format'    => 'a document with templates and guides you can open on any computer',
			// Free tool link shown in the hero (Dec 22 2026).
			'tool'      => [ 'url' => '/review-reply-grader/', 'label' => 'Try the free Review Reply Grader' ],
		],
		'gbp-weekly-post-kit' => [
			'name'      => 'GBP 20 Minute Weekly Post Kit',
			'group'     => 'local',
			'price'     => '$39',
			'price_num' => '39.00',
			'headline'  => 'A year of Google Business Profile posts, written for you.',
			'subhead'   => 'We hand you 52 fill in the blank posts, one for every week, plus a 20 minute routine to publish them. You stop staring at a blank box and keep your profile active all year.',
			'summary'   => '52 fill in the blank Google Business Profile posts, one for every week.',
			'who'       => 'Local service businesses with a Google Business Profile and no time to write posts.',
			'inside'    => [
				'52 weekly post templates covering offers, questions, job stories, seasonal topics, and trust',
				'20 minute posting routine with a monthly calendar',
				'Photo guide and timing cheat sheet',
				'Link tracking pattern you fill in yourself',
				'Headline swipe file',
			],
			'sample_label' => 'Three templates from the kit.',
			'sample'    => 'Offer: "Free [estimate or consult] this week in [town]." Question: "How much does [service] cost? Most jobs land between [range]. Final quote after we see it." Trust: "Every job ends with [cleanup or walkthrough or check]."',
			'format'    => 'a document with templates and a calendar you can open on any computer',
		],
		'local-seo-self-audit-scorecard' => [
			'name'      => 'Quick Local SEO Self Audit Scorecard',
			'group'     => 'local',
			'price'     => '$19',
			'price_num' => '19.00',
			'headline'  => 'Score your Google presence out of 100 in 20 minutes.',
			'subhead'   => 'We turn your local SEO into 25 weighted checks that add up to one clear score. You see exactly where you stand and get a ranked list of what to fix first.',
			'summary'   => 'Score your Google presence out of 100 with 25 weighted checks.',
			'who'       => 'Owners who want to know whether their Google presence is helping or leaking leads.',
			'inside'    => [
				'25 weighted checks across profile, photos, reviews, services, and website',
				'Score out of 100 with plain English bands',
				'Prioritized fix list in the order we would do the work',
				'Guidance on when to hire it out instead',
				'Spreadsheet version that totals your score for you',
			],
			'sample_label' => 'The score bands from the scorecard.',
			'sample'    => '85 to 100 means strong, maintain weekly. 65 to 84 means solid, fix the reds. 40 to 64 means leaking leads, prioritize the fix list. Under 40 means start with profile basics or hire it out.',
			'format'    => 'a scorecard with a spreadsheet version you can open in Google Sheets or Excel',
		],
		'objection-decoder' => [
			'name'      => 'Objection Decoder',
			'group'     => 'pricing',
			'price'     => '$29',
			'price_num' => '29.00',
			'headline'  => 'Know what to say the moment a lead pushes back.',
			'subhead'   => 'We decode the eight objections buyers actually raise and give you three ways to answer each one, from holding your price to walking away clean. You filter to your service and price level, read the line, and keep the conversation moving.',
			'summary'   => 'The eight objections buyers raise, with three ways to answer each one.',
			'who'       => 'Solo service pros, coaches, consultants, freelancers, and small agencies who freeze when a prospect says too expensive or goes silent.',
			'inside'    => [
				'8 common objections across 4 service types and 3 price levels',
				'Hold, soften, and walk away replies for every combination',
				'Distinct language at each price level, from value to proof to outcome',
				'A note on when to stand firm',
				'The reasoning behind every reply, specific to each objection',
			],
			'sample_label' => 'One row from the matrix, for too expensive from a freelancer client.',
			'sample'    => 'Hold firm: "Totally fair to flag price. Can I ask what you were expecting to invest? The price covers full scope including revisions. I can trim scope, but I do not discount the same work."',
			'format'    => 'a matrix document you can open on any computer',
		],
		'churn-clock' => [
			'name'      => 'Churn Clock',
			'group'     => 'pricing',
			'price'     => '$19',
			'price_num' => '19.00',
			'headline'  => 'See what every lost subscriber really costs you.',
			'subhead'   => 'We built a calculator that turns your churn rate into real dollars, from monthly revenue lost to the value of each save. You enter six numbers and watch the true cost of churn appear.',
			'summary'   => 'A calculator that turns your churn rate into real dollars.',
			'who'       => 'Indie newsletter and software founders with up to about 500 subscribers who do not know what one save is worth.',
			'inside'    => [
				'Plug in calculator that opens in Google Sheets or Excel',
				'Monthly and lifetime revenue views, labeled separately',
				'Value of each saved subscriber',
				'Break even point for your save efforts',
				'12 month projection with and without saves',
			],
			'sample_label' => 'The worked example built into the sheet.',
			'sample'    => '300 subscribers at $15 a month equals $4,500 in monthly revenue. At 5 percent monthly churn, 15 subscribers leave each month, and each one represents $210 in lifetime value.',
			'format'    => 'a calculator that opens in Google Sheets or Excel',
		],
		'pricing-nerve' => [
			'name'      => 'The Pricing Nerve',
			'group'     => 'pricing',
			'price'     => '$39',
			'price_num' => '39.00',
			'headline'  => 'Find out why you undercharge, then fix it this week.',
			'subhead'   => 'We score how you really behave around price across eight everyday scenarios and name your pricing profile. You get a suggested raise range and a three step script to have the conversation without flinching.',
			'summary'   => 'Find your pricing profile and get a script to raise your rates.',
			'who'       => 'Freelancers and small agencies who know their rates are low and keep putting off the raise.',
			'inside'    => [
				'8 scenario self test with automatic scoring',
				'Your pricing profile, named and explained',
				'Suggested raise range matched to your profile',
				'3 step raise script for each profile',
				'Guide to holding your new price',
			],
			'sample_label' => 'The three profiles.',
			'sample'    => 'The Apologizer discounts before anyone asks. The Wobbler raises, then explains and apologizes. The Steady Hand quotes, holds, and trims scope instead of price.',
			'format'    => 'a scorecard document you can open on any computer',
		],
		'deposit-bridge' => [
			'name'      => 'Deposit Bridge',
			'group'     => 'pricing',
			'price'     => '$29',
			'price_num' => '29.00',
			'headline'  => 'Turn a verbal yes into a paid deposit in 72 hours.',
			'subhead'   => 'We give you a dated slot hold that expires, a tracker that tells you exactly which message to send on which day, and four scripts including the graceful release that brings ghosts back. No chasing and no discounting.',
			'summary'   => 'Turn a verbal yes into a paid deposit with a dated slot hold and four scripts.',
			'who'       => 'Freelancers and solo service pros whose clients say yes, then go silent before the deposit lands.',
			'inside'    => [
				'Tracker spreadsheet that sets your slot hold expiry and flags the next message to send',
				'Four scripts from slot hold to graceful release, ready to copy and fill in',
				'Deposit policy builder with a terms line for your proposals and invoices',
				'The rules that make the expiry real, so clients take the date seriously',
				'Worked example rows so you can see a hold run from yes to paid',
			],
			'sample_label' => 'Script 1 from the pack, the slot hold you send the day they say yes.',
			'sample'    => '"Great, let\'s lock it in. I\'ve reserved your start slot through [Expiry]. A deposit of $[Deposit] confirms it and I block the calendar: [payment link]. If the deposit hasn\'t landed by [Expiry], I\'ll release the slot so I can offer it to the next project, no hard feelings either way."',
			'format'    => 'a PDF guide plus a tracker spreadsheet you can open in Google Sheets or Excel',
			'fulfillment' => 'Pay securely through Stripe and we email your PDF guide and tracker spreadsheet from quickfix@aesoftwaresolutions.com within 24 hours. Reply to that email if anything is missing.',
		],
	];

	return $products;
}

/**
 * The FAQ for one product. Three to four questions, built from the shared
 * fulfillment truth and the product's own fit and format. No invented
 * guarantee: refunds are handled by replying to the delivery email.
 *
 * @param array<string, mixed> $p Product data.
 * @return array<int, array{q: string, a: string}>
 */
function ae_digital_faq( $p ) {
	return [
		[
			'q' => 'How do I get my file?',
			'a' => isset( $p['fulfillment'] ) ? $p['fulfillment'] : 'After you pay through Stripe, we email your file from quickfix@aesoftwaresolutions.com within 24 hours. There is no account to create. If you do not see it, check your spam folder or reply to ask.',
		],
		[
			'q' => 'What format is the file?',
			'a' => 'You get ' . $p['format'] . '. If you cannot open it, reply to the delivery email and we will send another format.',
		],
		[
			'q' => 'Is this right for me?',
			'a' => $p['who'],
		],
		[
			'q' => 'What if I want a refund?',
			'a' => 'If something is not right, reply to the email that delivered your file and we will make it right. Refunds are handled there, by email.',
		],
	];
}

/**
 * Render a full product page body for one slug, reusing the Contractor Lead
 * System template classes. Call this from a thin page-<slug>.php wrapper
 * between get_header() and get_footer().
 *
 * @param string $slug Product slug from ae_digital_products().
 * @return void
 */
function ae_render_digital_product( $slug ) {
	$products = ae_digital_products();
	if ( ! isset( $products[ $slug ] ) ) {
		return;
	}
	$p        = $products[ $slug ];
	$groups   = ae_digital_groups();
	$buy_url  = ae_checkout_url( $slug );
	$hub_url  = home_url( '/products/' );
	$buy_text = 'Buy now for ' . $p['price'];
	$faq      = ae_digital_faq( $p );

	// Related: the other products in the same group.
	$related = [];
	foreach ( $products as $rslug => $rp ) {
		if ( $rslug !== $slug && $rp['group'] === $p['group'] ) {
			$related[ $rslug ] = $rp;
		}
	}
	?>

<section class="page-hero op-hero" aria-labelledby="dp-hero-title">
	<p class="page-hero__eyebrow"><?php echo esc_html( $p['name'] ); ?></p>
	<h1 class="page-hero__headline" id="dp-hero-title"><?php echo esc_html( $p['headline'] ); ?></h1>
	<p class="page-hero__subtitle"><?php echo esc_html( $p['subhead'] ); ?></p>
	<p class="v5-lead" data-reveal><strong><?php echo esc_html( $p['price'] ); ?> one time</strong></p>
	<div class="op-hero__actions" data-reveal>
		<a class="v5-button" href="<?php echo esc_url( $buy_url ); ?>"><?php echo esc_html( $buy_text ); ?></a>
		<a class="v5-link" href="<?php echo esc_url( $hub_url ); ?>">See all products &rarr;</a>
		<?php if ( ! empty( $p['tool'] ) ) : ?>
		<a class="v5-link" href="<?php echo esc_url( home_url( $p['tool']['url'] ) ); ?>"><?php echo esc_html( $p['tool']['label'] ); ?> &rarr;</a>
		<?php endif; ?>
	</div>
</section>

<!-- Who it is for -->
<section class="op-related ae-rule" aria-labelledby="dp-who-title">
	<p class="v5-label" data-reveal>Who it is for</p>
	<h2 class="op-related__title" id="dp-who-title" data-split>Made for you if this sounds familiar.</h2>
	<p class="op-related__text" data-reveal><?php echo esc_html( $p['who'] ); ?></p>
</section>

<!-- What is inside -->
<section class="v5-services" aria-labelledby="dp-inside-title">
	<header class="v5-section-head ae-rule">
		<h2 class="v5-section-title" id="dp-inside-title" data-split>What is inside</h2>
		<span class="v5-label" data-reveal><?php echo esc_html( $p['price'] ); ?> one time</span>
	</header>
	<ol class="v5-services__list">
		<?php foreach ( $p['inside'] as $i => $item ) : ?>
		<li class="v5-service ae-rule" data-reveal>
			<span class="v5-service__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
			<p class="v5-service__text"><?php echo esc_html( $item ); ?></p>
		</li>
		<?php endforeach; ?>
	</ol>
</section>

<!-- A sample -->
<section class="ae-pricing ae-terms ae-alt" aria-labelledby="dp-sample-title">
	<div class="ae-terms__inner">
		<p class="v5-label" data-reveal>A sample from the product</p>
		<h2 class="v5-section-title" id="dp-sample-title" data-reveal><?php echo esc_html( $p['sample_label'] ); ?></h2>
		<p class="ae-terms__text" data-reveal><?php echo esc_html( $p['sample'] ); ?></p>
		<p class="v5-label" data-reveal>This is a sample, not the full product.</p>
	</div>
</section>

<!-- Price and buy -->
<section class="ae-pricing" id="buy" aria-labelledby="dp-buy-title">
	<header class="v5-section-head">
		<p class="v5-label" data-reveal>One time, no subscription</p>
		<h2 class="v5-section-title" id="dp-buy-title" data-reveal>Get it now</h2>
	</header>
	<div class="ae-offers ae-offers--two">
		<article class="ae-offer ae-offer--featured" data-reveal>
			<span class="ae-offer__flag"><?php echo esc_html( $groups[ $p['group'] ] ); ?></span>
			<h3 class="ae-offer__name"><?php echo esc_html( $p['name'] ); ?></h3>
			<p class="ae-offer__price"><?php echo esc_html( $p['price'] ); ?></p>
			<p class="ae-offer__cadence">one time</p>
			<p class="ae-offer__pitch"><?php echo esc_html( $p['summary'] ); ?></p>
			<ul class="ae-offer__points">
				<?php foreach ( $p['inside'] as $pt ) : ?><li><?php echo esc_html( $pt ); ?></li><?php endforeach; ?>
			</ul>
			<a class="v5-button" href="<?php echo esc_url( $buy_url ); ?>"><?php echo esc_html( $buy_text ); ?></a>
		</article>
	</div>
</section>

<!-- Fulfillment and disclosure -->
<section class="ae-pricing ae-terms" aria-label="How delivery and reviews work">
	<div class="ae-terms__inner">
		<p class="v5-label" data-reveal>How you get it</p>
		<p class="ae-terms__text" data-reveal><?php echo esc_html( isset( $p['fulfillment'] ) ? $p['fulfillment'] : ae_digital_fulfillment() ); ?></p>
		<p class="v5-label" data-reveal>Made with AI</p>
		<p class="ae-terms__text" data-reveal><?php echo esc_html( ae_digital_disclosure() ); ?></p>
	</div>
</section>

<!-- FAQ: native details and summary, so it works without page specific scripts -->
<section class="op-faq ae-rule" aria-labelledby="dp-faq-title">
	<h2 class="v5-section-title" id="dp-faq-title" data-split>Questions</h2>
	<div class="ae-faq">
		<?php foreach ( $faq as $f ) : ?>
		<details class="ae-faq__item" data-reveal>
			<summary><?php echo esc_html( $f['q'] ); ?></summary>
			<p><?php echo esc_html( $f['a'] ); ?></p>
		</details>
		<?php endforeach; ?>
	</div>
</section>

<?php if ( ! empty( $related ) ) : ?>
<!-- Related products -->
<section class="op-related ae-rule" aria-labelledby="dp-related-title">
	<p class="v5-label" data-reveal>More like this</p>
	<h2 class="op-related__title" id="dp-related-title" data-split><?php echo esc_html( $groups[ $p['group'] ] ); ?></h2>
	<div class="op-hero__actions" data-reveal>
		<?php foreach ( $related as $rslug => $rp ) : ?>
		<a class="v5-link" href="<?php echo esc_url( home_url( '/' . $rslug . '/' ) ); ?>"><?php echo esc_html( $rp['name'] . ', ' . $rp['price'] ); ?> &rarr;</a>
		<?php endforeach; ?>
		<a class="v5-link" href="<?php echo esc_url( $hub_url ); ?>">See all products &rarr;</a>
	</div>
</section>
<?php endif; ?>

<script type="application/ld+json">
<?php
$ae_dp_graph = [
	[
		'@type'       => 'Product',
		'name'        => $p['name'],
		'description' => $p['subhead'],
		'url'         => get_permalink(),
		'brand'       => [ '@type' => 'Brand', 'name' => 'AE Software Solutions' ],
		'offers'      => [
			'@type'         => 'Offer',
			'price'         => $p['price_num'],
			'priceCurrency' => 'USD',
			'availability'  => 'https://schema.org/InStock',
			'url'           => get_permalink(),
		],
	],
	[
		'@type'      => 'FAQPage',
		'mainEntity' => array_map(
			function ( $f ) {
				return [
					'@type'          => 'Question',
					'name'           => $f['q'],
					'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $f['a'] ],
				];
			},
			$faq
		),
	],
];
echo wp_json_encode(
	[
		'@context' => 'https://schema.org',
		'@graph'   => $ae_dp_graph,
	],
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>

	<?php
}
