<?php
/**
 * Plugin Name:       HeadlessNext Connector
 * Description:       Adds headless/API-friendly capabilities to any WordPress theme: point WordPress at a decoupled front end and automatically ping it to revalidate content when posts are saved.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Aarudh NextGen AI
 * Author URI:        https://aarudhnextgen.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       headlessnext-connector
 * Domain Path:       /languages
 *
 * @package HeadlessNext_Connector
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HEADLESSNEXT_CONNECTOR_VERSION', '1.0.0' );
define( 'HEADLESSNEXT_CONNECTOR_FILE', __FILE__ );
define( 'HEADLESSNEXT_CONNECTOR_PATH', plugin_dir_path( __FILE__ ) );
define( 'HEADLESSNEXT_CONNECTOR_URL', plugin_dir_url( __FILE__ ) );
define( 'HEADLESSNEXT_CONNECTOR_OPTION', 'headlessnext_connector_settings' );

require_once HEADLESSNEXT_CONNECTOR_PATH . 'includes/class-headlessnext-connector-settings.php';
require_once HEADLESSNEXT_CONNECTOR_PATH . 'includes/class-headlessnext-connector-revalidator.php';

/**
 * Bootstrap the plugin: wire up the settings page and the revalidation hook.
 *
 * @return void
 */
function headlessnext_connector_init() {
	$settings = new HeadlessNext_Connector_Settings();
	$settings->register_hooks();

	$revalidator = new HeadlessNext_Connector_Revalidator();
	$revalidator->register_hooks();
}
add_action( 'plugins_loaded', 'headlessnext_connector_init' );

/**
 * Return the plugin's saved settings, merged with sane defaults.
 *
 * Centralized here so both the settings page and the revalidator read the
 * same shape of data.
 *
 * @return array{
 *     frontend_url: string,
 *     revalidate_path: string,
 *     revalidate_secret: string,
 *     auto_revalidate: bool
 * }
 */
function headlessnext_connector_get_settings() {
	$defaults = array(
		'frontend_url'      => '',
		'revalidate_path'   => '/api/revalidate',
		'revalidate_secret' => '',
		'auto_revalidate'   => false,
	);

	$saved = get_option( HEADLESSNEXT_CONNECTOR_OPTION, array() );

	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Add a "Settings" link on the Plugins screen for convenience.
 *
 * @param array $links Existing plugin action links.
 * @return array
 */
function headlessnext_connector_action_links( $links ) {
	$settings_link = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=headlessnext-connector' ) ),
		esc_html__( 'Settings', 'headlessnext-connector' )
	);
	$buy_pro = sprintf(
		'<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
		esc_url( 'https://aarudhra.online/headlessnext-connector-pro/' ),
		esc_html__( 'Buy Pro', 'headlessnext-connector' )
	);
	$docs = sprintf(
		'<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
		esc_url( 'https://aaru.live/documentation/headlessnext-connector-pro' ),
		esc_html__( 'Docs', 'headlessnext-connector' )
	);

	array_unshift( $links, $settings_link, $buy_pro, $docs );

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( HEADLESSNEXT_CONNECTOR_FILE ), 'headlessnext_connector_action_links' );
