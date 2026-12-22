<?php
/**
 * Template Name: Contractor Lead System
 *
 * Product page: Contractor Lead System (Dec 11 2026). A one industry bundle of
 * two existing products, Starter Site and Front Desk, at their existing prices
 * added together. No new discount. Layout matches the other product pages and
 * reuses existing theme classes only.
 *
 * Hero image slot: assets/img/services/contractor-lead-system.jpg. It renders
 * only once that file exists.
 *
 * @package AE_Softwares
 */

get_header();

$ae_book_url    = 'https://calendar.app.google/oWNCzxkmP43DBkhbA';
$ae_pricing_url = home_url( '/pricing/' );
$ae_calls       = aesoftwares_calls();
$ae_slug        = 'contractor-lead-system';
$ae_img_rel     = 'assets/img/services/' . $ae_slug . '.jpg';
$ae_has_img     = file_exists( get_theme_file_path( $ae_img_rel ) );

$ae_page = [
	'name'        => 'Contractor Lead System',
	'headline'    => 'Get the call, and answer it, even when you are on a roof.',
	'description' => 'A website that makes it easy for customers to call you, and an AI front desk that answers in your business name when you cannot pick up. Built for trades and home service businesses.',
	'price'       => '$570 to start, then $99 a month',
	'fits'        => 'Plumbers, electricians, HVAC, roofers, landscapers, cleaners and other trades who lose jobs to voicemail, and who need a simple website that shows what they do and where they work.',
	'terms'       => 'The Contractor Lead System is two of our standard products sold together at their normal prices: the Starter Site at $495 one time, and Front Desk at $99 a month plus a one time $75 setup. Website builds are 50% to start and 50% at launch. Front Desk bills at signup and is month to month, so you can cancel it any time and keep your website. You own your website, domain and data. If you bought a Missed-Lead Audit first, the full $250 is credited.',
	'cta_title'   => 'Stop losing jobs to voicemail.',
	'cta_text'    => 'Book a discovery call and we will walk through your calls, your area and your site. Or call our demo line first and hear Front Desk answer.',
];

$ae_hero_actions = [
	[ 'label' => 'Book a discovery call', 'url' => $ae_book_url ],
	[ 'label' => 'Live AI demo line: ' . $ae_calls['demo_label'], 'url' => $ae_calls['demo_tel'] ],
];

$ae_includes = [
	[
		'title' => 'A Starter Site',
		'text'  => '5 to 8 custom pages that show your services and the towns you work in, with click to call on every page.',
	],
	[
		'title' => 'Google Business Profile',
		'text'  => 'Your profile set up and verified, so you show up on Google Maps when people nearby search for your trade.',
	],
	[
		'title' => 'Front Desk on your business number',
		'text'  => 'AI answers your calls in your business name, up to 60 calls a month, and you keep your number.',
	],
	[
		'title' => 'Missed call text back',
		'text'  => 'Anyone who hangs up gets a text right away, so they do not move on to the next contractor.',
	],
	[
		'title' => 'A summary of every call',
		'text'  => 'Who called, what they need and how to reach them, with a recording, in your client dashboard.',
	],
	[
		'title' => 'Booking link sent for you',
		'text'  => 'Callers who want an estimate get your booking link automatically.',
	],
];

$ae_steps = [
	[
		'title' => 'Discovery call',
		'text'  => 'We learn your services, your area and how you handle calls today, and agree the pages for your site.',
	],
	[
		'title' => 'Front Desk goes live first',
		'text'  => 'We set up Front Desk on your existing number so calls are covered while your site is being built.',
	],
	[
		'title' => 'Website launch',
		'text'  => 'You review every page with us, we connect your Google profile, and your site goes live with click to call.',
	],
];

$ae_cards = [
	[
		'name'     => 'Contractor Lead System',
		'price'    => '$570',
		'cadence'  => 'to start, then $99 a month',
		'pitch'    => 'Starter Site plus Front Desk, at their normal prices.',
		'points'   => [
			'Starter Site, $495 one time',
			'Google Business Profile setup included',
			'Front Desk, up to 60 calls a month, $99 a month',
			'Front Desk setup, $75 one time',
			'Busier phones: Front Desk tiers for 150 and 300 calls on the pricing page',
		],
		'featured' => true,
		'flag'     => 'For trades',
		'cta'      => [ 'label' => 'Book a discovery call', 'url' => $ae_book_url ],
	],
];

$ae_faq = [
	[
		'q' => 'Do I have to change my phone number?',
		'a' => 'No. Front Desk works with the business number you already have. Customers keep calling the same number.',
	],
	[
		'q' => 'Is there a discount for buying both?',
		'a' => 'No. You pay the same prices as buying the Starter Site and Front Desk on their own. The benefit is that both are set up together, so your website, Google profile and phone all send customers to the same place.',
	],
	[
		'q' => 'Can I cancel Front Desk later?',
		'a' => 'Yes. Front Desk is month to month. If you cancel, you keep your website, your domain and your Google profile.',
	],
	[
		'q' => 'I already have a website. Can I just get Front Desk?',
		'a' => 'Yes. Front Desk is sold on its own from $99 a month. See the Front Desk page or the pricing page.',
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
		<span class="v5-label" data-reveal>Website, Google and phone</span>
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
		<p class="v5-label" data-reveal>Normal prices, set up together</p>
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
$ae_service = [
	'@type'       => 'Service',
	'name'        => $ae_page['name'],
	'serviceType' => $ae_page['name'],
	'description' => $ae_page['description'],
	'url'         => get_permalink(),
	'provider'    => [ '@id' => home_url( '/#localbusiness' ) ],
];
if ( function_exists( 'aesoftwares_service_area' ) ) {
	$ae_service['areaServed'] = aesoftwares_service_area();
}
$ae_graph[] = $ae_service;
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
