<?php
/**
 * Template Name: Front Desk vs Ruby
 *
 * Comparison landing page: Front Desk vs Ruby.
 * Copy is the approved draft (front-desk-vs-ruby.md, Dec 3 2026), with Smith.ai figures re-checked live Dec 3 2026.
 * Layout reuses existing theme classes only (page-hero, op-hero, ae-tos long form column and table,
 * op-related, ae-faq), styled by assets/refresh/ae-v5.css. No new classes, no page specific scripts.
 *
 * Title tag (set in the functions.php SEO map):
 * Front Desk vs Ruby: AI Answering vs Live Receptionists
 *
 * Meta description (set in the functions.php SEO map):
 * Front Desk answers every call for $99 a month. Ruby starts at $250 a month for 50 minutes. Compare price, coverage, and what each one does with your calls.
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
	'name'        => 'Front Desk vs Ruby',
	'title'       => 'Front Desk vs Ruby: AI Answering vs Live Receptionists',
	'description' => 'Front Desk answers every call for $99 a month. Ruby starts at $250 a month for 50 minutes. Compare price, coverage, and what each one does with your calls.',
	'headline'    => 'Front Desk vs Ruby',
	'intro'       => 'Ruby is a live virtual receptionist service. Real people answer your calls. Front Desk is our AI call answering service. It answers every call, books appointments, and takes messages. Both keep you from missing calls. They charge for it in very different ways, and the price gap is large. Here is the honest comparison.',
];

// Hero buttons. The first is the solid button, the rest are text links.
$ae_hero_actions = [
	[ 'label' => 'Hear it answer: call ' . $ae_calls['demo_label'], 'url' => $ae_calls['demo_tel'] ],
	[ 'label' => 'Book a free discovery call', 'url' => $ae_book_url ],
	[ 'label' => 'See Front Desk pricing', 'url' => home_url( '/front-desk/#pricing' ) ],
];

// Body, in reading order. Each text is a list of [ text, url or null ] parts, so links need no markup in strings.
$ae_blocks = [
	[ 'type' => 'h2', 'text' => 'The comparison' ],
	[ 'type' => 'table', 'rows' => [
		[ [], [ [ 'Front Desk (AE)', null ] ], [ [ 'Ruby', null ] ] ],
		[ [ [ 'How it answers', null ] ], [ [ 'AI, instantly', null ] ], [ [ 'Live receptionists', null ] ] ],
		[ [ [ 'How you pay', null ] ], [ [ 'Per call, flat monthly tiers', null ] ], [ [ 'Per minute, monthly minute bundles', null ] ] ],
		[ [ [ 'Starting price', null ] ], [ [ '$99 a month for up to 60 calls', null ] ], [ [ '$250 a month for 50 minutes', null ] ] ],
		[ [ [ 'Mid tier', null ] ], [ [ '$179 a month for up to 150 calls', null ] ], [ [ '$395 a month for 100 minutes', null ] ] ],
		[ [ [ 'High tier', null ] ], [ [ '$309 a month for up to 300 calls', null ] ], [ [ '$720 a month for 200 minutes', null ] ] ],
		[ [ [ 'Over that', null ] ], [ [ '$45 per extra 50 calls', null ] ], [ [ 'Billed per minute at your plan\'s overage rate', null ] ] ],
		[ [ [ 'Setup fee', null ] ], [ [ '$75 one time (free for our first 3 founding customers, plus 30 days free)', null ] ], [ [ 'None listed', null ] ] ],
		[ [ [ 'Contract', null ] ], [ [ 'Month to month', null ] ], [ [ 'Month to month, no long term contracts listed', null ] ] ],
		[ [ [ 'What happens on a call', null ] ], [ [ 'Answers, books, transfers to you, sends a summary', null ] ], [ [ 'Answers, takes messages, transfers, books', null ] ] ],
		[ [ [ 'After hours', null ] ], [ [ 'Always On Front Desk', '/always-on-front-desk/' ], [ ', $250 a month, covers nights and weekends', null ] ], [ [ 'Live receptionists, including after hours', null ] ] ],
	] ],
	[ 'type' => 'h2', 'text' => 'What 60 calls a month costs' ],
	[ 'type' => 'p', 'parts' => [ [ 'Ruby counts minutes, not calls. Ruby\'s own help center says a typical inbound call uses about 2 receptionist minutes, and every call rounds up to the next full minute.', null ] ] ],
	[ 'type' => 'ul', 'items' => [
			[ [ '60 calls is about 120 minutes. On Ruby that is the 200 minute plan at $720 a month. Front Desk covers the same 60 calls for $99 a month.', null ] ],
			[ [ '150 calls is about 300 minutes. On Ruby that is the 500 minute plan at $1,725 a month. Front Desk covers 150 calls for $179 a month.', null ] ],
		] ],
	[ 'type' => 'p', 'parts' => [ [ 'The math uses Ruby\'s own figure of about 2 minutes per call. Short calls cost less on Ruby. Long calls cost more.', null ] ] ],
	[ 'type' => 'h2', 'text' => 'Who should choose which' ],
	[ 'type' => 'ul', 'items' => [
			[ [ 'Choose Ruby if you want a human voice on every call, your calls are short, and your volume is low.', null ] ],
			[ [ 'Choose Front Desk if you want every call answered at a flat price, you want after hours covered without paying per minute, and you want booking and summaries included in the monthly price.', null ] ],
			[ [ 'An honest note: a person handles judgment calls and tricky conversations better than any AI. An AI answers instantly, never calls in sick, and costs the same whether it is your first call or your three hundredth.', null ] ],
		] ],
];

$ae_faq = [
	[ 'q' => 'Does Front Desk sound like a robot?', 'a' => 'No. It is a natural voice conversation. It introduces your business, helps the caller, books the appointment, and transfers the call to you when the caller asks for a person.' ],
	[ 'q' => 'What if a caller asks for a real person?', 'a' => 'Front Desk transfers the call to you or takes a message, whichever you prefer. Ruby does the same with a live receptionist.' ],
	[ 'q' => 'Does Ruby charge per call or per minute?', 'a' => 'Per minute. Every call rounds up to the next full minute, and overage is billed per minute at your plan\'s rate.' ],
	[ 'q' => 'Can I keep my business number?', 'a' => 'Yes. Both services work with your existing number by forwarding.' ],
	[ 'q' => 'Is there a contract?', 'a' => 'No. Front Desk is month to month. Ruby lists no long term contracts.' ],
	[ 'q' => 'What does the $75 setup cover?', 'a' => 'We configure your greeting, your call flows, your booking rules, and your transfer numbers, then we test it with you before it goes live.' ],
];

$ae_cta = [
	[ [ 'Hear Front Desk yourself. Call ', null ], [ '(972) 944-0615', 'tel:+19729440615' ], [ ' and ask it anything. Or book a free 30 minute discovery call.', null ] ],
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
