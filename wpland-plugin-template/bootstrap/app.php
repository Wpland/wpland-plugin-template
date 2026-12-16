<?php
/**
 * WPLand Core application config. Loaded by PluginBootstrap; no business logic here.
 *
 * Version and slug come from the main plugin file. The admin screen is the
 * React app in admin/, not the Core Vue shell, so the admin feature stays off.
 *
 * @package WPLand\PluginTemplate
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

return array(
	'name'      => WPLAND_PT_SLUG,
	'namespace' => 'WPLand\\PluginTemplate\\App',
	'version'   => WPLAND_PT_VERSION,
	'autoload'  => array(
		'WPLand\\PluginTemplate\\App' => 'app',
		'WPLand\\PluginTemplate'      => 'src',
	),
	// hooks is false: the only early hook file is required from the main plugin file.
	'features'  => array(
		'database'   => true,
		'migrations' => true,
		'cron'       => true,
		'api'        => true,
		'admin'      => false,
		'hooks'      => false,
	),
	'routing'   => array(
		'namespace' => WPLAND_PT_REST_NAMESPACE,
		'files'     => array( 'api' ),
	),
);
