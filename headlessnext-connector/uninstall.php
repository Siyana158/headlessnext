<?php
/**
 * Uninstall handler.
 *
 * Removes the plugin's single option row when it is deleted from the
 * Plugins screen. WordPress only executes this file directly, via
 * WP_UNINSTALL_PLUGIN, so we bail if anything else tries to load it.
 *
 * @package HeadlessNext_Connector
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'headlessnext_connector_settings' );

// Multisite: clean up the option on every site in the network.
if ( is_multisite() ) {
	$site_ids = get_sites( array( 'fields' => 'ids' ) );

	foreach ( $site_ids as $site_id ) {
		switch_to_blog( $site_id );
		delete_option( 'headlessnext_connector_settings' );
		restore_current_blog();
	}
}
