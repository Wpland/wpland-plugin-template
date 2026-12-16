<?php
/**
 * Guard against legacy brand paths and non-Latin script in plugin sources.
 *
 * @package WPLand\PluginTemplate
 */

declare(strict_types=1);

namespace WPLand\PluginTemplate\Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

final class BrandGuardTest extends TestCase {

	/**
	 * Build a path regex from split fragments so this file does not self-match content greps.
	 */
	private function path_pattern(): string {
		$parts = array(
			'blu' . 'wp',
			'how' . 'towp',
			'ba' . 'le',
			'ir' . 'an',
			'persi' . 'an',
			'far' . 'si',
			'vibefar' . 'si',
			'jala' . 'li',
			'vaz' . 'ir',
			'fa' . '_ir',
			'drdeb' . 'ug',
		);
		$quoted = array_map( static fn( string $p ): string => preg_quote( $p, '/' ), $parts );
		$quoted[] = '\\.mo$';
		$quoted[] = '\\.po$';
		$quoted[] = 'woff2?$';
		$quoted[] = '-rtl\\.css$';
		return '/' . implode( '|', $quoted ) . '/i';
	}

	/**
	 * @return array<int, string>
	 */
	private function iter_files( string $root ): array {
		$out      = array();
		$iterator = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root ) );
		foreach ( $iterator as $file ) {
			if ( ! $file instanceof SplFileInfo || ! $file->isFile() ) {
				continue;
			}
			$path = $file->getPathname();
			if ( preg_match( '#/(?:\\.git|node_modules|vendor)/#', $path ) ) {
				continue;
			}
			$out[] = $path;
		}
		sort( $out );
		return $out;
	}

	public function test_no_forbidden_file_paths(): void {
		$root    = dirname( __DIR__, 3 );
		$pattern = $this->path_pattern();
		$hits    = array();
		foreach ( $this->iter_files( $root ) as $path ) {
			$rel = substr( $path, strlen( $root ) + 1 );
			if ( str_ends_with( $rel, '.pot' ) ) {
				continue;
			}
			if ( 1 === preg_match( $pattern, $rel ) ) {
				$hits[] = $rel;
			}
		}
		$this->assertSame( array(), $hits, 'Forbidden path(s): ' . implode( ', ', $hits ) );
	}

	public function test_plugin_sources_are_ascii_script(): void {
		$plugin = dirname( __DIR__, 2 );
		$script = '/[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}]/u';
		$hits   = array();
		foreach ( $this->iter_files( $plugin ) as $path ) {
			if ( str_contains( $path, '/lib/wpland-core/' ) ) {
				continue;
			}
			if ( ! preg_match( '/\.(php|md|txt|json|ts|tsx|css|js|mjs|yml|yaml|xml|dist|sh|html)$/i', $path ) ) {
				continue;
			}
			$contents = (string) file_get_contents( $path );
			if ( 1 === preg_match( $script, $contents ) ) {
				$hits[] = substr( $path, strlen( $plugin ) + 1 );
			}
		}
		$this->assertSame( array(), $hits, 'Non-Latin script in: ' . implode( ', ', $hits ) );
	}

	public function test_author_is_wpland(): void {
		$source = (string) file_get_contents( dirname( __DIR__, 2 ) . '/wpland-plugin-template.php' );
		$this->assertMatchesRegularExpression( '/^\s*\*\s*Author:\s*WPLand\s*$/m', $source );
	}
}
