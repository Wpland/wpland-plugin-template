<?php

declare(strict_types=1);
/**
 * WPLand Core shared framework loader.
 *
 * @package WPLand\Core
 */

use WPLand\Core\Foundation\Bootstrap\Loader;
use WPLand\Core\Foundation\Bootstrap\PluginBootstrap;

defined('ABSPATH') || exit;

defined('WPLAND_CORE') || define('WPLAND_CORE', 'wpland-core');

$wpland_core_framework_loader_file = __DIR__ . DIRECTORY_SEPARATOR . 'Foundation/Bootstrap/Loader.php';
$wpland_core_framework_loader_class = '\WPLand\Core\Foundation\Bootstrap\Loader';

if (!class_exists($wpland_core_framework_loader_class, false) && file_exists($wpland_core_framework_loader_file)) {
    require_once $wpland_core_framework_loader_file;
}

if (!function_exists('wplandCoreFrameworkRegister')) {
    function wplandCoreFrameworkRegister(string $version, string $path, string $source): void
    {
        if (class_exists('\WPLand\Core\Foundation\Bootstrap\Loader', false)) {
            Loader::register($version, $path, $source);
        }
    }
}

if (class_exists($wpland_core_framework_loader_class, false)) {
    $wpland_core_framework_loader_class::schedule();
}

$wpland_core_plugin_bootstrap_file = __DIR__ . '/Foundation/Bootstrap/PluginBootstrap.php';
if (!class_exists('\\WPLand\\Core\\Foundation\\Bootstrap\\PluginBootstrap', false)
    && is_readable($wpland_core_plugin_bootstrap_file)) {
    require_once $wpland_core_plugin_bootstrap_file;
}

if (!function_exists('wplandCorePluginRegister')) {
    function wplandCorePluginRegister(string $file, string $name, string $title, string $path): void
    {
        $metadataFile = rtrim($path, '/\\') . '/metadata.php';
        $metadata = null;
        if (is_readable($metadataFile)) {
            try {
                $metadata = require $metadataFile;
            } catch (\Throwable) {
                // Keep lifecycle guards available when package metadata is broken.
            }
        }
        if (is_array($metadata) && is_string($metadata['version'] ?? null)
            && preg_match('/^\d+\.\d+\.\d+$/D', $metadata['version'])) {
            wplandCoreFrameworkRegister($metadata['version'], $path, plugin_basename($file));
        }
        if (!class_exists('\\WPLand\\Core\\Foundation\\Bootstrap\\PluginBootstrap', false)) {
            throw new \RuntimeException('The plugin lifecycle bridge is missing.');
        }
        PluginBootstrap::register($file, $name, $title);
    }
}
