<?php
/**
 * Template Name: GBP 20 Minute Weekly Post Kit
 *
 * Thin wrapper for the digital product "GBP 20 Minute Weekly Post Kit". The page body, copy and
 * JSON-LD are rendered by ae_render_digital_product() in inc/digital-products.php.
 * WordPress picks this template up by the page slug "gbp-weekly-post-kit".
 *
 * @package AE_Softwares
 */

get_header();
ae_render_digital_product( 'gbp-weekly-post-kit' );
get_footer();
