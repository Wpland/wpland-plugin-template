<?php
/**
 * Early WooCommerce compatibility.
 *
 * HPOS and checkout-blocks compatibility are declared with WPLAND_PT_FILE
 * (__FILE__ of the real main file). Never hardcode a filename here.
 * WPLand Core itself is started from the main file via CoreBridgeV1::consume().
 *
 * @package WPLand\PluginTemplate
 */

declare(strict_types=1);

use WPLand\PluginTemplate\Text;

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WPLAND_PT_FILE' ) || ! defined( 'WPLAND_PT_SLUG' ) ) {
	return;
}

add_action(
	'before_woocommerce_init',
	static function (): void {
		if ( ! class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			return;
		}
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
			'custom_order_tables',
			WPLAND_PT_FILE,
			true
		);
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
			'cart_checkout_blocks',
			WPLAND_PT_FILE,
			true
		);
	}
);

add_action(
	'admin_notices',
	static function (): void {
		if ( empty( $GLOBALS['wpland_core_framework_error'] ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html( Text::CoreRequired->text() )
		);
	}
);

// WPLand Core boots this plugin on init priority 1. Fire after that.
add_action(
	'init',
	static function (): void {
		if ( ! empty( $GLOBALS['wpland_core_framework_error'] ) || empty( $GLOBALS['wpland_core_framework_loaded'] ) ) {
			return;
		}
		do_action( 'wpland_pt_loaded' );
		\WPLand\PluginTemplate\Admin\AdminPage::register();
	},
	2
);
