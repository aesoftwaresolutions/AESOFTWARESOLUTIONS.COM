<?php
/**
 * Template Name: Deposit Bridge
 *
 * Thin wrapper for the digital product "Deposit Bridge". The page body, copy and
 * JSON-LD are rendered by ae_render_digital_product() in inc/digital-products.php.
 * WordPress picks this template up by the page slug "deposit-bridge".
 *
 * @package AE_Softwares
 */

get_header();
ae_render_digital_product( 'deposit-bridge' );
get_footer();
