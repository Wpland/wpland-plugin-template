<?php
/**
 * Release-critical checks that need no WordPress.
 *
 * @package WPLand\PluginTemplate
 */

declare(strict_types=1);

namespace WPLand\PluginTemplate\Tests\Unit;

use PHPUnit\Framework\TestCase;

final class PluginHeaderTest extends TestCase {

	private function main_file(): string {
		return (string) file_get_contents( dirname( __DIR__, 2 ) . '/wpland-plugin-template.php' );
	}

	public function test_header_version_matches_constant(): void {
		$source = $this->main_file();
		$this->assertSame( 1, preg_match( '/^\s*\*\s*Version:\s*(\S+)/m', $source, $header ) );
		$this->assertSame( 1, preg_match( "/define\( 'WPLAND_PT_VERSION', '([^']+)' \)/", $source, $constant ) );
		$this->assertSame( $header[1], $constant[1], 'Version header and WPLAND_PT_VERSION must match.' );
	}

	public function test_required_headers_exist(): void {
		$source = $this->main_file();
		foreach ( array( 'Update URI', 'Requires at least', 'Requires PHP', 'Text Domain', 'Domain Path' ) as $header ) {
			$this->assertSame( 1, preg_match( '/^\s*\*\s*' . $header . ':\s*\S+/m', $source ), "Missing header: $header" );
		}
		$this->assertMatchesRegularExpression( '/Update URI:\s*https:\/\/wpland\.org/', $source );
		$this->assertMatchesRegularExpression( '/Author:\s*WPLand/', $source );
		$this->assertMatchesRegularExpression( '/Requires PHP:\s*8\.1/', $source );
		$this->assertDoesNotMatchRegularExpression( '/Requires Plugins:\s*.*\bwpland-core\b/', $source );
		$this->assertStringContainsString( 'CoreBridgeV1::consume', $source );
		$this->assertStringContainsString( 'declare(strict_types=1);', $source );
	}

	public function test_catalog_check_passes(): void {
		$script = dirname( __DIR__, 3 ) . '/scripts/check-catalog.php';
		$lines  = array();
		$code   = 1;
		exec( escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( $script ), $lines, $code );
		$this->assertSame( 0, $code, implode( "\n", $lines ) );
	}
}
