<?php
/**
 * Template Name: Pricing
 *
 * The full offer ladder. All prices and bullets come from inc/offers.php.
 * No price is typed in this template.
 *
 * @package AE_Softwares
 */

get_header();
$o = aesoftwares_offers();

// Dec 11 2026: the page sells one path only, audit, then Front Desk, then a
// website. Offers flagged 'hidden' in inc/offers.php stay in the data (and
// their pages stay live) but are left off this page.
$ae_visible = function ( $items ) {
	return array_values( array_filter( $items, function ( $item ) {
		return empty( $item['hidden'] );
	} ) );
};
foreach ( [ 'start', 'websites', 'monthly' ] as $ae_group ) {
	$o[ $ae_group ] = $ae_visible( $o[ $ae_group ] );
}

// AI call handling leads the page: the Front Desk tiers and Always-On get their
// own section first, and are left out of "Keep it working" below.
$ae_calls     = aesoftwares_calls();
$ae_call_ids  = [ 'front-desk', 'front-desk-150', 'front-desk-300', 'front-desk-always-on' ];
$ae_call_plans = [];
foreach ( $ae_call_ids as $ae_id ) {
	foreach ( $o['monthly'] as $item ) {
		if ( $item['id'] === $ae_id ) {
			$ae_call_plans[] = $item;
		}
	}
}
$ae_monthly_rest = array_values( array_filter( $o['monthly'], function ( $item ) use ( $ae_call_ids ) {
	return ! in_array( $item['id'], $ae_call_ids, true );
} ) );

// Comparison strip (Dec 22 2026): Front Desk vs Always-On vs Contractor Lead System,
// each linking to its own page. Prices are read from inc/offers.php, never typed here.
$ae_by_id = [];
foreach ( $ae_call_plans as $item ) {
	$ae_by_id[ $item['id'] ] = $item;
}
$ae_money   = function ( $item ) {
	return '$' . number_format( (float) $item['amount'] );
};
$ae_compare = [];
if ( isset( $ae_by_id['front-desk'], $ae_by_id['front-desk-150'], $ae_by_id['front-desk-300'] ) ) {
	$ae_fd_setup  = trim( str_replace( 'per month ·', '', $ae_by_id['front-desk']['cadence'] ) ); // "plus one time $75 setup"
	$ae_compare[] = [
		'name'    => $ae_by_id['front-desk']['name'],
		'price'   => $ae_money( $ae_by_id['front-desk'] ),
		'cadence' => 'per month for up to 60 calls · ' . $ae_money( $ae_by_id['front-desk-150'] ) . ' for up to 150 · ' . $ae_money( $ae_by_id['front-desk-300'] ) . ' for up to 300 · ' . $ae_fd_setup,
		'pitch'   => $ae_by_id['front-desk']['pitch'],
		'cta'     => [ 'See Front Desk', home_url( '/front-desk/' ) ],
	];
}
if ( isset( $ae_by_id['front-desk-always-on'] ) ) {
	$ae_compare[] = [
		'name'    => $ae_by_id['front-desk-always-on']['name'],
		'price'   => $ae_money( $ae_by_id['front-desk-always-on'] ),
		'cadence' => $ae_by_id['front-desk-always-on']['cadence'],
		'pitch'   => $ae_by_id['front-desk-always-on']['pitch'],
		'cta'     => [ 'See Always-On Front Desk', home_url( '/always-on-front-desk/' ) ],
	];
}
if ( ! empty( $o['lead_system'] ) ) {
	$ae_compare[] = [
		'name'    => $o['lead_system']['name'],
		'price'   => $ae_money( $o['lead_system'] ),
		'cadence' => 'to start, ' . $o['lead_system']['cadence'],
		'pitch'   => $o['lead_system']['pitch'],
		'cta'     => [ 'See the Contractor Lead System', home_url( '/contractor-lead-system/' ) ],
	];
}

/**
 * Popup attributes for a card button. Cards whose button goes to the contact page open
 * the glass card popup instead (assets/js/ae-popup.js), with the matching service ticked.
 * Cards that go to Stripe or an anchor are left alone. The href stays, so the button
 * still works as a link without JavaScript.
 */
function aesoftwares_popup_attrs( $item ) {
	$url = isset( $item['cta'][1] ) ? (string) $item['cta'][1] : '';
	if ( false === strpos( $url, '/contact/' ) ) {
		return '';
	}
	$services = [
		'starter-site' => 'starter-site',
		'lead-funnel'  => 'lead-funnel',
		'custom'       => 'custom',
		'business-site' => 'business-site',
		'launch'       => 'starter-site,online-presence',
		'online-presence'    => 'online-presence',
		'total-presence'     => 'online-presence',
		'branded-templates'  => 'custom',
	];
	$out = ' data-ae-popup';
	if ( ! empty( $item['id'] ) && isset( $services[ $item['id'] ] ) ) {
		$out .= ' data-ae-service="' . esc_attr( $services[ $item['id'] ] ) . '"';
	}
	if ( ! empty( $item['name'] ) ) {
		$out .= ' data-ae-plan="' . esc_attr( $item['name'] ) . '"';
	}
	return $out;
}

/**
 * One offer card. Order: name, price, cadence, pitch, points, guarantee, button.
 * The featured card gets a 2px ink border and the white "Recommended" flag.
 */
function aesoftwares_offer_card( $item, $extra_class = '' ) {
	$featured = ! empty( $item['featured'] );
	?>
	<article class="ae-offer<?php echo $featured ? ' ae-offer--featured' : ''; ?> <?php echo esc_attr( $extra_class ); ?>" id="<?php echo esc_attr( $item['id'] ); ?>" data-reveal>
		<?php if ( $featured ) : ?><span class="ae-offer__flag">Recommended</span><?php endif; ?>
		<h3 class="ae-offer__name"><?php echo esc_html( $item['name'] ); ?></h3>
		<p class="ae-offer__price">
			<?php if ( ! empty( $item['was'] ) ) : ?><s><?php echo esc_html( $item['was'] ); ?></s><?php endif; ?>
			<?php echo esc_html( $item['price'] ); ?>
		</p>
		<p class="ae-offer__cadence"><?php echo esc_html( $item['cadence'] ); ?></p>
		<p class="ae-offer__pitch"><?php echo esc_html( $item['pitch'] ); ?></p>
		<?php if ( ! empty( $item['points'] ) ) : ?>
		<ul class="ae-offer__points">
			<?php foreach ( $item['points'] as $pt ) : ?><li><?php echo esc_html( $pt ); ?></li><?php endforeach; ?>
		</ul>
		<?php endif; ?>
		<?php if ( ! empty( $item['guarantee'] ) ) : ?>
			<p class="ae-offer__guarantee">60 day guarantee</p>
		<?php endif; ?>
		<a class="<?php echo $featured ? 'v5-button' : 'ae-offer__cta'; ?>" href="<?php echo esc_url( $item['cta'][1] ); ?>"<?php echo aesoftwares_popup_attrs( $item ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $item['cta'][0] ); ?></a>
	</article>
	<?php
}

/**
 * One inline call to action under a pricing group.
 */
function aesoftwares_pricing_cta_row() {
	?>
	<p class="ae-cta-row" data-reveal>
		<span>Not sure which one fits?</span>
		<a class="v5-textlink" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Tell us about the project &rarr;</a>
	</p>
	<?php
}
?>

<section class="page-hero pricing-hero">
	<p class="page-hero__eyebrow">Pricing</p>
	<h1 class="page-hero__headline">Clear prices. No surprises.</h1>
	<p class="page-hero__subtitle">Three steps, in order: find where your calls and leads leak, answer every call with Front Desk from $99 a month, then give customers a website that makes it easy to reach you.</p>
</section>

<!-- The four steps of the ladder: a sticky jump bar (the active step is marked while you scroll) -->
<nav class="ae-jump" aria-label="Pricing sections">
	<div class="ae-jump__inner">
		<a class="ae-jump__step" href="#start">1 Find the leaks</a>
		<a class="ae-jump__step" href="#calls">2 Answer every call</a>
		<a class="ae-jump__step" href="#websites">3 Get found</a>
		<a class="ae-jump__step" href="#lead-system">For contractors</a>
	</div>
</nav>

<?php if ( ! empty( $ae_compare ) ) : ?>
<!-- Comparison strip: the three call plans side by side, each linking to its page -->
<section class="ae-pricing ae-alt" id="compare" aria-labelledby="pr-compare">
	<header class="v5-section-head">
		<p class="v5-label" data-reveal>At a glance</p>
		<h2 class="v5-section-title" id="pr-compare" data-reveal>Compare the call plans</h2>
	</header>
	<div class="ae-offers">
		<?php foreach ( $ae_compare as $item ) : ?>
		<article class="ae-offer" data-reveal>
			<h3 class="ae-offer__name"><?php echo esc_html( $item['name'] ); ?></h3>
			<p class="ae-offer__price"><?php echo esc_html( $item['price'] ); ?></p>
			<p class="ae-offer__cadence"><?php echo esc_html( $item['cadence'] ); ?></p>
			<p class="ae-offer__pitch"><?php echo esc_html( $item['pitch'] ); ?></p>
			<a class="ae-offer__cta" href="<?php echo esc_url( $item['cta'][1] ); ?>"><?php echo esc_html( $item['cta'][0] ); ?></a>
		</article>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<section class="ae-pricing" id="start" aria-labelledby="pr-start">
	<header class="v5-section-head">
		<p class="v5-label" data-reveal>Step 1 &middot; find the leaks first</p>
		<h2 class="v5-section-title" id="pr-start" data-reveal>Start here</h2>
	</header>
	<div class="ae-offers ae-offers--two">
		<?php foreach ( $o['start'] as $item ) { aesoftwares_offer_card( $item ); } ?>
	</div>
	<?php aesoftwares_pricing_cta_row(); ?>
</section>

<section class="ae-pricing" id="calls" aria-labelledby="pr-calls">
	<header class="v5-section-head">
		<p class="v5-label" data-reveal>Step 2 &middot; monthly, keep your number</p>
		<h2 class="v5-section-title" id="pr-calls" data-reveal>AI call handling</h2>
	</header>
	<div class="ae-offers ae-offers--two">
		<?php foreach ( $ae_call_plans as $item ) { aesoftwares_offer_card( $item ); } ?>
	</div>
	<?php if ( ! empty( $o['addons'] ) ) : ?>
		<p class="v5-label" data-reveal>Optional add-on</p>
		<div class="ae-offers ae-offers--two">
			<?php foreach ( $o['addons'] as $item ) { aesoftwares_offer_card( $item ); } ?>
		</div>
	<?php endif; ?>
	<p class="ae-guarantee" data-reveal><strong>Our guarantee.</strong> <?php echo esc_html( $o['guarantee'] ); ?></p>
	<p class="ae-cta-row" data-reveal>
		<span>Hear it before you buy.</span>
		<a class="v5-textlink" href="<?php echo esc_url( $ae_calls['demo_tel'] ); ?>">Call our AI front desk: <?php echo esc_html( $ae_calls['demo_label'] ); ?> &rarr;</a>
	</p>
</section>

<section class="ae-pricing" id="websites" aria-labelledby="pr-web">
	<header class="v5-section-head">
		<p class="v5-label" data-reveal>Step 3 &middot; one time</p>
		<h2 class="v5-section-title" id="pr-web" data-reveal>Websites</h2>
		<a class="v5-link v5-label" href="<?php echo esc_url( home_url( '/websites/' ) ); ?>" data-reveal>&rarr; See website examples</a>
	</header>
	<div class="ae-offers ae-offers--two">
		<?php foreach ( $o['websites'] as $item ) { aesoftwares_offer_card( $item ); } ?>
	</div>
	<?php aesoftwares_pricing_cta_row(); ?>
</section>

<section class="ae-pricing" id="monthly" aria-labelledby="pr-monthly">
	<header class="v5-section-head">
		<p class="v5-label" data-reveal>After launch &middot; monthly, cancel anytime</p>
		<h2 class="v5-section-title" id="pr-monthly" data-reveal>Keep it found on Google</h2>
	</header>
	<div class="ae-offers ae-offers--two">
		<?php foreach ( $ae_monthly_rest as $item ) { aesoftwares_offer_card( $item ); } ?>
	</div>
	<?php aesoftwares_pricing_cta_row(); ?>
</section>

<section class="ae-pricing ae-launch ae-alt" id="lead-system" aria-labelledby="pr-launch">
	<?php $b = $o['lead_system']; ?>
	<div class="ae-launch__inner">
		<div class="ae-launch__copy">
			<p class="v5-label" data-reveal>Trades and home services</p>
			<h2 class="ae-launch__title" id="pr-launch" data-reveal><?php echo esc_html( $b['name'] ); ?></h2>
			<p class="ae-launch__pitch" data-reveal><?php echo esc_html( $b['pitch'] ); ?></p>
		</div>
		<div class="ae-launch__deal" data-reveal>
			<p class="ae-offer__price"><?php echo esc_html( $b['price'] ); ?></p>
			<p class="ae-offer__cadence"><?php echo esc_html( $b['cadence'] ); ?></p>
			<ul class="ae-offer__points">
				<?php foreach ( $b['points'] as $pt ) : ?><li><?php echo esc_html( $pt ); ?></li><?php endforeach; ?>
			</ul>
			<a class="v5-button" href="<?php echo esc_url( $b['cta'][1] ); ?>"><?php echo esc_html( $b['cta'][0] ); ?></a>
		</div>
	</div>
</section>

<!-- Terms: a two column paper-2 band -->
<section class="ae-pricing ae-terms ae-alt" aria-label="Terms">
	<div class="ae-terms__inner">
		<p class="v5-label" data-reveal>The small print, in plain English</p>
		<p class="ae-terms__text" data-reveal><?php echo esc_html( $o['terms'] ); ?></p>
	</div>
</section>

<ae-cta></ae-cta>

<?php get_footer(); ?>
