<?php
/**
 * Template Name: Churn Clock
 *
 * Thin wrapper for the digital product "Churn Clock". The page body, copy and
 * JSON-LD are rendered by ae_render_digital_product() in inc/digital-products.php.
 * WordPress picks this template up by the page slug "churn-clock".
 *
 * @package AE_Softwares
 */

get_header();
ae_render_digital_product( 'churn-clock' );
get_footer();
