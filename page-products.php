<?php
/**
 * Template Name: Digital Products
 *
 * The /products/ hub. Two groups of digital products, each card linking to its
 * own product page. Copy comes from inc/digital-products.php and uses the site
 * "we" voice with zero dashes. Reuses the Contractor Lead System template
 * classes. JSON-LD is an ItemList of the products.
 *
 * @package AE_Softwares
 */

get_header();

$ae_products = ae_digital_products();
$ae_groups   = ae_digital_groups();
?>

<section class="page-hero op-hero" aria-labelledby="dph-hero-title">
	<p class="page-hero__eyebrow">Digital products</p>
	<h1 class="page-hero__headline" id="dph-hero-title">Small products that fix one thing fast.</h1>
	<p class="page-hero__subtitle">One time products for local owners, freelancers, and small teams. Each one does a single job well, from answering Google reviews to turning a verbal yes into a paid deposit. Pick what you need and use it the same week.</p>
</section>

<?php foreach ( $ae_groups as $gkey => $glabel ) : ?>
<section class="ae-pricing<?php echo 'pricing' === $gkey ? ' ae-alt' : ''; ?>" id="<?php echo esc_attr( $gkey ); ?>" aria-labelledby="dph-<?php echo esc_attr( $gkey ); ?>-title">
	<header class="v5-section-head">
		<p class="v5-label" data-reveal><?php echo 'security' === $gkey ? 'One time, instant download' : 'One time, emailed to you'; ?></p>
		<h2 class="v5-section-title" id="dph-<?php echo esc_attr( $gkey ); ?>-title" data-reveal><?php echo esc_html( $glabel ); ?></h2>
	</header>
	<div class="ae-offers">
		<?php
		foreach ( $ae_products as $slug => $p ) :
			if ( $p['group'] !== $gkey ) {
				continue;
			}
			?>
		<article class="ae-offer" data-reveal>
			<h3 class="ae-offer__name"><?php echo esc_html( $p['name'] ); ?></h3>
			<p class="ae-offer__price"><?php echo esc_html( $p['price'] ); ?></p>
			<p class="ae-offer__cadence">one time</p>
			<p class="ae-offer__pitch"><?php echo esc_html( $p['summary'] ); ?></p>
			<a class="ae-offer__cta" href="<?php echo esc_url( home_url( '/' . $slug . '/' ) ); ?>">See details</a>
		</article>
		<?php endforeach; ?>
	</div>
</section>
<?php endforeach; ?>

<!-- Free tool (Dec 22 2026) -->
<section class="op-related ae-rule" aria-labelledby="dph-tool-title">
	<p class="v5-label" data-reveal>Free tool</p>
	<h2 class="op-related__title" id="dph-tool-title" data-split>Check a review reply before you post it.</h2>
	<p class="op-related__text" data-reveal>Paste a Google review and your draft reply, and the Review Reply Grader scores it out of 100 with a fix for each check. Free, no signup, and it runs fully in your browser.</p>
	<div class="op-hero__actions" data-reveal>
		<a class="v5-button" href="<?php echo esc_url( home_url( '/review-reply-grader/' ) ); ?>">Try the Review Reply Grader</a>
	</div>
</section>

<!-- Agent Ready Storefront Fix (Dec 25 2026) -->
<?php if ( defined( 'AE_AGENT_READY_LIVE' ) && AE_AGENT_READY_LIVE ) : ?>
<section class="op-related ae-rule" aria-labelledby="dph-ar-title">
	<p class="v5-label" data-reveal>Done for you, $249 one time</p>
	<h2 class="op-related__title" id="dph-ar-title" data-split>Make your store readable to AI shopping assistants.</h2>
	<p class="op-related__text" data-reveal>We deliver a paste ready pack of valid structured data, an llms.txt file, and a product and pricing feed in 48 hours. Start with the free Agent Readiness Checker to score your page, then order the fix. No ranking or traffic is promised.</p>
	<div class="op-hero__actions" data-reveal>
		<a class="v5-button" href="<?php echo esc_url( home_url( '/agent-ready/' ) ); ?>">See the Agent Ready fix</a>
		<a class="v5-link" href="<?php echo esc_url( home_url( '/agent-ready-checker/' ) ); ?>">Run the free checker &rarr;</a>
	</div>
</section>
<?php endif; ?>

<!-- Do it yourself or done for you (Dec 22 2026) -->
<section class="op-related ae-rule" aria-labelledby="dph-dfy-title">
	<p class="v5-label" data-reveal>Do it yourself, or have it done for you</p>
	<h2 class="op-related__title" id="dph-dfy-title" data-split>Rather we handle it for you?</h2>
	<p class="op-related__text" data-reveal>These products are for owners who want to do it themselves. If you would rather we set it up and run it, Front Desk answers your calls in your business name from $99 a month, and we build websites from $495.</p>
	<div class="op-hero__actions" data-reveal>
		<a class="v5-button" href="<?php echo esc_url( home_url( '/front-desk/' ) ); ?>">See Front Desk</a>
		<a class="v5-link" href="<?php echo esc_url( home_url( '/websites/' ) ); ?>">See websites &rarr;</a>
	</div>
</section>

<!-- Fulfillment and disclosure -->
<section class="ae-pricing ae-terms" aria-label="How delivery and reviews work">
	<div class="ae-terms__inner">
		<p class="v5-label" data-reveal>How you get it</p>
		<p class="ae-terms__text" data-reveal><?php echo esc_html( ae_digital_fulfillment() ); ?></p>
		<p class="v5-label" data-reveal>Made with AI</p>
		<p class="ae-terms__text" data-reveal><?php echo esc_html( ae_digital_disclosure() ); ?></p>
	</div>
</section>

<script type="application/ld+json">
<?php
$ae_list = [];
$ae_pos  = 1;
foreach ( $ae_products as $slug => $p ) {
	$ae_list[] = [
		'@type'    => 'ListItem',
		'position' => $ae_pos++,
		'url'      => home_url( '/' . $slug . '/' ),
		'name'     => $p['name'],
	];
}
echo wp_json_encode(
	[
		'@context'        => 'https://schema.org',
		'@type'           => 'ItemList',
		'name'            => 'Digital products',
		'itemListElement' => $ae_list,
	],
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>

<?php get_footer(); ?>
