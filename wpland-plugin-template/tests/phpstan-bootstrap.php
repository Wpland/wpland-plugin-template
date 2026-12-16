<?php
/**
 * PHPStan bootstrap: constants defined in the main plugin file.
 *
 * @package WPLand\PluginTemplate
 */

define( 'WPLAND_PT_VERSION', '0.0.0' );
define( 'WPLAND_PT_FILE', __DIR__ . '/../wpland-plugin-template.php' );
define( 'WPLAND_PT_DIR', __DIR__ . '/../' );
define( 'WPLAND_PT_URL', 'http://example.org/' );
define( 'WPLAND_PT_BASENAME', 'wpland-plugin-template/wpland-plugin-template.php' );
define( 'WPLAND_PT_SLUG', 'wpland-plugin-template' );
define( 'WPLAND_PT_CAPABILITY', 'manage_options' );
define( 'WPLAND_PT_MIN_PHP', '8.1' );
define( 'WPLAND_PT_MIN_WP', '6.8' );
define( 'WPLAND_PT_CORE_MIN', '1.0.0' );
define( 'WPLAND_PT_CORE_BELOW', '2.0.0' );
define( 'WPLAND_PT_REST_NAMESPACE', 'wpland-pt/v1' );

if ( ! class_exists( 'CoreBridgeV1', false ) ) {
	/**
	 * Stand-in so PHPStan can see the embedded bridge call.
	 */
	class CoreBridgeV1 {
		/**
		 * @param string $file     Plugin main file.
		 * @param string $name     WPLand Core app name.
		 * @param string $title    Admin title.
		 * @param string $minimum  Minimum WPLand Core version.
		 * @param string $embedded Embedded WPLand Core directory.
		 */
		public static function consume( string $file, string $name, string $title, string $minimum, string $embedded ): void {
			unset( $file, $name, $title, $minimum, $embedded );
		}
	}
}
