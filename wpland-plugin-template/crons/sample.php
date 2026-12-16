<?php
/**
 * Sample WPLand Core cron. Delete this file when the product does not need it.
 *
 * The callback only fires wpland_pt_sample_cron. SIX_TIMES_PER_HOUR is a WPLand Core
 * interval constant (the same one the reference plugins use). Replace it with
 * the interval constant you need.
 *
 * @package WPLand\PluginTemplate
 */

declare(strict_types=1);

use WPLand\Core\Cron\CronDefinition;
use WPLand\Core\Cron\CronScheduler;
use WPLand\Core\Foundation\Application;
use WPLand\PluginTemplate\Text;

defined( 'ABSPATH' ) || exit;

return new class() implements CronDefinition {

	/**
	 * Register the sample event.
	 *
	 * @param CronScheduler $scheduler WPLand Core cron scheduler.
	 * @param Application   $app       Current WPLand Core application.
	 */
	public function register( CronScheduler $scheduler, Application $app ): void {
		$scheduler->every(
			$app->config( 'name' ) . '_sample',
			CronScheduler::SIX_TIMES_PER_HOUR,
			Text::SampleCron->text(),
			self::run( ... ),
			acceptedArgs: 0
		);
	}

	/**
	 * Hand off to companion plugins. This sample does no work of its own.
	 */
	private static function run(): void {
		do_action( 'wpland_pt_sample_cron' );
	}
};
