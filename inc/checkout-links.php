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
		// Review Reply Grader upsells (free tool at /review-reply-grader/).
		// $29 one time pack and the $149 Google Business Profile Tune Up.
		'review-reply-pack'            => [ 'stripe' => 'https://buy.stripe.com/6oUbJ17Ic8hweBd1OFabK0A' ],
		'review-reply-tuneup'          => [ 'stripe' => 'https://buy.stripe.com/fZueVd3rWgO2akX3WNabK0z' ],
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
