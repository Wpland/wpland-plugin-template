<?php
declare(strict_types=1);
/**
 * Plugin Name: WPLand Core Library
 * Plugin URI: https://wpland.org
 * Description: Shared WPLand Core framework provider for WordPress plugins.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * Author: WPLand
 * Author URI: https://wpland.org
 * Text Domain: wpland-core
 * Domain Path: /lang
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;
require_once __DIR__ . '/bridge.php';
// WordPress owns standalone inclusion. Embedded consumers use the resolver.
CoreBridgeV1::provide(__DIR__);
