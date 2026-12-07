<?php
/**
 * Template Name: AI Answering Service vs Hiring a Receptionist
 *
 * Comparison landing page: AI Answering Service vs Hiring a Receptionist.
 * Copy is the approved draft (ai-answering-service-vs-hiring-a-receptionist.md, Dec 3 2026), with Smith.ai figures re-checked live Dec 3 2026.
 * Layout reuses existing theme classes only (page-hero, op-hero, ae-tos long form column and table,
 * op-related, ae-faq), styled by assets/refresh/ae-v5.css. No new classes, no page specific scripts.
 *
 * Title tag (set in the functions.php SEO map):
 * AI Answering Service vs Hiring a Receptionist
 *
 * Meta description (set in the functions.php SEO map):
 * A receptionist costs a median $38,010 a year before benefits. Front Desk answers every call for $99 a month. Here is the honest math.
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
	'name'        => 'AI Answering Service vs Hiring a Receptionist',
	'title'       => 'AI Answering Service vs Hiring a Receptionist',
	'description' => 'A receptionist costs a median $38,010 a year before benefits. Front Desk answers every call for $99 a month. Here is the honest math.',
	'headline'    => 'AI Answering Service vs Hiring a Receptionist',
	'intro'       => 'This is the comparison most small business owners actually face. Not AI versus another AI. AI versus a person at the front desk. Here is what each one costs and what each one does.',
];

// Hero buttons. The first is the solid button, the rest are text links.
$ae_hero_actions = [
	[ 'label' => 'Hear it answer: call ' . $ae_calls['demo_label'], 'url' => $ae_calls['demo_tel'] ],
	[ 'label' => 'Book a free discovery call', 'url' => $ae_book_url ],
	[ 'label' => 'See Front Desk pricing', 'url' => home_url( '/front-desk/#pricing' ) ],
];

// Body, in reading order. Each text is a list of [ text, url or null ] parts, so links need no markup in strings.
$ae_blocks = [
	[ 'type' => 'h2', 'text' => 'The math' ],
	[ 'type' => 'p', 'parts' => [ [ 'The US Bureau of Labor Statistics puts median pay for receptionists at $38,010 a year, $18.27 an hour, in May 2025. The middle half earn $33,960 to $45,130. That is $3,168 a month in salary alone, before payroll taxes, benefits, training, sick days, and vacation cover.', null ] ] ],
	[ 'type' => 'p', 'parts' => [ [ 'Front Desk is $99 a month for up to 60 calls, $179 for 150, $309 for 300. A full year of Front Desk at the top tier is $3,708. A year of a receptionist at median pay is $38,010 before anything else is added. The top Front Desk tier is under 10 percent of the salary alone.', null ] ] ],
	[ 'type' => 'h2', 'text' => 'The comparison' ],
	[ 'type' => 'table', 'rows' => [
		[ [], [ [ 'Front Desk', null ] ], [ [ 'A receptionist you hire', null ] ] ],
		[ [ [ 'Cost', null ] ], [ [ '$99 to $309 a month', null ] ], [ [ '$3,168 a month in salary at median pay, before taxes and benefits', null ] ] ],
		[ [ [ 'Hours covered', null ] ], [ [ 'Every call during business hours; ', null ], [ 'Always On', '/always-on-front-desk/' ], [ ' covers 24/7 for $250 a month', null ] ], [ [ 'About 40 hours a week, minus sick days, vacation, and lunch', null ] ] ],
		[ [ [ 'Sick days and vacation', null ] ], [ [ 'None. It answers every day.', null ] ], [ [ 'You cover the phones or they go unanswered', null ] ] ],
		[ [ [ 'Training', null ] ], [ [ 'We set it up with you in days', null ] ], [ [ 'Weeks of hiring and training, and you start over when they leave', null ] ] ],
		[ [ [ 'Consistency', null ] ], [ [ 'Same greeting, same questions, every call', null ] ], [ [ 'Depends on the day and the person', null ] ] ],
		[ [ [ 'Booking and messages', null ] ], [ [ 'Books appointments and sends a summary after every call', null ] ], [ [ 'Books and messages, if that is part of their job', null ] ] ],
		[ [ [ 'Cost when the phone is quiet', null ] ], [ [ 'Same flat monthly price', null ] ], [ [ 'Same salary, whether the phone rings or not', null ] ] ],
		[ [ [ 'In person greeting', null ] ], [ [ 'No. It is a voice on the phone.', null ] ], [ [ 'Yes. Someone is at the front desk.', null ] ] ],
	] ],
	[ 'type' => 'h2', 'text' => 'What a person does better' ],
	[ 'type' => 'p', 'parts' => [ [ 'Be honest about it. A receptionist greets walk ins, handles judgment calls, and does office work beyond the phone. If you need a person in the room, hire one. If the job is the phone, the AI wins on cost by a wide margin.', null ] ] ],
	[ 'type' => 'h2', 'text' => 'The middle option' ],
	[ 'type' => 'p', 'parts' => [ [ 'Many owners keep their team and let Front Desk cover the overflow: lunch, after hours, and the days someone is out. You pay $99 to $309 a month instead of a second salary.', null ] ] ],
];

$ae_faq = [
	[ 'q' => 'Will callers know it is AI?', 'a' => 'It sounds like a natural conversation, not a phone tree. Most callers just get helped. If someone asks for a person, it transfers them to you.' ],
	[ 'q' => 'What about complicated calls?', 'a' => 'Front Desk handles booking, questions, and messages. Anything it cannot handle, it transfers to you or takes a detailed message.' ],
	[ 'q' => 'Can it book into my calendar?', 'a' => 'Yes. We connect it when we set it up.' ],
	[ 'q' => 'How fast can it start?', 'a' => 'Days, not weeks. Setup is $75 one time, free for our first 3 founding customers with 30 days free.' ],
	[ 'q' => 'Do I still need anyone on the phones?', 'a' => 'No, unless you want a person in the office for walk ins and office work. Front Desk covers the phones on its own.' ],
	[ 'q' => 'What if my call volume grows?', 'a' => 'Move up a tier. $179 covers 150 calls, $309 covers 300, and extra calls are $45 per 50 after that.' ],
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
