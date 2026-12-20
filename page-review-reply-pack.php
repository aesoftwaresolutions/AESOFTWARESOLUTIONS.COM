<?php
/**
 * Template Name: Review Reply Pack
 *
 * Thin wrapper for the digital product "Review Reply Pack". The page body, copy and
 * JSON-LD are rendered by ae_render_digital_product() in inc/digital-products.php.
 * WordPress picks this template up by the page slug "review-reply-pack".
 *
 * @package AE_Softwares
 */

get_header();
ae_render_digital_product( 'review-reply-pack' );
get_footer();
