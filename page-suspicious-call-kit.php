<?php
/**
 * Template Name: Suspicious Call Response Kit
 *
 * Thin wrapper for the digital product "Suspicious Call Response Kit". The page body, copy and
 * JSON-LD are rendered by ae_render_digital_product() in inc/digital-products.php.
 * WordPress picks this template up by the page slug "suspicious-call-kit".
 *
 * Part of the security products launch (Jan 2 2027), gated by
 * AE_SECURITY_PRODUCTS_LIVE in functions.php.
 *
 * @package AE_Softwares
 */

get_header();
ae_render_digital_product( 'suspicious-call-kit' );
get_footer();
