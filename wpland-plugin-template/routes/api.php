<?php
/**
 * REST map only. Controllers live in app/Controllers.
 *
 * Settings routes use WPLAND_PT_CAPABILITY, the same constant as pages/admin.php.
 * The controller checks that capability again and requires a wp_rest nonce.
 *
 * @package WPLand\PluginTemplate
 */

declare(strict_types=1);

use WPLand\Core\Http\API\Routing\Router;
use WPLand\PluginTemplate\App\Controllers\SettingsController;

defined( 'ABSPATH' ) || exit;

return static function ( Router $router ): void {
	$settings = $router->controller( SettingsController::class )
		->capability( WPLAND_PT_CAPABILITY );
	$settings->get( '/admin/settings/schema', 'schema' );
	$settings->post( '/admin/settings', 'save' );
};
