<?php
/**
 * Plugin Name: ReadyConsent
 * Plugin URI: https://readyconsent.in
 * Author: ReadyConsent
 * Description: Adds the ReadyConsent cookie and consent banner to your site with one setting. Provides tools to help you prepare; it is not legal advice.
 * Version: 0.1.0
 * Requires PHP: 7.4
 * Requires at least: 5.8
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: readyconsent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const READYCONSENT_DEFAULT_HOST = 'https://readyconsent.in';

/** Site keys are 16 URL-safe characters, as issued by the ReadyConsent dashboard. */
function readyconsent_sanitize_key( $value ) {
	$value = is_string( $value ) ? trim( $value ) : '';
	return preg_match( '/^[A-Za-z0-9_-]{16}$/', $value ) ? $value : '';
}

/** Only an http(s) origin is accepted (no path, query or credentials). */
function readyconsent_sanitize_host( $value ) {
	$value = is_string( $value ) ? trim( $value ) : '';
	$parts = wp_parse_url( $value );
	if ( ! $parts || empty( $parts['host'] ) || ! isset( $parts['scheme'] ) || ! in_array( $parts['scheme'], array( 'http', 'https' ), true ) || isset( $parts['user'] ) ) {
		return READYCONSENT_DEFAULT_HOST;
	}
	return $parts['scheme'] . '://' . $parts['host'] . ( isset( $parts['port'] ) ? ':' . (int) $parts['port'] : '' );
}

add_action(
	'init',
	function () {
		// Registered on init (not only in admin) so the sanitisers also apply to wp-cli and REST updates.
		register_setting( 'readyconsent', 'readyconsent_site_key', array( 'type' => 'string', 'sanitize_callback' => 'readyconsent_sanitize_key', 'default' => '' ) );
		register_setting( 'readyconsent', 'readyconsent_host', array( 'type' => 'string', 'sanitize_callback' => 'readyconsent_sanitize_host', 'default' => READYCONSENT_DEFAULT_HOST ) );
	}
);

// Print at wp_head priority 0, before core (priority 9) and any tracker, so the banner can hold trackers back.
add_action(
	'wp_head',
	function () {
		$key = readyconsent_sanitize_key( get_option( 'readyconsent_site_key', '' ) );
		if ( '' === $key ) {
			return;
		}
		$host = readyconsent_sanitize_host( get_option( 'readyconsent_host', READYCONSENT_DEFAULT_HOST ) );
		add_filter(
			'script_loader_tag',
			function ( $tag, $handle ) use ( $key ) {
				// data-cfasync=false stops Cloudflare Rocket Loader deferring it.
				return 'readyconsent' === $handle ? str_replace( '<script ', '<script data-site="' . esc_attr( $key ) . '" data-cfasync="false" ', $tag ) : $tag;
			},
			10,
			2
		);
		// Null version: no ?ver=, the service controls caching. Bool in_footer works on WP < 6.3.
		wp_enqueue_script( 'readyconsent', $host . '/rc.js', array(), null, false );
		wp_print_scripts( 'readyconsent' );
	},
	0
);

// "Settings" link on the Plugins screen.
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		$url = admin_url( 'options-general.php?page=readyconsent' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'readyconsent' ) . '</a>' );
		return $links;
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page( 'ReadyConsent', 'ReadyConsent', 'manage_options', 'readyconsent', 'readyconsent_settings_page' );
	}
);

// Light card styling for the settings screen only (inline: no extra file request).
add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'settings_page_readyconsent' !== $hook ) {
			return;
		}
		wp_register_style( 'readyconsent-admin', false, array(), '1.0' );
		wp_enqueue_style( 'readyconsent-admin' );
		wp_add_inline_style(
			'readyconsent-admin',
			'.rc-card{max-width:720px;background:#fff;border:1px solid #e4e9e5;border-radius:20px;padding:8px 28px 22px;margin-top:16px;box-shadow:0 10px 30px -12px rgba(15,26,20,.12)}'
			. '.rc-head{display:flex;align-items:center;gap:12px}.rc-head h1{font-weight:800;letter-spacing:-.02em}'
			. '.rc-card .button-primary{background:#0f7b55;border-color:#0f7b55;border-radius:999px;padding:2px 22px}.rc-card .button-primary:hover{background:#0a5a3e;border-color:#0a5a3e}'
			. '.rc-card input.regular-text{border-radius:10px}.rc-fine{color:#5e6962}'
		);
	}
);

function readyconsent_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<div class="rc-head">
			<svg width="34" height="34" viewBox="8 8 48 48" aria-hidden="true"><path d="M46.64 17.86A20 20 0 1 0 46.64 46.14" fill="none" stroke="#0f1a14" stroke-width="7" stroke-linecap="round"/><path d="M23.5 34l8 7 20-17" fill="none" stroke="#0f7b55" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/></svg>
			<h1>ReadyConsent</h1>
		</div>
		<div class="rc-card">
		<p><?php esc_html_e( 'Paste the site key from your ReadyConsent dashboard. The banner then appears on every page of this site.', 'readyconsent' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'readyconsent' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="readyconsent_site_key"><?php esc_html_e( 'Site key', 'readyconsent' ); ?></label></th>
					<td><input name="readyconsent_site_key" id="readyconsent_site_key" type="text" class="regular-text" maxlength="16" value="<?php echo esc_attr( get_option( 'readyconsent_site_key', '' ) ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="readyconsent_host"><?php esc_html_e( 'Script host', 'readyconsent' ); ?></label></th>
					<td><input name="readyconsent_host" id="readyconsent_host" type="url" class="regular-text" value="<?php echo esc_attr( get_option( 'readyconsent_host', READYCONSENT_DEFAULT_HOST ) ); ?>" />
					<p class="description"><?php esc_html_e( 'Leave as is unless support tells you otherwise.', 'readyconsent' ); ?></p></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<p class="rc-fine"><?php esc_html_e( 'ReadyConsent provides tools to help you prepare. It is not legal advice.', 'readyconsent' ); ?></p>
		</div>
	</div>
	<?php
}
