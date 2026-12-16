<?php
/**
 * Plugin Name:       WPLand Plugin Template
 * Plugin URI:        https://wpland.org
 * Description:       Starter template for WPLand WordPress plugins.
 * Version:           1.0.0
 * Requires at least: 6.8
 * Requires PHP:      8.1
 * Tested up to:      6.8
 * Author:            WPLand
 * Author URI:        https://wpland.org
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wpland-plugin-template
 * Domain Path:       /languages
 * Update URI:        https://wpland.org
 *
 * WPLand Core ships in lib/wpland-core. Customers do not install it as a separate plugin.
 * Do not hardcode this file's name anywhere else: pass WPLAND_PT_FILE.
 *
 * @package WPLand\PluginTemplate
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

define( 'WPLAND_PT_VERSION', '1.0.0' ); // Keep equal to the Version header (release check + tests).
define( 'WPLAND_PT_FILE', __FILE__ );
define( 'WPLAND_PT_DIR', plugin_dir_path( __FILE__ ) );
define( 'WPLAND_PT_URL', plugin_dir_url( __FILE__ ) );
define( 'WPLAND_PT_BASENAME', plugin_basename( __FILE__ ) );
define( 'WPLAND_PT_SLUG', 'wpland-plugin-template' );
define( 'WPLAND_PT_CAPABILITY', 'manage_options' ); // Admin page and REST must both use this.
define( 'WPLAND_PT_MIN_PHP', '8.1' );
define( 'WPLAND_PT_MIN_WP', '6.8' );
define( 'WPLAND_PT_CORE_MIN', '1.0.0' );
define( 'WPLAND_PT_CORE_BELOW', '2.0.0' ); // Exclusive upper bound. Stay on WPLand Core 1.x.
define( 'WPLAND_PT_REST_NAMESPACE', 'wpland-pt/v1' );

/*
 * Register the bundled languages directory. WordPress 6.7+ loads the .mo
 * just in time on the first translation call. This only tells core where
 * the shipped catalog lives; wp-content/languages/plugins still wins when
 * a file is installed there. Hooked on init so it is not too early.
 */
add_action(
	'init',
	static function () {
		load_plugin_textdomain(
			'wpland-plugin-template',
			false,
			dirname( plugin_basename( __FILE__ ) ) . '/languages'
		);
	}
);

/*
 * Keep this block free of namespaces, return types, and enums so an old PHP
 * parses it and shows a notice instead of a fatal error. Typed code is loaded
 * only after the check passes.
 */
$wpland_pt_wp = isset( $GLOBALS['wp_version'] ) ? (string) $GLOBALS['wp_version'] : '0';
if (
	version_compare( PHP_VERSION, WPLAND_PT_MIN_PHP, '<' )
	|| version_compare( $wpland_pt_wp, WPLAND_PT_MIN_WP, '<' )
) {
	add_action(
		'admin_notices',
		static function () {
			printf(
				'<div class="notice notice-error"><p>%s</p></div>',
				esc_html(
					sprintf(
						/* translators: 1: plugin name, 2: PHP version, 3: WordPress version */
						__( '%1$s requires PHP %2$s+ and WordPress %3$s+.', 'wpland-plugin-template' ),
						'WPLand Plugin Template',
						WPLAND_PT_MIN_PHP,
						WPLAND_PT_MIN_WP
					)
				)
			);
		}
	);
	return;
}

require_once WPLAND_PT_DIR . 'src/Text.php';
require_once WPLAND_PT_DIR . 'lib/wpland-core/bridge.php';

// $embedded is this plugin's own WPLand Core tree. consume() also registers the
// WPLand Core activation and deactivation hooks (migrations, cron cleanup).
CoreBridgeV1::consume(
	WPLAND_PT_FILE,
	WPLAND_PT_SLUG,
	\WPLand\PluginTemplate\Text::PluginName->text(),
	WPLAND_PT_CORE_MIN,
	WPLAND_PT_DIR . 'lib/wpland-core'
);

require_once WPLAND_PT_DIR . 'hooks/early/woocommerce.php';

register_activation_hook(
	WPLAND_PT_FILE,
	static function () {
		do_action( 'wpland_pt_activated' );
	}
);
register_deactivation_hook(
	WPLAND_PT_FILE,
	static function () {
		do_action( 'wpland_pt_deactivated' );
	}
);
