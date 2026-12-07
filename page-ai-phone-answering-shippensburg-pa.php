<?php
/**
 * Template Name: AI Phone Answering Shippensburg PA
 *
 * Location landing page: Shippensburg, PA.
 * Copy comes from the local SEO audit (local-seo-audit-20261128.md, section 7.7.2).
 * Layout reuses existing theme classes only (page-hero, v5-services,
 * op-related, op-steps, ae-pricing, ae-offer, ae-terms, ae-faq), styled by
 * assets/refresh/ae-v5.css. No new classes, no gold, no page specific scripts.
 *
 * Title tag (set in the functions.php SEO map, batch 3 buyer words):
 * Phone Answering Service in Shippensburg, PA | AE Software Solutions
 *
 * Intended meta description (add to the functions.php SEO map at implementation):
 * Shippensburg businesses miss calls on the job. Our Front Desk answers in your business name, texts back missed calls and sends a summary. From $99 a month.
 *
 * Hero image slot: assets/img/services/ai-phone-answering-shippensburg-pa.jpg. It renders only once that file exists,
 * so the page never shows a broken image while the photo is being produced.
 *
 * Self contained: every string and price on this page lives in this file.
 *
 * @package AE_Softwares
 */

get_header();

$ae_book_url    = 'https://calendar.app.google/oWNCzxkmP43DBkhbA';
$ae_pricing_url = home_url( '/pricing/' );
$ae_slug        = 'ai-phone-answering-shippensburg-pa';
$ae_img_rel     = 'assets/img/services/' . $ae_slug . '.jpg';
$ae_has_img     = file_exists( get_theme_file_path( $ae_img_rel ) );

$ae_page = [
	'name'        => 'AI phone answering',
	'headline'    => 'We answer the phone for Shippensburg businesses while you are on the job.',
	'description' => 'We answer the phone for Shippensburg businesses while you are on the job, text back the calls you miss, and send a summary of every call. From $99 a month.',
	'price'       => 'Front Desk AI call handling from $99 a month',
	'city'        => 'Shippensburg',
	'state'       => 'PA',
];

// Hero buttons. The first is the solid button, the rest are text links.
$ae_hero_actions = [
	[ 'label' => 'Book a discovery call', 'url' => $ae_book_url ],
	[ 'label' => 'See full pricing', 'url' => home_url( '/pricing/' ) ],
	[ 'label' => 'Call (972) 944-0615', 'url' => 'tel:+19729440615' ],
];

$ae_includes = [
	[
		'title' => 'AI phone answering',
		'text' => 'We answer in your business name, take the caller details, and send you a summary. You call back with the full story, not a bare missed call notice.',
	],
	[
		'title' => 'AI receptionist and chat agents',
		'text' => 'Our AI receptionist books appointments and answers common questions, and our chat agents do the same on your website and social pages.',
	],
	[
		'title' => 'Business automation and AI integration',
		'text' => 'We map your business first, then automate the follow up that eats your evenings. Nothing gets built until we know what it saves you.',
	],
	[
		'title' => 'Online presence that matches',
		'text' => 'We keep your Google Business Profile and listings accurate, so the Shippensburg customers who find you see a business that answers.',
	],
];

$ae_why_title = 'About eleven miles up the valley, same day service.';
$ae_why_paras = [
		'Shippensburg is about 11 miles northeast of Chambersburg on US 11, with Interstate 81 just outside town, on the Franklin County and Cumberland County line in Pennsylvania. We serve Shippensburg from our Chambersburg base, same day by phone and video.',
		'You do not need to drive down for a meeting before we start. We map your business on a video call, set up Front Desk on your number, and you hear it answer before you decide.',
	];

// Local detail for this town only (Dec 1 audit item 9).
$ae_local_title = 'A college town on King Street, split between two counties.';
$ae_local_paras = [
	'Shippensburg was settled in 1730, which makes it the oldest community in Cumberland County, and the borough still sits on the line between Cumberland and Franklin counties. King Street, which is US 11, is the main street: shops selling antiques, vintage clothing, candy and used books, and the Shippensburg History Center in an 18th century house.',
	'Shippensburg University, part of Pennsylvania\'s State System of Higher Education, sits just north of the borough limits. The Cumberland Valley Rail Trail starts at Shippensburg Station, a few blocks from downtown, and runs about 13 miles to Newville. So the town keeps two calendars: the school year, with its students, parents and landlords, and the year round work of the farm valley around it.',
	'For a small business here the phone gets busy in bursts: move in week, graduation weekend, a burst pipe in a rental on a Saturday. A landlord, a pizza shop or a one truck contractor cannot catch every call in a rush. Front Desk answers during business hours in your business name and sends you a summary of each call, so a busy week does not cost you the calls that come with it.',
];

$ae_steps = [
	[
		'title' => 'We map your call flow',
		'text' => 'We build your call script, common questions, and routing rules around how your team handles inquiries today.',
	],
	[
		'title' => 'You keep your number',
		'text' => 'You keep the business number your customers already know and forward unanswered or busy lines to your Front Desk line.',
	],
	[
		'title' => 'Every call gets answered and summarized',
		'text' => 'Every call is answered, logged, and summarized so your team can return calls with full context.',
	],
];

$ae_cards = [
	[
		'name' => 'Up to 60 calls',
		'price' => '$99',
		'cadence' => 'per month · plus $75 one time setup',
		'pitch' => 'Front Desk for businesses with a steady, manageable call volume.',
		'points' => [],
		'featured' => false,
		'flag' => '',
		'cta' => 'https://calendar.app.google/oWNCzxkmP43DBkhbA',
	],
	[
		'name' => 'Up to 150 calls',
		'price' => '$179',
		'cadence' => 'per month · plus $75 one time setup',
		'pitch' => 'The same Front Desk with room for up to 150 calls a month.',
		'points' => [],
		'featured' => false,
		'flag' => '',
		'cta' => 'https://calendar.app.google/oWNCzxkmP43DBkhbA',
	],
	[
		'name' => 'Up to 300 calls',
		'price' => '$309',
		'cadence' => 'per month · plus $75 one time setup',
		'pitch' => 'The same Front Desk with room for up to 300 calls a month.',
		'points' => ['$45 per extra block of 50 calls over 300'],
		'featured' => false,
		'flag' => '',
		'cta' => 'https://calendar.app.google/oWNCzxkmP43DBkhbA',
	],
];

$ae_terms = 'Every plan keeps your existing phone number and has a $75 one time setup. If your calls go past 60 or 150 in a month, calls keep getting answered and you move to the next tier. Over 300 calls a month, we bill $45 per extra block of 50 calls.';

$ae_other_services = 'Front Desk is where most businesses start. When you are ready for more, we offer <a class="v5-link" href="/always-on-front-desk/">Always-On Front Desk</a> at $250 a month for round the clock cover, a <a class="v5-link" href="/missed-lead-audit/">Missed-Lead Audit</a> at $250 one time and credited in full if you go ahead, <a class="v5-link" href="/online-presence/">Online Presence Management</a> at $199 a month, <a class="v5-link" href="/total-presence/">Total Presence</a> at $199 a month, <a class="v5-link" href="/websites/">Websites</a> from $495, a <a class="v5-link" href="/launch-package/">Launch Package</a> at $595, and a <a class="v5-link" href="/business-starter-package/">Business Starter Package</a> at $50 a month.';

$ae_faq = [
	[
		'q' => 'Do we have to change our existing business phone number?',
		'a' => 'No. You keep the exact business number your customers already know and use call forwarding to send unanswered or busy lines to Front Desk.',
	],
	[
		'q' => 'What happens to calls after hours?',
		'a' => 'Front Desk answers during the workday. Always-On Front Desk covers nights, weekends, and holidays for $250 a month, so no call goes to voicemail at any hour.',
	],
	[
		'q' => 'Do you work with Shippensburg businesses if you are based in Chambersburg?',
		'a' => 'Yes. Shippensburg is about 11 miles northeast of us along US 11 and Interstate 81. We serve Shippensburg from our Chambersburg base, same day by phone and video, and you can hear our Front Desk answer at (972) 944-0615 before you decide.',
	],
];

// One or two cards sit best in the two column grid, and four cards read as two rows of two.
$ae_offer_grid = ( 3 === count( $ae_cards ) || count( $ae_cards ) > 4 ) ? 'ae-offers' : 'ae-offers ae-offers--two';
?>

<section class="page-hero op-hero" aria-labelledby="pp-hero-title">
	<p class="page-hero__eyebrow"><?php echo esc_html( $ae_page['name'] . ' in ' . $ae_page['city'] . ', ' . $ae_page['state'] ); ?></p>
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

<!-- What we do in this city -->
<section class="v5-services" aria-labelledby="pp-includes-title">
	<header class="v5-section-head ae-rule">
		<h2 class="v5-section-title" id="pp-includes-title" data-split>What we do in <?php echo esc_html( $ae_page['city'] ); ?></h2>
		<span class="v5-label" data-reveal>AI call management, reception, and automation</span>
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

<!-- Why this city works with us -->
<section class="op-related ae-rule" aria-labelledby="pp-why-title">
	<p class="v5-label" data-reveal>Why <?php echo esc_html( $ae_page['city'] ); ?></p>
	<h2 class="op-related__title" id="pp-why-title" data-split><?php echo esc_html( $ae_why_title ); ?></h2>
	<?php foreach ( $ae_why_paras as $para ) : ?>
	<p class="op-related__text" data-reveal><?php echo esc_html( $para ); ?></p>
	<?php endforeach; ?>
</section>

<!-- Local detail: written for this town only (Dec 1 audit item 9). Facts are
     sourced in the batch 3 report; nothing here is a client or a statistic of ours. -->
<section class="op-related ae-rule" aria-labelledby="pp-local-title">
	<p class="v5-label" data-reveal><?php echo esc_html( 'Doing business in ' . $ae_page['city'] ); ?></p>
	<h2 class="op-related__title" id="pp-local-title" data-split><?php echo esc_html( $ae_local_title ); ?></h2>
	<?php foreach ( $ae_local_paras as $para ) : ?>
	<p class="op-related__text" data-reveal><?php echo esc_html( $para ); ?></p>
	<?php endforeach; ?>
</section>

<!-- How it works -->
<section class="op-steps ae-rule" aria-labelledby="pp-steps-title">
	<h2 class="v5-section-title" id="pp-steps-title" data-split>How Front Desk works</h2>
	<ol class="op-steps__list">
		<?php foreach ( $ae_steps as $i => $step ) : ?>
		<li data-reveal><span class="v5-label"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><h3><?php echo esc_html( $step['title'] ); ?></h3><p><?php echo esc_html( $step['text'] ); ?></p></li>
		<?php endforeach; ?>
	</ol>
</section>

<!-- Pricing -->
<section class="ae-pricing" id="pricing" aria-labelledby="pp-pricing-title">
	<header class="v5-section-head">
		<p class="v5-label" data-reveal>Three call tiers</p>
		<h2 class="v5-section-title" id="pp-pricing-title" data-reveal><a class="v5-link" href="/front-desk/">Front Desk</a> pricing</h2>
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
			<a class="<?php echo $card['featured'] ? 'v5-button' : 'ae-offer__cta'; ?>" href="<?php echo esc_url( $card['cta'] ); ?>"><?php echo esc_html( 'Book a discovery call' ); ?></a>
		</article>
		<?php endforeach; ?>
	</div>
</section>

<section class="ae-pricing ae-terms ae-alt" aria-label="Terms">
	<div class="ae-terms__inner">
		<p class="v5-label" data-reveal>The terms, in plain English</p>
		<p class="ae-terms__text" data-reveal><?php echo esc_html( $ae_terms ); ?></p>
	</div>
</section>

<!-- More services -->
<section class="op-related ae-rule" aria-labelledby="pp-more-title">
	<p class="v5-label" data-reveal>More from AE</p>
	<h2 class="op-related__title" id="pp-more-title" data-split>Front Desk is the start, not the whole list.</h2>
	<p class="op-related__text" data-reveal><?php echo $ae_other_services; ?></p>
	<p class="op-related__text" data-reveal>See all the places we serve on our <a class="v5-link" href="/locations/">locations page</a>. Next nearest: <a class="v5-link" href="/ai-call-management-chambersburg-pa/">Chambersburg, PA</a>.</p>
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
$ae_graph = [];
$ae_graph[] = [
	'@type'        => 'ProfessionalService',
	'@id'          => home_url( '/#localbusiness' ),
	'name'         => 'AE Software Solutions LLC',
	'url'          => home_url( '/' ),
	'telephone'    => '+1-972-944-0615',
	'email'        => 'anthony@aesoftwaresolutions.com',
	'description'  => $ae_page['description'],
	'areaServed'   => [
		'@type' => 'City',
		'name'  => $ae_page['city'] . ', ' . $ae_page['state'],
	],
	'openingHours' => 'Mo-Fr 09:00-22:00',
	'priceRange'   => '$$',
	'sameAs'       => [
		'https://www.bbb.org/us/pa/chambersburg/profile/web-design/ae-software-solutions-llc-0241-236110758',
		'https://www.facebook.com/813603801839060',
		'https://www.instagram.com/aesoftwaresolutionsllc',
	],
	'hasOfferCatalog' => [
		'@type'           => 'OfferCatalog',
		'name'            => 'Services',
		'itemListElement' => [
			[
				'@type'       => 'Offer',
				'itemOffered' => [ '@type' => 'Service', 'name' => 'Front Desk', 'url' => home_url( '/front-desk/' ) ],
				'priceSpecification' => [ '@type' => 'UnitPriceSpecification', 'price' => 99, 'priceCurrency' => 'USD', 'unitText' => 'MONTH' ],
			],
			[
				'@type'       => 'Offer',
				'itemOffered' => [ '@type' => 'Service', 'name' => 'Always-On Front Desk', 'url' => home_url( '/always-on-front-desk/' ) ],
				'priceSpecification' => [ '@type' => 'UnitPriceSpecification', 'price' => 250, 'priceCurrency' => 'USD', 'unitText' => 'MONTH' ],
			],
			[
				'@type'       => 'Offer',
				'itemOffered' => [ '@type' => 'Service', 'name' => 'Missed-Lead Audit', 'url' => home_url( '/missed-lead-audit/' ) ],
				'price'       => 250,
				'priceCurrency' => 'USD',
			],
			[
				'@type'       => 'Offer',
				'itemOffered' => [ '@type' => 'Service', 'name' => 'Online Presence Management', 'url' => home_url( '/online-presence/' ) ],
				'priceSpecification' => [ '@type' => 'UnitPriceSpecification', 'price' => 199, 'priceCurrency' => 'USD', 'unitText' => 'MONTH' ],
			],
		],
	],
];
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
$ae_graph[] = [
	'@type'           => 'BreadcrumbList',
	'itemListElement' => [
		[ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ],
		[ '@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => home_url( '/locations/' ) ],
		[ '@type' => 'ListItem', 'position' => 3, 'name' => $ae_page['city'] . ', ' . $ae_page['state'], 'item' => get_permalink() ],
	],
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
