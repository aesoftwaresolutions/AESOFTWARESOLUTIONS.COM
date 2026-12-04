<?php
/**
 * Template Name: Front Desk vs Smith.ai
 *
 * Comparison landing page: Front Desk vs Smith.ai.
 * Copy is the approved draft (front-desk-vs-smith-ai.md, Dec 3 2026), with Smith.ai figures re-checked live Dec 3 2026.
 * Layout reuses existing theme classes only (page-hero, op-hero, ae-tos long form column and table,
 * op-related, ae-faq), styled by assets/refresh/ae-v5.css. No new classes, no page specific scripts.
 *
 * Title tag (set in the functions.php SEO map):
 * Front Desk vs Smith.ai: AI Answering Compared
 *
 * Meta description (set in the functions.php SEO map):
 * Smith.ai's AI receptionist starts at $50 a month for 25 calls, or $150 for 75. Front Desk starts at $99 for 60. Compare price per call, features, and the fine print.
 *
 * Self contained: every string and price on this page lives in this file.
 * Hours: generic "business hours" wording only. No clock times anywhere on this page.
 *
 * @package AE_Softwares
 */

get_header();

$ae_book_url  = 'https://calendar.app.google/oWNCzxkmP43DBkhbA';
$ae_calls     = aesoftwares_calls(); // live demo line (inc/offers.php)
$ae_audit_url = ae_checkout_url( 'missed-lead-audit' ); // the $250 Missed Lead Audit buy link

$ae_page = [
	'name'        => 'Front Desk vs Smith.ai',
	'title'       => 'Front Desk vs Smith.ai: AI Answering Compared',
	'description' => 'Smith.ai\'s AI receptionist starts at $50 a month for 25 calls, or $150 for 75. Front Desk starts at $99 for 60. Compare price per call, features, and the fine print.',
	'headline'    => 'Front Desk vs Smith.ai',
	'intro'       => 'Smith.ai sells two products. One is an AI receptionist. The other is human virtual receptionists. Front Desk is one product: AI call answering, priced by the call. This page compares the AI plans head to head, then the human plans, so you can see where the money goes.',
];

// Hero buttons. The first is the solid button, the rest are text links.
$ae_hero_actions = [
	[ 'label' => 'Hear it answer: call ' . $ae_calls['demo_label'], 'url' => $ae_calls['demo_tel'] ],
	[ 'label' => 'Book a free discovery call', 'url' => $ae_book_url ],
	[ 'label' => 'See Front Desk pricing', 'url' => home_url( '/front-desk/#pricing' ) ],
];

// Body, in reading order. Each text is a list of [ text, url or null ] parts, so links need no markup in strings.
$ae_blocks = [
	[ 'type' => 'h2', 'text' => 'The AI plans' ],
	[ 'type' => 'table', 'rows' => [
		[ [], [ [ 'Front Desk (AE)', null ] ], [ [ 'Smith.ai AI Receptionist', null ] ] ],
		[ [ [ 'Starting price', null ] ], [ [ '$99 a month for up to 60 calls', null ] ], [ [ '$150 a month for 75 calls (Basic plan: $50 for 25 calls)', null ] ] ],
		[ [ [ 'Mid tier', null ] ], [ [ '$179 a month for up to 150 calls', null ] ], [ [ '$270 a month for 150 calls', null ] ] ],
		[ [ [ 'High tier', null ] ], [ [ '$309 a month for up to 300 calls', null ] ], [ [ '$500 a month for 300 calls', null ] ] ],
		[ [ [ 'Cost per call at each tier', null ] ], [ [ '$1.65, $1.19, $1.03', null ] ], [ [ '$2.00, $1.80, $1.67', null ] ] ],
		[ [ [ 'Extra calls', null ] ], [ [ '$45 per extra 50 calls ($0.90 a call)', null ] ], [ [ '$2.50, $2.30, $2.17 a call depending on plan', null ] ] ],
		[ [ [ 'Setup fee', null ] ], [ [ '$75 one time (free for first 3 founding customers, plus 30 days free)', null ] ], [ [ 'No setup fee listed; self serve setup on Pro, full service setup on Custom', null ] ] ],
		[ [ [ 'Coverage', null ] ], [ [ 'Business hours, with ', null ], [ 'Always On', '/always-on-front-desk/' ], [ ' at $250 a month for 24/7', null ] ], [ [ '24/7 call handling listed on every plan', null ] ] ],
		[ [ [ 'Recording, transcription, summaries', null ] ], [ [ 'Call summaries included; recording on', null ] ], [ [ 'Recording, transcription, summaries, lead qualification, routing listed on every plan, including Basic', null ] ] ],
		[ [ [ 'Integrations', null ] ], [ [ 'Booking and transfer to your numbers', null ] ], [ [ 'Native integrations including Clio and Zapier', null ] ] ],
	] ],
	[ 'type' => 'h2', 'text' => 'What the same volume costs' ],
	[ 'type' => 'ul', 'items' => [
			[ [ 'At 60 calls: Front Desk is $99. On Smith.ai AI, the Basic plan is $50 for 25 calls, then $3.00 a call, so 60 calls would run $155. Pro at $150 for 75 is the better fit. So 60 calls costs $150 on Smith.ai AI and $99 on Front Desk.', null ] ],
			[ [ 'At 150 calls: $179 on Front Desk, $270 on Smith.ai AI.', null ] ],
			[ [ 'At 300 calls: $309 on Front Desk, $500 on Smith.ai AI.', null ] ],
			[ [ 'Per call, Front Desk runs $1.03 to $1.65 at these volumes. Smith.ai AI runs $1.67 to $2.00.', null ] ],
		] ],
	[ 'type' => 'h2', 'text' => 'The human plans' ],
	[ 'type' => 'p', 'parts' => [ [ 'Front Desk has no human tier. If you want a person on every call, here is the comparison.', null ] ] ],
	[ 'type' => 'table', 'rows' => [
		[ [ [ 'Smith.ai Virtual Receptionists', null ] ], [ [ 'Price', null ] ] ],
		[ [ [ 'Starter', null ] ], [ [ '$300 a month for 30 calls ($10.00 a call), overage $11.50 a call', null ] ] ],
		[ [ [ 'Basic', null ] ], [ [ '$810 a month for 90 calls ($9.00 a call), overage $10.50 a call', null ] ] ],
		[ [ [ 'Pro', null ] ], [ [ '$2,100 a month for 300 calls ($7.00 a call), overage $8.50 a call', null ] ] ],
	] ],
	[ 'type' => 'p', 'parts' => [ [ 'Our answer for people who want a human touch is transfer: Front Desk hands the caller to you the moment they ask for a person.', null ] ] ],
	[ 'type' => 'h2', 'text' => 'Who should choose which' ],
	[ 'type' => 'ul', 'items' => [
			[ [ 'Choose Smith.ai AI if you want a $50 plan to test with, or you need Clio or Zapier integrations today.', null ] ],
			[ [ 'Choose Front Desk if you want the lowest price per call at real volume, a local team that sets it up with you, and a demo you can call right now.', null ] ],
			[ [ 'Choose Smith.ai human plans if every call must reach a person and your budget starts at $300 a month for 30 calls.', null ] ],
		] ],
];

$ae_faq = [
	[ 'q' => 'Does Smith.ai have a free plan?', 'a' => 'Not any more. The entry AI plan, Basic, is $50 for 25 calls a month, then $3.00 a call after that, with a 30 day money back guarantee. It is a low cost way to test before you commit.' ],
	[ 'q' => 'What is Front Desk\'s free option?', 'a' => 'Call the demo at (240) 317-7677 and try it yourself. Our first 3 founding customers also get free setup and 30 days free.' ],
	[ 'q' => 'Does Front Desk integrate with my calendar?', 'a' => 'It books appointments into your calendar. Tell us which calendar you use when we set it up.' ],
	[ 'q' => 'Does Smith.ai work with law firms?', 'a' => 'Yes, it is built with law firms in mind, including Clio. Front Desk works for any small business that lives by the phone: trades, home services, clinics, shops.' ],
	[ 'q' => 'What happens when a caller asks for a person?', 'a' => 'Front Desk transfers the call to you. Smith.ai AI can transfer to your team or to its human agents depending on the plan.' ],
	[ 'q' => 'Are there contracts?', 'a' => 'Front Desk is month to month. Smith.ai lists month to month terms with a 30 day money back guarantee on some plans.' ],
];

$ae_cta = [
	[ [ 'Hear Front Desk yourself. Call ', null ], [ '(240) 317-7677', 'tel:+12403177677' ], [ ' and ask it anything. Or book a free 30 minute discovery call.', null ] ],
	[ [ 'Not sure how many calls you are missing? The $250 ', null ], [ 'Missed Lead Audit', '/missed-lead-audit/' ], [ ' shows you, and it credits toward your first month.', null ] ],
];

// Related pages (the internal links listed in the draft).
$ae_related = [
	[ 'label' => 'Front Desk', 'url' => home_url( '/front-desk/' ) ],
	[ 'label' => 'Always On Front Desk', 'url' => home_url( '/always-on-front-desk/' ) ],
	[ 'label' => 'Missed Lead Audit', 'url' => home_url( '/missed-lead-audit/' ) ],
	[ 'label' => 'AI call answering in Chambersburg', 'url' => home_url( '/ai-call-management-chambersburg-pa/' ) ],
	[ 'label' => 'Book a discovery call', 'url' => home_url( '/book-a-call/' ) ],
];

// Renders [ text, url|null ] parts. Links are escaped; text is escaped.
$ae_rich = function ( $parts ) {
	foreach ( $parts as $p ) {
		if ( ! empty( $p[1] ) ) {
			echo '<a class="v5-link" href="' . esc_url( $p[1] ) . '">' . esc_html( $p[0] ) . '</a>';
		} else {
			echo esc_html( $p[0] );
		}
	}
};
?>

<section class="page-hero op-hero" aria-labelledby="cmp-hero-title">
	<p class="page-hero__eyebrow">Comparison</p>
	<h1 class="page-hero__headline" id="cmp-hero-title"><?php echo esc_html( $ae_page['headline'] ); ?></h1>
	<p class="page-hero__subtitle"><?php echo esc_html( $ae_page['intro'] ); ?></p>
	<div class="op-hero__actions" data-reveal>
		<?php foreach ( $ae_hero_actions as $i => $a ) : ?>
			<a class="<?php echo 0 === $i ? 'v5-button' : 'v5-link'; ?>" href="<?php echo esc_url( $a['url'] ); ?>"><?php echo esc_html( $a['label'] ); ?><?php echo 0 === $i ? '' : ' &rarr;'; ?></a>
		<?php endforeach; ?>
	</div>
</section>

<!-- The comparison, as a long form column -->
<article class="ae-tos" aria-label="<?php echo esc_attr( $ae_page['headline'] ); ?>">
	<div class="ae-tos__inner">
		<?php
		$ae_last_h = '';
		foreach ( $ae_blocks as $n => $b ) :
			if ( 'h2' === $b['type'] ) :
				$ae_last_h = 'cmp-h-' . $n;
				?>
		<h2 id="<?php echo esc_attr( $ae_last_h ); ?>"><?php echo esc_html( $b['text'] ); ?></h2>
			<?php elseif ( 'p' === $b['type'] ) : ?>
		<p><?php $ae_rich( $b['parts'] ); ?></p>
			<?php elseif ( 'ul' === $b['type'] ) : ?>
		<ul>
				<?php foreach ( $b['items'] as $item ) : ?>
			<li><?php $ae_rich( $item ); ?></li>
				<?php endforeach; ?>
		</ul>
			<?php elseif ( 'table' === $b['type'] ) : ?>
		<table class="ae-tos__table" aria-labelledby="<?php echo esc_attr( $ae_last_h ); ?>">
			<thead>
				<tr>
					<?php foreach ( $b['rows'][0] as $ci => $cell ) : ?>
						<?php if ( empty( $cell ) ) : ?>
					<td></td>
						<?php else : ?>
					<th scope="col"><?php $ae_rich( $cell ); ?></th>
						<?php endif; ?>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( array_slice( $b['rows'], 1 ) as $row ) : ?>
				<tr>
					<?php foreach ( $row as $ci => $cell ) : ?>
						<?php if ( 0 === $ci ) : ?>
					<th scope="row"><?php $ae_rich( $cell ); ?></th>
						<?php else : ?>
					<td><?php $ae_rich( $cell ); ?></td>
						<?php endif; ?>
					<?php endforeach; ?>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
</article>

<!-- FAQ: native details and summary, so it works without page specific scripts -->
<section class="op-faq ae-rule" aria-labelledby="cmp-faq-title">
	<h2 class="v5-section-title" id="cmp-faq-title" data-split>Questions</h2>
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
<section class="op-related ae-rule" aria-labelledby="cmp-cta-title">
	<p class="v5-label" data-reveal>Next step</p>
	<h2 class="op-related__title" id="cmp-cta-title" data-split>Hear Front Desk yourself.</h2>
	<?php foreach ( $ae_cta as $parts ) : ?>
	<p class="op-related__text" data-reveal><?php $ae_rich( $parts ); ?></p>
	<?php endforeach; ?>
	<div class="op-hero__actions" data-reveal>
		<a class="v5-button" href="<?php echo esc_url( $ae_calls['demo_tel'] ); ?>">Call <?php echo esc_html( $ae_calls['demo_label'] ); ?></a>
		<a class="v5-link" href="<?php echo esc_url( $ae_book_url ); ?>">Book a free 30 minute discovery call &rarr;</a>
		<a class="v5-link" href="<?php echo esc_url( $ae_audit_url ); ?>">Get the $250 Missed Lead Audit &rarr;</a>
	</div>
</section>

<!-- Related pages -->
<section class="op-related ae-rule" aria-labelledby="cmp-more-title">
	<p class="v5-label" data-reveal>More from AE</p>
	<h2 class="op-related__title" id="cmp-more-title" data-split>Keep reading.</h2>
	<ul class="op-related__text" data-reveal>
		<?php foreach ( $ae_related as $r ) : ?>
		<li><a class="v5-link" href="<?php echo esc_url( $r['url'] ); ?>"><?php echo esc_html( $r['label'] ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</section>

<script type="application/ld+json">
<?php
$ae_graph = [];
$ae_graph[] = [
	'@type'       => 'WebPage',
	'@id'         => get_permalink() . '#webpage',
	'url'         => get_permalink(),
	'name'        => $ae_page['title'],
	'description' => $ae_page['description'],
	'about'       => [ '@id' => home_url( '/#localbusiness' ) ],
	'breadcrumb'  => [ '@id' => get_permalink() . '#breadcrumb' ],
];
$ae_graph[] = [
	'@type'      => 'FAQPage',
	'@id'        => get_permalink() . '#faq',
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
	'@id'             => get_permalink() . '#breadcrumb',
	'itemListElement' => [
		[ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ],
		[ '@type' => 'ListItem', 'position' => 2, 'name' => 'Front Desk', 'item' => home_url( '/front-desk/' ) ],
		[ '@type' => 'ListItem', 'position' => 3, 'name' => $ae_page['name'], 'item' => get_permalink() ],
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
