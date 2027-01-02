<?php
/**
 * Template Name: Small Business Security Setup Kit Download
 *
 * Delivery page for the digital product "Small Business Security Setup Kit". Buyers land here from the
 * Stripe payment link after payment (the redirect after payment is set when
 * the link is created). The page links to the hosted tool and guide files
 * under assets/security-products/. Rendered by ae_render_security_download()
 * in inc/digital-products.php.
 *
 * Part of the security products launch (Jan 2 2027), gated by
 * AE_SECURITY_PRODUCTS_LIVE in functions.php. If the flag is off, this page
 * redirects to home, matching the Agent Ready pattern.
 *
 * @package AE_Softwares
 */

if ( ! ( defined( 'AE_SECURITY_PRODUCTS_LIVE' ) && AE_SECURITY_PRODUCTS_LIVE ) ) {
	wp_safe_redirect( home_url( '/' ), 302 );
	exit;
}

get_header();
ae_render_security_download( 'small-business-security-setup-kit' );
get_footer();
