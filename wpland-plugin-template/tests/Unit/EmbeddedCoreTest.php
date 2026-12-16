<?php
/**
 * Boot WPLand Core from the embedded copy, with no standalone provider.
 *
 * @package WPLand\PluginTemplate
 */

declare(strict_types=1);

namespace WPLand\PluginTemplate\Tests\Unit;

use PHPUnit\Framework\TestCase;

final class EmbeddedCoreTest extends TestCase {

	public function test_embedded_copy_loads_without_a_standalone_plugin(): void {
		require_once dirname( __DIR__ ) . '/wp-function-stubs.php';
		require_once dirname( __DIR__, 2 ) . '/lib/wpland-core/bridge.php';

		\CoreBridgeV1::consume(
			dirname( __DIR__, 2 ) . '/wpland-plugin-template.php',
			'wpland-plugin-template',
			'WPLand Plugin Template',
			'1.0.0',
			dirname( __DIR__, 2 ) . '/lib/wpland-core'
		);

		$callback = $GLOBALS['wpland_test_actions']['plugins_loaded'][-1000][0] ?? null;
		$this->assertIsCallable( $callback );
		$callback();

		$loaded = $GLOBALS['wpland_core_framework_loaded'] ?? null;
		$this->assertIsArray( $loaded );
		$this->assertSame( '1.0.0', $loaded['version'] );
		$this->assertArrayNotHasKey( 'wpland_core_framework_error', $GLOBALS );
		$this->assertTrue( class_exists( \WPLand\Core\Foundation\Bootstrap\PluginBootstrap::class, false ) );
		$this->assertNotEmpty( $GLOBALS['wpland_test_actions']['init'][1] ?? array() );
	}
}
