<?php
/**
 * Template Name: Backup Verification Tracker
 *
 * Thin wrapper for the digital product "Backup Verification Tracker". The page body, copy and
 * JSON-LD are rendered by ae_render_digital_product() in inc/digital-products.php.
 * WordPress picks this template up by the page slug "backup-verification-tracker".
 *
 * Part of the security products launch (Jan 2 2027), gated by
 * AE_SECURITY_PRODUCTS_LIVE in functions.php.
 *
 * @package AE_Softwares
 */

get_header();
ae_render_digital_product( 'backup-verification-tracker' );
get_footer();
