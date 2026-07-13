<?php
/**
 * Deactivation class.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Deactivator class.
 *
 * Handles plugin deactivation cleanup (without deleting data by default).
 *
 * @class Deactivator
 */
class Deactivator {

	/**
	 * Deactivate the plugin.
	 *
	 * @return void
	 */
	public static function deactivate() {
		// Clear scheduled cron events.
		wp_clear_scheduled_hook( 'restaurant_manager_hide_expired_notices' );

		// Flush rewrite rules.
		flush_rewrite_rules();
	}
}
