<?php
/**
 * Template Name: Agent Workspace
 * Admin-only front door to the Guacamole agent workspace (JSON SSO).
 * Requires the AE Agent Workspace SSO block in functions.php + the
 * AE_GUAC_* constants in wp-config.php.
 */
if ( ! is_user_logged_in() ) {
	wp_safe_redirect( wp_login_url( get_permalink() ) );
	exit;
}
if ( ! current_user_can( 'manage_options' ) ) {
	wp_safe_redirect( home_url( '/' ) );
	exit;
}
get_header();
$ae_user = wp_get_current_user();
$ae_conn = function_exists( 'ae_guac_connection_for_user' ) ? ae_guac_connection_for_user( $ae_user ) : null;
?>
<main class="ae-workspace-page" style="max-width:720px;margin:48px auto;padding:0 20px;">
	<h1>Agent Workspace</h1>
	<p>Signed in as <strong><?php echo esc_html( $ae_user->user_login ); ?></strong>.</p>
	<?php if ( ! defined( 'AE_GUAC_URL' ) || ! defined( 'AE_GUAC_JSON_SECRET' ) ) : ?>
		<p style="color:#b00;">Workspace SSO is not configured yet (missing <code>AE_GUAC_*</code> constants in wp-config.php).</p>
	<?php elseif ( $ae_conn ) : ?>
		<p>Your desktop: <strong><?php echo esc_html( $ae_conn['name'] ); ?></strong>
			(Linux user <code><?php echo esc_html( $ae_conn['parameters']['username'] ); ?></code>).</p>
		<p><?php echo do_shortcode( '[ae_workspace_button label="Open Agent Workspace"]' ); ?></p>
		<p style="color:#667;font-size:14px;">Opens in a new tab, already signed in. You must be on the company tailnet to reach it.</p>
	<?php else : ?>
		<p>No workspace is assigned to your account yet.</p>
	<?php endif; ?>
</main>
<style>
.ae-workspace-btn{display:inline-block;background:#111;color:#fff;padding:12px 22px;border-radius:10px;text-decoration:none;font-weight:600}
.ae-workspace-btn:hover{background:#333}
</style>
<?php
get_footer();
