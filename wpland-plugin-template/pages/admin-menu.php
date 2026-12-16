<?php
/**
 * WordPress admin menu for the WPLand Core shell.
 *
 * The menu capability is WPLAND_PT_CAPABILITY, the same constant as the page and
 * the REST routes.
 *
 * @package WPLand\PluginTemplate
 */

declare(strict_types=1);

use WPLand\Core\Admin\Menus\MenuRegistry;
use WPLand\Core\UI\Pages\PageRegistry;
use WPLand\PluginTemplate\Text;

defined( 'ABSPATH' ) || exit;

return static function ( PageRegistry $pages ): MenuRegistry {
	$menus = new MenuRegistry( $pages );
	$menus->mainMenu( Text::PluginName->text() )
		->slug( WPLAND_PT_SLUG )
		->capability( WPLAND_PT_CAPABILITY )
		->icon( 'dashicons-admin-generic' )
		->register();
	return $menus;
};
