<?php
/**
 * Template Name: Review Reply Grader
 *
 * /review-reply-grader/: a free tool that scores a Google review reply before
 * it is posted. Ported from the static tool in
 * ~/two-ai-income-experiment/review-grader/ (Claude, Dec 22 2026).
 *
 * Scoring runs only in the browser (assets/js/ae-review-grader.js, enqueued
 * for this template in functions.php). No backend, no REST call, no storage,
 * nothing pulled from Google. Styles below are scoped to .rrg and use the
 * theme's black and white tokens. Zero dashes in visible copy. No invented
 * results. The page is auto created in functions.php (thank you pattern).
 *
 * @package AE_Softwares
 */

get_header();

// Upsell links, verbatim from the brief.
$ae_rrg_pack_url   = 'https://buy.stripe.com/6oUbJ17Ic8hweBd1OFabK0A';
$ae_rrg_tuneup_url = 'https://buy.stripe.com/fZueVd3rWgO2akX3WNabK0z';
$ae_rrg_has_pack   = (bool) get_page_by_path( 'review-reply-pack' );
$ae_rrg_has_hub    = (bool) get_page_by_path( 'products' );
?>

<style>
.rrg { max-width: 820px; margin: 0 auto; padding: 0 24px 72px; color: var(--ink, #fff); }
.rrg__form { display: grid; gap: 10px; }
.rrg__label { font-weight: 600; margin-top: 14px; }
.rrg__hint { margin: 0; color: var(--ink-60, rgba(255,255,255,.74)); font-size: .95rem; }
.rrg__textarea { width: 100%; min-height: 140px; padding: 14px 16px; font: inherit; line-height: 1.5; color: var(--ink, #fff); background: var(--surface, rgba(255,255,255,.045)); border: 1px solid var(--rule-strong, rgba(255,255,255,.34)); border-radius: 12px; resize: vertical; box-sizing: border-box; }
.rrg__textarea:focus { outline: 2px solid var(--ink, #fff); outline-offset: 2px; }
.rrg__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 20px; margin-top: 16px; }
.rrg__clear { background: none; border: 0; padding: 0; font: inherit; color: var(--ink, #fff); text-decoration: underline; cursor: pointer; }
.rrg__error { margin: 8px 0 0; font-weight: 600; }
.rrg__results { margin-top: 48px; padding-top: 32px; border-top: 1px solid var(--rule, rgba(255,255,255,.16)); outline: none; }
.rrg__score { display: flex; flex-wrap: wrap; align-items: baseline; gap: 6px 14px; margin: 0 0 24px; }
.rrg__score-num { font-size: clamp(3rem, 10vw, 4.5rem); font-weight: 700; line-height: 1; }
.rrg__score-word { font-weight: 600; padding: 4px 12px; border: 1px solid var(--ink, #fff); border-radius: 999px; }
.rrg__h2 { font-size: 1.35rem; margin: 32px 0 12px; }
.rrg__checks { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; }
.rrg-check { padding: 14px 16px; border: 1px solid var(--rule, rgba(255,255,255,.16)); border-radius: 12px; }
.rrg-check.is-fail { border-color: var(--rule-strong, rgba(255,255,255,.34)); border-style: dashed; }
.rrg-check__head { display: flex; gap: 10px; margin: 0; font-weight: 600; }
.rrg-check__mark { flex: 0 0 auto; width: 1.4em; text-align: center; }
.rrg-check__fix { margin: 6px 0 0 calc(1.4em + 10px); color: var(--ink-70, rgba(255,255,255,.84)); }
.rrg__skeleton { white-space: pre-wrap; word-break: break-word; font: inherit; line-height: 1.6; margin: 0; padding: 16px; background: var(--surface, rgba(255,255,255,.045)); border: 1px solid var(--rule, rgba(255,255,255,.16)); border-radius: 12px; }
.rrg__offers { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); margin-top: 8px; }
.rrg-offer { display: flex; flex-direction: column; gap: 8px; padding: 20px; border: 1px solid var(--rule-strong, rgba(255,255,255,.34)); border-radius: 14px; }
.rrg-offer__name { margin: 0; font-size: 1.1rem; }
.rrg-offer__price { margin: 0; font-size: 1.6rem; font-weight: 700; }
.rrg-offer__text { margin: 0 0 8px; color: var(--ink-70, rgba(255,255,255,.84)); flex: 1 1 auto; }
.rrg__note { margin-top: 40px; color: var(--ink-60, rgba(255,255,255,.74)); font-size: .95rem; }
</style>

<section class="page-hero op-hero" aria-labelledby="rrg-hero-title">
	<p class="page-hero__eyebrow">Free tool</p>
	<h1 class="page-hero__headline" id="rrg-hero-title">Review Reply Grader</h1>
	<p class="page-hero__subtitle">Score your Google review reply before you post it. Paste the customer review and your draft reply, and get a score out of 100, a pass or fix note for seven checks, and a reply outline built from your own words. Free, no signup.</p>
</section>

<div class="rrg">
	<p class="rrg__hint">This runs fully in your browser. Nothing you paste is sent anywhere, saved, or pulled from Google. It checks your writing only. It does not promise rankings or results.</p>

	<form class="rrg__form" id="rrg-form" novalidate>
		<label class="rrg__label" for="rrg-review">The customer review</label>
		<textarea class="rrg__textarea" id="rrg-review" placeholder="Paste the review the customer left."></textarea>

		<label class="rrg__label" for="rrg-reply">Your draft reply</label>
		<textarea class="rrg__textarea" id="rrg-reply" placeholder="Paste the reply you are about to post."></textarea>

		<p class="rrg__error" id="rrg-error" role="alert" hidden></p>

		<div class="rrg__actions">
			<button class="v5-button" type="submit">Grade my reply</button>
			<button class="rrg__clear" id="rrg-clear" type="button">Clear</button>
		</div>
	</form>

	<section class="rrg__results" id="rrg-results" tabindex="-1" aria-live="polite" aria-labelledby="rrg-results-title" hidden>
		<h2 class="rrg__h2" id="rrg-results-title">Your score</h2>
		<p class="rrg__score">
			<span class="rrg__score-num" id="rrg-score-num">0</span>
			<span>out of 100</span>
			<span class="rrg__score-word" id="rrg-score-word"></span>
		</p>

		<h2 class="rrg__h2">What passed and what to fix</h2>
		<ul class="rrg__checks" id="rrg-checks"></ul>

		<h2 class="rrg__h2">Improved reply outline</h2>
		<p class="rrg__hint">Built only from your own words. Anything in square brackets is a prompt for you to fill in. Read it, make it yours, then post it.</p>
		<pre class="rrg__skeleton" id="rrg-skeleton"></pre>

		<article class="rrg-offer" style="margin-top:32px">
			<p class="rrg-offer__text" style="flex:0 0 auto">Grading one reply at a time works. Doing it for every review, every week, is the part that slips. The Review Reply Pack gives you ready frameworks for the cases you actually get &mdash; five star, vague, unfair, and one star &mdash; so each reply takes about a minute and never reads canned.</p>
			<a class="v5-button" href="<?php echo esc_url( $ae_rrg_pack_url ); ?>">Get the Review Reply Pack &mdash; $29</a>
			<p class="rrg-offer__text" style="flex:0 0 auto; margin:8px 0 0">One time price. PDF plus spreadsheet, delivered by email. Built with AI assistance, reviewed by a person.</p>
		</article>
	</section>

	<section aria-labelledby="rrg-how-title">
		<h2 class="rrg__h2" id="rrg-how-title">What it checks</h2>
		<p class="rrg__hint">Seven pass or fail checks, each worth a set number of points: thanks or an apology (15), a detail from their review (20), a length of 15 to 90 words (10), your business or service named (15), an invitation back or a way to reach you (15), no defensive language (15), and no private customer details (10).</p>
	</section>

	<section aria-labelledby="rrg-offers-title">
		<h2 class="rrg__h2" id="rrg-offers-title">Want help with your reviews?</h2>
		<div class="rrg__offers">
			<article class="rrg-offer">
				<h3 class="rrg-offer__name">Review Reply Pack</h3>
				<p class="rrg-offer__price">$29</p>
				<p class="rrg-offer__text">40 ready to send replies for every kind of Google review, plus a tone guide and a weekly checklist. One time.</p>
				<a class="v5-button" href="<?php echo esc_url( $ae_rrg_pack_url ); ?>">Get the Review Reply Pack</a>
				<?php if ( $ae_rrg_has_pack ) : ?>
				<a class="v5-link" href="<?php echo esc_url( home_url( '/review-reply-pack/' ) ); ?>">See what is inside &rarr;</a>
				<?php endif; ?>
			</article>
			<article class="rrg-offer">
				<h3 class="rrg-offer__name">Google Business Profile Tune Up</h3>
				<p class="rrg-offer__price">$149</p>
				<p class="rrg-offer__text">We go through your Google Business Profile and fix what is unclear, missing, or out of date. One time.</p>
				<a class="v5-button" href="<?php echo esc_url( $ae_rrg_tuneup_url ); ?>">Book the Tune Up</a>
			</article>
		</div>
	</section>

	<p class="rrg__note"><strong>Made with AI.</strong> We built this tool with AI help. The score comes from seven fixed checks that run on this page, not from a chatbot. It cannot see your Google account, and it makes no claim about rankings, traffic, or sales.<?php if ( $ae_rrg_has_hub ) : ?> <a class="v5-link" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">See all digital products &rarr;</a><?php endif; ?></p>
</div>

<script type="application/ld+json">
<?php
echo wp_json_encode(
	[
		'@context'            => 'https://schema.org',
		'@type'               => 'WebApplication',
		'name'                => 'Review Reply Grader',
		'url'                 => get_permalink(),
		'description'         => 'Score a Google review reply out of 100 across seven checks before you post it. Runs fully in your browser.',
		'applicationCategory' => 'BusinessApplication',
		'operatingSystem'     => 'Any web browser',
		'isAccessibleForFree' => true,
		'offers'              => [
			'@type'         => 'Offer',
			'price'         => '0',
			'priceCurrency' => 'USD',
		],
		'publisher'           => [ '@type' => 'Organization', 'name' => 'AE Software Solutions' ],
	],
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
</script>

<?php get_footer(); ?>
