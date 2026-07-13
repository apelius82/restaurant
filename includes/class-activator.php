<?php
/**
 * Activation class.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Activator class.
 *
 * Handles plugin activation, including creating database tables and setting up initial data.
 *
 * @class Activator
 */
class Activator {

	/**
	 * Activate the plugin.
	 *
	 * @return void
	 */
	public static function activate() {
		// Flush rewrite rules.
		flush_rewrite_rules();

		// Create database tables.
		self::create_tables();

		// Set up initial data.
		self::setup_initial_data();

		// Schedule cron events.
		self::schedule_cron_events();
	}

	/**
	 * Create custom database tables.
	 *
	 * @return void
	 */
	private static function create_tables() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();

		// Table for opening hour exceptions.
		$exceptions_table = $wpdb->prefix . 'restaurant_manager_exceptions';
		$exceptions_sql   = "CREATE TABLE IF NOT EXISTS {$exceptions_table} (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			date date NOT NULL,
			open_time time,
			close_time time,
			is_closed tinyint(1) DEFAULT 0,
			message longtext,
			created_by bigint(20) NOT NULL,
			created_at datetime DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			UNIQUE KEY date (date)
		) {$charset_collate}";

		// Table for change log.
		$changelog_table = $wpdb->prefix . 'restaurant_manager_changelog';
		$changelog_sql   = "CREATE TABLE IF NOT EXISTS {$changelog_table} (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			action varchar(255) NOT NULL,
			object_type varchar(100) NOT NULL,
			object_id varchar(255),
			user_id bigint(20) NOT NULL,
			old_value longtext,
			new_value longtext,
			ip_address varchar(255),
			created_at datetime DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (id),
			KEY user_id (user_id),
			KEY created_at (created_at),
			KEY object_type (object_type)
		) {$charset_collate}";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $exceptions_sql );
		dbDelta( $changelog_sql );
	}

	/**
	 * Set up initial plugin data.
	 *
	 * @return void
	 */
	private static function setup_initial_data() {
		// Set default lunch prices.
		if ( ! get_option( 'restaurant_lunch_price' ) ) {
			update_option( 'restaurant_lunch_price', '12.50' );
			update_option( 'restaurant_lunch_soup_price', '3.50' );
			update_option( 'restaurant_lunch_kids_price', '8.50' );
			update_option( 'restaurant_lunch_kids_text', '€/age year' );
			update_option( 'restaurant_lunch_time', '11:00 - 14:00' );
			update_option( 'restaurant_lunch_description', '' );
			update_option( 'restaurant_lunch_visible', 1 );
			update_option( 'restaurant_lunch_sold_out', 0 );
		}

		// Set default opening hours.
		if ( ! get_option( 'restaurant_opening_hours' ) ) {
			$default_hours = array(
				'monday'    => array( 'open' => '09:00', 'close' => '22:00', 'closed' => false, 'note' => '' ),
				'tuesday'   => array( 'open' => '09:00', 'close' => '22:00', 'closed' => false, 'note' => '' ),
				'wednesday' => array( 'open' => '09:00', 'close' => '22:00', 'closed' => false, 'note' => '' ),
				'thursday'  => array( 'open' => '09:00', 'close' => '22:00', 'closed' => false, 'note' => '' ),
				'friday'    => array( 'open' => '09:00', 'close' => '23:00', 'closed' => false, 'note' => '' ),
				'saturday'  => array( 'open' => '10:00', 'close' => '23:00', 'closed' => false, 'note' => '' ),
				'sunday'    => array( 'open' => '10:00', 'close' => '21:00', 'closed' => false, 'note' => '' ),
			);
			update_option( 'restaurant_opening_hours', wp_json_encode( $default_hours ) );
		}

		// Set default images option.
		if ( ! get_option( 'restaurant_images' ) ) {
			update_option( 'restaurant_images', wp_json_encode( array() ) );
		}

		// Set flag for uninstall behavior.
		if ( ! get_option( 'restaurant_manager_delete_data_on_uninstall' ) ) {
			update_option( 'restaurant_manager_delete_data_on_uninstall', false );
		}
	}

	/**
	 * Schedule cron events.
	 *
	 * @return void
	 */
	private static function schedule_cron_events() {
		if ( ! wp_next_scheduled( 'restaurant_manager_hide_expired_notices' ) ) {
			wp_schedule_event( time(), 'hourly', 'restaurant_manager_hide_expired_notices' );
		}
	}
}
