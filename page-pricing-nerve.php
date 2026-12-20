<?php
/**
 * Template Name: The Pricing Nerve
 *
 * Thin wrapper for the digital product "The Pricing Nerve". The page body, copy and
 * JSON-LD are rendered by ae_render_digital_product() in inc/digital-products.php.
 * WordPress picks this template up by the page slug "pricing-nerve".
 *
 * @package AE_Softwares
 */

get_header();
ae_render_digital_product( 'pricing-nerve' );
get_footer();
