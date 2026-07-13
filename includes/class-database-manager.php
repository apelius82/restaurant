<?php
/**
 * Database management and custom table operations.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Database Manager class.
 *
 * Handles all database operations including custom table management and queries.
 *
 * @class Database_Manager
 */
class Database_Manager {

	/**
	 * Get the exceptions table name.
	 *
	 * @return string The table name.
	 */
	public static function get_exceptions_table() {
		global $wpdb;
		return $wpdb->prefix . 'restaurant_manager_exceptions';
	}

	/**
	 * Get the changelog table name.
	 *
	 * @return string The table name.
	 */
	public static function get_changelog_table() {
		global $wpdb;
		return $wpdb->prefix . 'restaurant_manager_changelog';
	}

	/**
	 * Log a change.
	 *
	 * @param string       $action The action performed (e.g., 'price_changed').
	 * @param string       $object_type The object type (e.g., 'lunch_price').
	 * @param string|int   $object_id The object ID.
	 * @param mixed        $old_value The old value.
	 * @param mixed        $new_value The new value.
	 * @return int|false The insert ID or false on failure.
	 */
	public static function log_change( $action, $object_type, $object_id, $old_value, $new_value ) {
		global $wpdb;

		// Verify user capability before logging.
		if ( ! Security::user_can( 'manage_options' ) && ! Security::user_can( 'manage_restaurant_dashboard' ) ) {
			return false;
		}

		$table = self::get_changelog_table();
		$ip    = Security::get_client_ip();

		return $wpdb->insert(
			$table,
			array(
				'action'     => $action,
				'object_type' => $object_type,
				'object_id'  => $object_id,
				'user_id'    => get_current_user_id(),
				'old_value'  => wp_json_encode( $old_value ),
				'new_value'  => wp_json_encode( $new_value ),
				'ip_address' => Security::hash_ip( $ip ),
				'created_at' => current_time( 'mysql' ),
			),
			array( '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s' )
		);
	}

	/**
	 * Get recent changes.
	 *
	 * @param int $limit The number of records to retrieve.
	 * @return array Array of change log entries.
	 */
	public static function get_recent_changes( $limit = 10 ) {
		global $wpdb;
		$table = self::get_changelog_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$changes = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$table} ORDER BY created_at DESC LIMIT %d",
				$limit
			),
			ARRAY_A
		);

		return $changes ? $changes : array();
	}

	/**
	 * Add opening hours exception.
	 *
	 * @param string $date The date (Y-m-d format).
	 * @param string $open_time Optional opening time (H:i format).
	 * @param string $close_time Optional closing time (H:i format).
	 * @param bool   $is_closed Whether the restaurant is closed.
	 * @param string $message Optional message.
	 * @return int|false The insert ID or false on failure.
	 */
	public static function add_opening_hours_exception( $date, $open_time = '', $close_time = '', $is_closed = false, $message = '' ) {
		global $wpdb;

		// Validate date format.
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
			return false;
		}

		// Validate time format if provided.
		if ( ! empty( $open_time ) && ! preg_match( '/^\d{2}:\d{2}$/', $open_time ) ) {
			return false;
		}
		if ( ! empty( $close_time ) && ! preg_match( '/^\d{2}:\d{2}$/', $close_time ) ) {
			return false;
		}

		$table = self::get_exceptions_table();

		return $wpdb->replace(
			$table,
			array(
				'date'       => $date,
				'open_time'  => ! empty( $open_time ) ? $open_time : null,
				'close_time' => ! empty( $close_time ) ? $close_time : null,
				'is_closed'  => $is_closed ? 1 : 0,
				'message'    => $message,
				'created_by' => get_current_user_id(),
			),
			array( '%s', '%s', '%s', '%d', '%s', '%d' )
		);
	}

	/**
	 * Get opening hours exception for a date.
	 *
	 * @param string $date The date (Y-m-d format).
	 * @return array|null The exception data or null if not found.
	 */
	public static function get_opening_hours_exception( $date ) {
		global $wpdb;
		$table = self::get_exceptions_table();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
		return $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE date = %s",
				$date
			),
			ARRAY_A
		);
	}

	/**
	 * Get all opening hours exceptions.
	 *
	 * @param string $start_date Optional start date (Y-m-d format).
	 * @param string $end_date Optional end date (Y-m-d format).
	 * @return array Array of exception records.
	 */
	public static function get_opening_hours_exceptions( $start_date = '', $end_date = '' ) {
		global $wpdb;
		$table = self::get_exceptions_table();

		$query = "SELECT * FROM {$table}";
		$where = array();

		if ( ! empty( $start_date ) ) {
			$where[] = $wpdb->prepare( 'date >= %s', $start_date );
		}
		if ( ! empty( $end_date ) ) {
			$where[] = $wpdb->prepare( 'date <= %s', $end_date );
		}

		if ( ! empty( $where ) ) {
			$query .= ' WHERE ' . implode( ' AND ', $where );
		}

		$query .= ' ORDER BY date ASC';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$results = $wpdb->get_results( $query, ARRAY_A );

		return $results ? $results : array();
	}

	/**
	 * Delete opening hours exception.
	 *
	 * @param string $date The date (Y-m-d format).
	 * @return int|false The number of rows deleted or false on failure.
	 */
	public static function delete_opening_hours_exception( $date ) {
		global $wpdb;
		$table = self::get_exceptions_table();

		return $wpdb->delete(
			$table,
			array( 'date' => $date ),
			array( '%s' )
		);
	}
}
