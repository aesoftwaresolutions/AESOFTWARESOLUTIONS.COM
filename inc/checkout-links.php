<?php
/**
 * Checkout links: the one place every "Start now" / "Buy" button gets its URL.
 *
 * Each product has a Stripe Payment Link (buy.stripe.com/...).
 *
 * Every product now has a Stripe link (Stripe account acct_1TOO79Epan91NQaR,
 * checked Nov 23 2026: each link's recurring price and one time setup fee
 * match the prices on the site).
 * To change a price, make a new Payment Link in Stripe and paste it here.
 *
 * Prices and terms live on the pages and in Stripe, never here.
 *
 * @package AE_Softwares
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Product slug => checkout targets.
 *
 * @return array<string, array{stripe: string}>
 */
function ae_checkout_links() {
	return [
		// Calls.
		'front-desk'                   => [ 'stripe' => 'https://buy.stripe.com/fZu8wP8Mg0P4eBd8d3abK0q' ],
		'always-on-front-desk'         => [ 'stripe' => 'https://buy.stripe.com/6oUeVd9QkapEct52SJabK01' ],
		// Front Desk tiers: the $75 setup is in the Stripe link's first payment.
		'front-desk-150'               => [ 'stripe' => 'https://buy.stripe.com/cNiaEX7IceFUct53WNabK0t' ],
		'front-desk-300'               => [ 'stripe' => 'https://buy.stripe.com/aFa28r6E82Xc78LbpfabK0u' ],
		// 10DLC SMS Registration (optional add-on for Front Desk / Always-On /
		// Social Front Desk). $50 setup + $15/mo; first payment $65, then $15/mo.
		// FOR EXISTING FRONT DESK CUSTOMERS ONLY. The public pricing page does
		// not link to this one; existing customers get it via their dashboard.
		'10dlc-sms-registration'       => [ 'stripe' => 'https://buy.stripe.com/bJedR99QkdBQ8cPfFvabK0w' ],
		// 10DLC SMS Registration, STANDALONE (texting only, no Front Desk plan).
		// $50 setup + $25/mo; first payment $75, then $25/mo. This is the link
		// the public pricing page sells.
		'10dlc-sms-registration-standalone' => [ 'stripe' => 'https://buy.stripe.com/aFa6oH4w08hw3WzfFvabK0x' ],
		// Social media for businesses.
		'online-presence-management'   => [ 'stripe' => 'https://buy.stripe.com/5kQcN50fK55keBdgJzabK0r' ],
		'total-presence'               => [ 'stripe' => 'https://buy.stripe.com/3cI5kD2nScxMakXfFvabK0s' ],
		'social-front-desk'            => [ 'stripe' => 'https://buy.stripe.com/7sYbJ1d2w2XcakXfFvabK0h' ],
		'social-management'            => [ 'stripe' => 'https://buy.stripe.com/7sY14n9QkapE2Sv2SJabK0b' ],
		'social-management-growth'     => [ 'stripe' => 'https://buy.stripe.com/3cIfZh3rWcxMakXalbabK0i' ],
		'social-management-scale'      => [ 'stripe' => 'https://buy.stripe.com/8x2fZhaUoapEdx9gJzabK0j' ],
		// Social media for creators.
		'creator-launch'               => [ 'stripe' => 'https://buy.stripe.com/eVq28r4w0gO2gJlctjabK0k' ],
		'creator-growth'               => [ 'stripe' => 'https://buy.stripe.com/6oUaEX5A48hwct578ZabK0l' ],
		'creator-authority'            => [ 'stripe' => 'https://buy.stripe.com/7sY28r9QkdBQ2Sv2SJabK0m' ],
		// One time and small subscriptions.
		'business-starter-package'     => [ 'stripe' => 'https://buy.stripe.com/dRm14n3rW7dseBd1OFabK0v' ],
		'missed-lead-audit'            => [ 'stripe' => 'https://buy.stripe.com/00wbJ15A4dBQgJl8d3abK03' ],
		'ai-setup-guides-subscription' => [ 'stripe' => 'https://buy.stripe.com/5kQ5kDbYs7dsfFheBrabK0a' ],
			// Digital products (Dec 20 2026). One time files emailed after payment.
			// Rendered by inc/digital-products.php; sold on /products/ and each
			// product page, never in the top nav or inc/products.php.
			'review-reply-pack'            => [ 'stripe' => 'https://buy.stripe.com/6oUbJ17Ic8hweBd1OFabK0A' ],
			'gbp-weekly-post-kit'          => [ 'stripe' => 'https://buy.stripe.com/8x2dR95A4dBQct52SJabK0B' ],
			'local-seo-self-audit-scorecard' => [ 'stripe' => 'https://buy.stripe.com/00w6oH6E869o78L64VabK0C' ],
			'objection-decoder'            => [ 'stripe' => 'https://buy.stripe.com/dRm5kDbYseFU64HdxnabK0D' ],
			'churn-clock'                  => [ 'stripe' => 'https://buy.stripe.com/eVq3cvbYs8hw50DbpfabK0E' ],
			'pricing-nerve'                => [ 'stripe' => 'https://buy.stripe.com/5kQfZh1jOfJY9gTalbabK0F' ],
			'deposit-bridge'               => [ 'stripe' => 'https://buy.stripe.com/cNi7sL1jO55kct5gJzabK0G' ],
			// Security products (Jan 2 2027). One time downloads; each Stripe
			// link redirects after payment to its download page at
			// /<slug>-download/. Set prices: suspicious-call-kit 4,
			// lockdown-checklist 9, wordpress-hardening-checker 9,
			// port-protection-kit 4, backup-verification-tracker 9,
			// small-business-security-setup-kit 9.
			'suspicious-call-kit'          => [ 'stripe' => 'https://buy.stripe.com/28E8wP9QkeFU9gT3WNabK0I' ],
			'lockdown-checklist'           => [ 'stripe' => 'https://buy.stripe.com/4gM00j0fKbtIeBd0KBabK0J' ],
			'wordpress-hardening-checker'  => [ 'stripe' => 'https://buy.stripe.com/3cIaEX9Qk0P4fFhalbabK0K' ],
			'port-protection-kit'          => [ 'stripe' => 'https://buy.stripe.com/dRmdR9faE9lAct52SJabK0L' ],
			'backup-verification-tracker'  => [ 'stripe' => 'https://buy.stripe.com/5kQ6oH3rW8hw1OrfFvabK0M' ],
			'small-business-security-setup-kit' => [ 'stripe' => 'https://buy.stripe.com/7sY5kD1jO9lAakXgJzabK0N' ],
	];
}

/**
 * Checkout URL for a product: its Stripe link.
 * An unknown slug goes to the contact page rather than a dead link.
 *
 * @param string $slug Product slug from ae_checkout_links().
 * @return string Unescaped URL. Escape with esc_url() when printing.
 */
function ae_checkout_url( $slug ) {
	$links = ae_checkout_links();
	if ( ! isset( $links[ $slug ] ) ) {
		return home_url( '/contact/' );
	}
	return $links[ $slug ]['stripe'];
}
