<?php
/**
 * React admin screen. Assets load only on this menu page.
 *
 * @package WPLand\PluginTemplate
 */

declare(strict_types=1);

namespace WPLand\PluginTemplate\Admin;

defined( 'ABSPATH' ) || exit;

use WPLand\PluginTemplate\Text;

/**
 * Settings UI mounted on #wpland-pt-admin.
 */
final class AdminPage {

	/**
	 * Hook the menu and the screen-only enqueue.
	 */
	public static function register(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'enqueue' ) );
	}

	/**
	 * Top-level menu. Capability matches the REST routes.
	 */
	public static function menu(): void {
		add_menu_page(
			Text::PluginName->text(),
			Text::PluginName->text(),
			WPLAND_PT_CAPABILITY,
			WPLAND_PT_SLUG,
			array( self::class, 'render' ),
			'dashicons-admin-generic',
			58
		);
	}

	/**
	 * Mount point for the React admin app. No frontend output.
	 */
	public static function render(): void {
		if ( ! current_user_can( WPLAND_PT_CAPABILITY ) ) {
			return;
		}
		$dir = is_rtl() ? 'rtl' : 'ltr';
		echo '<div id="wpland-pt-wrap" class="wrap">';
		printf(
			'<div id="wpland-pt-admin" class="wpland-pt-admin" dir="%s"></div>',
			esc_attr( $dir )
		);
		echo '</div>';
	}

	/**
	 * Scripts and styles for this screen only.
	 *
	 * @param string $hook Current admin page hook suffix.
	 */
	public static function enqueue( string $hook ): void {
		if ( 'toplevel_page_' . WPLAND_PT_SLUG !== $hook ) {
			return;
		}
		$manifest_path = WPLAND_PT_DIR . 'assets/admin/manifest.json';
		if ( ! is_readable( $manifest_path ) ) {
			add_action(
				'admin_notices',
				static function (): void {
					if ( ! current_user_can( WPLAND_PT_CAPABILITY ) ) {
						return;
					}
					echo '<div class="notice notice-warning"><p>';
					echo esc_html__(
						'Admin assets are missing. Run npm run build in the plugin.',
						'wpland-plugin-template'
					);
					echo '</p></div>';
				}
			);
			return;
		}
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local build manifest, not a remote URL.
		$manifest_json = file_get_contents( $manifest_path );
		$manifest      = json_decode( (string) $manifest_json, true );
		$entry         = null;
		$style         = '';
		if ( is_array( $manifest ) ) {
			foreach ( $manifest as $item ) {
				if ( ! is_array( $item ) || ! isset( $item['file'] ) || ! is_string( $item['file'] ) ) {
					continue;
				}
				if ( ! empty( $item['isEntry'] ) ) {
					$entry = $item['file'];
				}
				if ( str_ends_with( $item['file'], '.css' ) ) {
					$style = $item['file'];
				}
			}
		}
		if ( ! is_string( $entry ) || '' === $entry ) {
			return;
		}

		wp_enqueue_style(
			WPLAND_PT_SLUG . '-shell',
			WPLAND_PT_URL . 'assets/admin-shell.css',
			array(),
			WPLAND_PT_VERSION
		);

		if ( '' !== $style ) {
			wp_enqueue_style(
				WPLAND_PT_SLUG . '-admin',
				WPLAND_PT_URL . 'assets/admin/' . $style,
				array( WPLAND_PT_SLUG . '-shell' ),
				WPLAND_PT_VERSION
			);
		}

		wp_enqueue_script(
			WPLAND_PT_SLUG . '-admin',
			WPLAND_PT_URL . 'assets/admin/' . $entry,
			array( 'wp-element', 'wp-api-fetch', 'wp-i18n', 'react-jsx-runtime' ),
			WPLAND_PT_VERSION,
			true
		);
		wp_set_script_translations(
			WPLAND_PT_SLUG . '-admin',
			'wpland-plugin-template',
			WPLAND_PT_DIR . 'languages'
		);
		wp_add_inline_script(
			WPLAND_PT_SLUG . '-admin',
			'window.wplandPtAdmin = ' . wp_json_encode(
				array(
					'namespace' => WPLAND_PT_REST_NAMESPACE,
					'nonce'     => wp_create_nonce( 'wp_rest' ),
					'locale'    => determine_locale(),
					'rtl'       => is_rtl(),
					'currency'  => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : '',
				)
			) . ';',
			'before'
		);
	}
}
