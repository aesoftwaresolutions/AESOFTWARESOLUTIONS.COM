<?php
/**
 * Template Name: Websites
 *
 * Product page: Websites.
 * Copy comes from the Stage 1 product page brief (product-pages-hydrogen-20261122.md),
 * reviewed in Stage 2. Layout reuses existing theme classes only (page-hero, v5-services,
 * op-related, op-steps, ae-pricing, ae-offer, ae-terms, ae-faq), styled by
 * assets/refresh/ae-v5.css. No new classes, no gold, no page specific scripts.
 *
 * Hero image slot: assets/img/services/websites.jpg. It renders only once that file exists,
 * so the page never shows a broken image while the photo is being produced.
 *
 * Self contained: every string and price on this page lives in this file.
 * Dec 22 2026: lineup and prices match the approved Dec 11 lineup in inc/offers.php.
 *
 * @package AE_Softwares
 */

get_header();

$ae_book_url    = 'https://calendar.app.google/oWNCzxkmP43DBkhbA';
$ae_pricing_url = home_url( '/pricing/' );
$ae_slug        = 'websites';
$ae_img_rel     = 'assets/img/services/' . $ae_slug . '.jpg';
$ae_has_img     = file_exists( get_theme_file_path( $ae_img_rel ) );

$ae_page = [
	'name'        => 'Websites',
	'headline'    => 'Websites built to bring in calls, book jobs, and support daily operations.',
	'description' => 'Websites for owner run home service businesses, from a clean Starter Site to a lead funnel or a custom platform.',
	'price'       => 'Starter Site from $495 · Business Site from $1,500 · Lead Funnel Site from $4,500 · Custom Platform quoted · Online Presence Management $199/mo after launch',
	'fits'        => 'Owner run home service businesses: plumbers, electricians, HVAC, roofers, landscapers, cleaners and other trades. It fits owners who are on the job all day and need a website that shows what they do, where they work, and makes it easy for customers to call or request a quote.',
	'terms'       => 'Website builds: 50% to start, 50% at launch. Prices shown are starting prices, and the final price depends on page count, forms, and integrations. Custom Platform is quoted after a scoping call. Online Presence Management is $199 a month after launch, month to month.',
	'cta_title'   => 'Ready to scope the right website for your business?',
	'cta_text'    => 'Book a discovery call with our team, or view our full pricing page to compare all packages.',
];

// Hero buttons. The first is the solid button, the rest are text links.
$ae_hero_actions = [
	[ 'label' => 'Book a discovery call', 'url' => $ae_book_url ],
	[ 'label' => 'See full pricing', 'url' => home_url( '/pricing/' ) ],
];

$ae_includes = [
	[
		'title' => 'Starter Site',
		'text' => 'A fast, professional site that explains what you do and makes it easy to call or book. 5 to 8 pages, mobile first, Google Business Profile set up and verified.',
	],
	[
		'title' => 'Business Site',
		'text' => 'For an established business that needs a page for every service and every town it works in, with page copy written for you and a quote request form.',
	],
	[
		'title' => 'Lead Funnel Site',
		'text' => 'Everything in Starter, built to capture leads and follow up with them automatically: online booking, lead forms routed to your CRM, and email and text follow up.',
	],
	[
		'title' => 'Custom Platform',
		'text' => 'Client portals, custom dashboards and integrations with the tools you already use. Scoped and quoted after a call.',
	],
	[
		'title' => 'Online Presence Management',
		'text' => 'After launch, we keep your Google Business Profile active and accurate every month: weekly posts, review reply drafts, and listings that match.',
	],
];

$ae_steps = [
	[
		'title' => 'Scope and structure',
		'text' => 'We review your services, the towns you work in, and how customers reach you, then map out the exact pages and forms required.',
	],
	[
		'title' => 'Design and build',
		'text' => 'We build your site in a clean, fast architecture tailored to how your customers search, read, and reach out.',
	],
	[
		'title' => 'Review and launch',
		'text' => 'You review every page with us before launch, and we verify forms, phone links, and live domain settings before handing over full access.',
	],
];

$ae_cards = [
	[
		'name'     => 'Starter Site',
		'price'    => 'from $495',
		'cadence'  => 'One time',
		'pitch'    => 'A fast, professional site that explains what you do and makes it easy to call or book.',
		'points'   => [  ],
		'featured' => false,
		'flag'     => '',
		'cta'      => [ 'label' => 'Book a discovery call', 'url' => $ae_book_url ],
	],
	[
		'name'     => 'Business Site',
		'price'    => 'from $1,500',
		'cadence'  => 'One time',
		'pitch'    => 'A page for every service and every town you work in, with page copy written for you.',
		'points'   => [  ],
		'featured' => false,
		'flag'     => '',
		'cta'      => [ 'label' => 'Book a discovery call', 'url' => $ae_book_url ],
	],
	[
		'name'     => 'Lead Funnel Site',
		'price'    => 'from $4,500',
		'cadence'  => 'One time',
		'pitch'    => 'Everything in Starter, built to capture leads and follow up with them automatically.',
		'points'   => [  ],
		'featured' => true,
		'flag'     => 'Recommended',
		'cta'      => [ 'label' => 'Book a discovery call', 'url' => $ae_book_url ],
	],
	[
		'name'     => 'Custom Platform',
		'price'    => 'Quoted',
		'cadence'  => 'After a scoping call',
		'pitch'    => 'Client portals, custom dashboards and integrations with the tools you already use.',
		'points'   => [  ],
		'featured' => false,
		'flag'     => '',
		'cta'      => [ 'label' => 'Book a discovery call', 'url' => $ae_book_url ],
	],
	[
		'name'     => 'Online Presence Management',
		'price'    => '$199',
		'cadence'  => 'Per month after launch',
		'pitch'    => 'We keep your Google Business Profile active and accurate, every month. Cancel anytime.',
		'points'   => [  ],
		'featured' => false,
		'flag'     => '',
		'cta'      => [ 'label' => 'Book a discovery call', 'url' => $ae_book_url ],
	],
];

$ae_faq = [
	[
		'q' => 'How do we know which website fits our business?',
		'a' => 'If you need a clean, trustworthy site that makes it easy to call you, Starter Site is the right fit. If you work in several towns and offer several services, Business Site gives each one its own page. If your main goal is turning website traffic into booked jobs with automatic follow up, Lead Funnel Site is built for that job. If you need client portals, custom dashboards, or connections to your existing software, Custom Platform covers it.',
	],
	[
		'q' => 'Who owns what you build?',
		'a' => 'When we build custom software for you, you own it, code included. Monthly plans are month to month, with no long contract.',
	],
	[
		'q' => 'What happens after launch?',
		'a' => 'You can add Online Presence Management for $199 a month. We keep your Google Business Profile active and accurate with weekly posts, a drafted reply to every new review, and listings that match across Google, Bing, Apple Maps, Yelp and Facebook. It is month to month.',
	],
	[
		'q' => 'Can we start with a smaller site and expand later?',
		'a' => 'Yes. Every site is structured cleanly so you can launch with what your business needs today and add service pages, booking, or lead follow up as you grow.',
	],
];

// One or two cards sit best in the two column grid, and four cards read as two rows of two.
$ae_offer_grid = ( 3 === count( $ae_cards ) || count( $ae_cards ) > 4 ) ? 'ae-offers' : 'ae-offers ae-offers--two';
?>

<section class="page-hero op-hero" aria-labelledby="pp-hero-title">
	<p class="page-hero__eyebrow"><?php echo esc_html( $ae_page['name'] ); ?></p>
	<h1 class="page-hero__headline" id="pp-hero-title"><?php echo esc_html( $ae_page['headline'] ); ?></h1>
	<p class="page-hero__subtitle"><?php echo esc_html( $ae_page['description'] ); ?></p>
	<p class="v5-lead" data-reveal><strong><?php echo esc_html( $ae_page['price'] ); ?></strong></p>
	<div class="op-hero__actions" data-reveal>
		<?php foreach ( $ae_hero_actions as $i => $a ) : ?>
			<a class="<?php echo 0 === $i ? 'v5-button' : 'v5-link'; ?>" href="<?php echo esc_url( $a['url'] ); ?>"><?php echo esc_html( $a['label'] ); ?><?php echo 0 === $i ? '' : ' &rarr;'; ?></a>
		<?php endforeach; ?>
	</div>
</section>

<?php if ( $ae_has_img ) : ?>
<div class="ae-wrap">
	<div class="ae-media v5-card__media">
		<img src="<?php echo esc_url( get_theme_file_uri( $ae_img_rel ) ); ?>" alt="" width="1600" height="1000" fetchpriority="high" decoding="async">
	</div>
</div>
<?php endif; ?>

<!-- What it includes -->
<section class="v5-services" aria-labelledby="pp-includes-title">
	<header class="v5-section-head ae-rule">
		<h2 class="v5-section-title" id="pp-includes-title" data-split>What it includes</h2>
		<span class="v5-label" data-reveal>Four builds, one monthly plan</span>
	</header>
	<ol class="v5-services__list">
		<?php foreach ( $ae_includes as $i => $item ) : ?>
		<li class="v5-service ae-rule" data-reveal>
			<span class="v5-service__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
			<h3 class="v5-service__title"><?php echo esc_html( $item['title'] ); ?></h3>
			<p class="v5-service__text"><?php echo esc_html( $item['text'] ); ?></p>
		</li>
		<?php endforeach; ?>
	</ol>
</section>

<!-- Who it fits -->
<section class="op-related ae-rule" aria-labelledby="pp-fits-title">
	<p class="v5-label" data-reveal>Who it fits</p>
	<h2 class="op-related__title" id="pp-fits-title" data-split>Built for teams like yours.</h2>
	<p class="op-related__text" data-reveal><?php echo esc_html( $ae_page['fits'] ); ?></p>
</section>

<!-- How it works -->
<section class="op-steps ae-rule" aria-labelledby="pp-steps-title">
	<h2 class="v5-section-title" id="pp-steps-title" data-split>How it works</h2>
	<ol class="op-steps__list">
		<?php foreach ( $ae_steps as $i => $step ) : ?>
		<li data-reveal><span class="v5-label"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><h3><?php echo esc_html( $step['title'] ); ?></h3><p><?php echo esc_html( $step['text'] ); ?></p></li>
		<?php endforeach; ?>
	</ol>
</section>

<!-- Pricing -->
<section class="ae-pricing" id="pricing" aria-labelledby="pp-pricing-title">
	<header class="v5-section-head">
		<p class="v5-label" data-reveal>Project pricing</p>
		<h2 class="v5-section-title" id="pp-pricing-title" data-reveal>Pricing</h2>
	</header>
	<div class="<?php echo esc_attr( $ae_offer_grid ); ?>">
		<?php foreach ( $ae_cards as $card ) : ?>
		<article class="ae-offer<?php echo $card['featured'] ? ' ae-offer--featured' : ''; ?>" data-reveal>
			<?php if ( $card['featured'] && '' !== $card['flag'] ) : ?><span class="ae-offer__flag"><?php echo esc_html( $card['flag'] ); ?></span><?php endif; ?>
			<h3 class="ae-offer__name"><?php echo esc_html( $card['name'] ); ?></h3>
			<p class="ae-offer__price"><?php echo esc_html( $card['price'] ); ?></p>
			<p class="ae-offer__cadence"><?php echo esc_html( $card['cadence'] ); ?></p>
			<p class="ae-offer__pitch"><?php echo esc_html( $card['pitch'] ); ?></p>
			<?php if ( ! empty( $card['points'] ) ) : ?>
			<ul class="ae-offer__points">
				<?php foreach ( $card['points'] as $pt ) : ?><li><?php echo esc_html( $pt ); ?></li><?php endforeach; ?>
			</ul>
			<?php endif; ?>
			<a class="<?php echo $card['featured'] ? 'v5-button' : 'ae-offer__cta'; ?>" href="<?php echo esc_url( $card['cta']['url'] ); ?>"><?php echo esc_html( $card['cta']['label'] ); ?></a>
		</article>
		<?php endforeach; ?>
	</div>
</section>

<section class="ae-pricing ae-terms ae-alt" aria-label="Terms">
	<div class="ae-terms__inner">
		<p class="v5-label" data-reveal>The terms, in plain English</p>
		<p class="ae-terms__text" data-reveal><?php echo esc_html( $ae_page['terms'] ); ?></p>
	</div>
</section>

<!-- FAQ: native details and summary, so it works without page specific scripts -->
<section class="op-faq ae-rule" aria-labelledby="pp-faq-title">
	<h2 class="v5-section-title" id="pp-faq-title" data-split>Questions</h2>
	<div class="ae-faq">
		<?php foreach ( $ae_faq as $f ) : ?>
		<details class="ae-faq__item" data-reveal>
			<summary><?php echo esc_html( $f['q'] ); ?></summary>
			<p><?php echo esc_html( $f['a'] ); ?></p>
		</details>
		<?php endforeach; ?>
	</div>
</section>

<!-- Call to action -->
<section class="op-related ae-rule" aria-labelledby="pp-cta-title">
	<p class="v5-label" data-reveal>Next step</p>
	<h2 class="op-related__title" id="pp-cta-title" data-split><?php echo esc_html( $ae_page['cta_title'] ); ?></h2>
	<p class="op-related__text" data-reveal><?php echo esc_html( $ae_page['cta_text'] ); ?></p>
	<div class="op-hero__actions" data-reveal>
		<a class="v5-button" href="<?php echo esc_url( $ae_book_url ); ?>">Book a discovery call</a>
		<a class="v5-link" href="<?php echo esc_url( $ae_pricing_url ); ?>">View full pricing &rarr;</a>
	</div>
</section>

<script type="application/ld+json">
<?php
$ae_graph = [];
// Service schema for this page is already printed by functions.php, so only the FAQ is added here.
$ae_graph[] = [
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		function ( $f ) {
			return [
				'@type'          => 'Question',
				'name'           => $f['q'],
				'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $f['a'] ],
			];
		},
		$ae_faq
	),
];
echo wp_json_encode(
	[
		'@context' => 'https://schema.org',
		'@graph'   => $ae_graph,
	],
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>

<?php get_footer(); ?>
