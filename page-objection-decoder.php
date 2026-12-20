<?php
/**
 * Template Name: Objection Decoder
 *
 * Thin wrapper for the digital product "Objection Decoder". The page body, copy and
 * JSON-LD are rendered by ae_render_digital_product() in inc/digital-products.php.
 * WordPress picks this template up by the page slug "objection-decoder".
 *
 * @package AE_Softwares
 */

get_header();
ae_render_digital_product( 'objection-decoder' );
get_footer();
