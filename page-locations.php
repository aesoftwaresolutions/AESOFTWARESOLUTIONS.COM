<?php
/**
 * Template Name: Locations
 *
 * Hub page: /locations/. Lists the 8 city landing pages, one line each.
 * Copy comes from the local SEO audit (local-seo-audit-20261128.md, section 7).
 * Layout reuses existing theme classes only (page-hero, v5-services,
 * op-related), styled by assets/refresh/ae-v5.css. No new classes, no gold,
 * no page specific scripts.
 *
 * Intended title tag (add to the functions.php SEO map at implementation):
 * Locations We Serve | AE Software Solutions
 *
 * Intended meta description (add to the functions.php SEO map at implementation):
 * AE Software Solutions is based in Chambersburg, PA and serves eight cities across Pennsylvania and Maryland by phone and video. Front Desk AI call handling from $99 a month.
 *
 * Self contained: every string and price on this page lives in this file.
 *
 * @package AE_Softwares
 */

get_header();

$ae_book_url    = 'https://calendar.app.google/oWNCzxkmP43DBkhbA';
$ae_pricing_url = home_url( '/pricing/' );

$ae_cities = [
	[
		'name' => 'Chambersburg, PA',
		'url' => '/ai-call-management-chambersburg-pa/',
		'line' => 'AI call management. We are based here, in the county seat of Franklin County.',
	],
	[
		'name' => 'Shippensburg, PA',
		'url' => '/ai-phone-answering-shippensburg-pa/',
		'line' => 'AI phone answering. About 14 miles north of Chambersburg on Interstate 81.',
	],
	[
		'name' => 'Gettysburg, PA',
		'url' => '/ai-receptionist-gettysburg-pa/',
		'line' => 'AI receptionist. About 25 miles east of Chambersburg on US 30.',
	],
	[
		'name' => 'Harrisburg, PA',
		'url' => '/ai-call-management-harrisburg-pa/',
		'line' => 'AI call management. About 52 miles northeast of Chambersburg, the state capital.',
	],
	[
		'name' => 'Hagerstown, MD',
		'url' => '/ai-phone-answering-hagerstown-md/',
		'line' => 'AI phone answering. About 33 miles south of Chambersburg on Interstate 81.',
	],
	[
		'name' => 'Gaithersburg, MD',
		'url' => '/ai-integration-gaithersburg-md/',
		'line' => 'AI integration. In Montgomery County, on the Interstate 270 corridor.',
	],
	[
		'name' => 'Rockville, MD',
		'url' => '/ai-integration-rockville-md/',
		'line' => 'AI integration. The county seat of Montgomery County, on the Interstate 270 corridor.',
	],
	[
		'name' => 'Bethesda, MD',
		'url' => '/business-automation-bethesda-md/',
		'line' => 'Business automation. In Montgomery County, just outside Washington, DC.',
	],
];
?>

<section class="page-hero op-hero" aria-labelledby="pp-hero-title">
	<p class="page-hero__eyebrow">Locations</p>
	<h1 class="page-hero__headline" id="pp-hero-title">Where we work.</h1>
	<p class="page-hero__subtitle">We are based in Chambersburg, Pennsylvania, and we serve eight cities across Pennsylvania and Maryland by phone and video. Front Desk AI call handling from $99 a month.</p>
	<div class="op-hero__actions" data-reveal>
		<a class="v5-button" href="<?php echo esc_url( $ae_book_url ); ?>">Book a discovery call</a>
		<a class="v5-link" href="<?php echo esc_url( $ae_pricing_url ); ?>">See full pricing &rarr;</a>
	</div>
</section>

<section class="v5-services" aria-labelledby="pp-list-title">
	<header class="v5-section-head ae-rule">
		<h2 class="v5-section-title" id="pp-list-title" data-split>Eight cities, one team.</h2>
		<span class="v5-label" data-reveal>By phone and video</span>
	</header>
	<ol class="v5-services__list">
		<?php foreach ( $ae_cities as $i => $c ) : ?>
		<li class="v5-service ae-rule" data-reveal>
			<span class="v5-service__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
			<h3 class="v5-service__title"><a class="v5-link" href="<?php echo esc_url( home_url( $c['url'] ) ); ?>"><?php echo esc_html( $c['name'] ); ?></a></h3>
			<p class="v5-service__text"><?php echo esc_html( $c['line'] ); ?></p>
		</li>
		<?php endforeach; ?>
	</ol>
</section>

<!-- Call to action -->
<section class="op-related ae-rule" aria-labelledby="pp-cta-title">
	<p class="v5-label" data-reveal>Next step</p>
	<h2 class="op-related__title" id="pp-cta-title" data-split>Hear it answer before you decide.</h2>
	<p class="op-related__text" data-reveal>Call (972) 944-0615 and hear our Front Desk answer in our name. Or book a free discovery call and we will map your business together.</p>
	<div class="op-hero__actions" data-reveal>
		<a class="v5-button" href="<?php echo esc_url( $ae_book_url ); ?>">Book a discovery call</a>
		<a class="v5-link" href="<?php echo esc_url( $ae_pricing_url ); ?>">View full pricing &rarr;</a>
		<a class="v5-link" href="tel:+19729440615">Call (972) 944-0615 &rarr;</a>
	</div>
</section>

<script type="application/ld+json">
<?php
$ae_items = [];
foreach ( $ae_cities as $i => $c ) {
	$ae_items[] = [
		'@type'    => 'ListItem',
		'position' => $i + 1,
		'name'     => $c['name'],
		'item'     => home_url( $c['url'] ),
	];
}
echo wp_json_encode(
	[
		'@context' => 'https://schema.org',
		'@graph'   => [
			[
				'@type'           => 'ItemList',
				'name'            => 'Locations we serve',
				'itemListElement' => $ae_items,
			],
			[
				'@type'           => 'BreadcrumbList',
				'itemListElement' => [
					[ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ],
					[ '@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => get_permalink() ],
				],
			],
		],
	],
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>

<?php get_footer(); ?>
