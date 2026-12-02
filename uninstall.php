<?php
/**
 * Runs when the plugin is deleted from the Plugins screen. Removes the plugin's own options.
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'readyconsent_site_key' );
delete_option( 'readyconsent_host' );
