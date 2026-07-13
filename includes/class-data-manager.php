<?php
/**
 * Data management and retrieval.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Data Manager class.
 *
 * Provides public API for retrieving and managing restaurant data.
 * This is the main interface for accessing plugin data from themes and shortcodes.
 *
 * @class Data_Manager
 */
class Data_Manager {

	/**
	 * Get lunch prices.
	 *
	 * @return array Array of lunch price data.
	 */
	public static function get_lunch_prices() {
		return array(
			'price'         => get_option( 'restaurant_lunch_price', '0.00' ),
			'soup_price'    => get_option( 'restaurant_lunch_soup_price', '0.00' ),
			'kids_price'    => get_option( 'restaurant_lunch_kids_price', '0.00' ),
			'kids_text'     => get_option( 'restaurant_lunch_kids_text', '' ),
			'time'          => get_option( 'restaurant_lunch_time', '' ),
			'description'   => get_option( 'restaurant_lunch_description', '' ),
			'visible'       => (bool) get_option( 'restaurant_lunch_visible', true ),
			'sold_out'      => (bool) get_option( 'restaurant_lunch_sold_out', false ),
			'sold_out_text' => get_option( 'restaurant_lunch_sold_out_text', '' ),
		);
	}

	/**
	 * Update lunch prices.
	 *
	 * @param array $data The lunch price data.
	 * @return bool True on success, false on failure.
	 */
	public static function update_lunch_prices( $data ) {
		// Verify nonce.
		if ( ! isset( $data['nonce'] ) || ! Security::verify_nonce( $data['nonce'] ) ) {
			return false;
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_prices' ) ) {
			return false;
		}

		// Store old values for changelog.
		$old_values = self::get_lunch_prices();

		// Update options.
		update_option( 'restaurant_lunch_price', Security::sanitize_float( $data['price'] ?? 0 ) );
		update_option( 'restaurant_lunch_soup_price', Security::sanitize_float( $data['soup_price'] ?? 0 ) );
		update_option( 'restaurant_lunch_kids_price', Security::sanitize_float( $data['kids_price'] ?? 0 ) );
		update_option( 'restaurant_lunch_kids_text', Security::sanitize_text( $data['kids_text'] ?? '' ) );
		update_option( 'restaurant_lunch_time', Security::sanitize_text( $data['time'] ?? '' ) );
		update_option( 'restaurant_lunch_description', Security::sanitize_post_content( $data['description'] ?? '' ) );
		update_option( 'restaurant_lunch_visible', isset( $data['visible'] ) ? 1 : 0 );
		update_option( 'restaurant_lunch_sold_out', isset( $data['sold_out'] ) ? 1 : 0 );
		update_option( 'restaurant_lunch_sold_out_text', Security::sanitize_text( $data['sold_out_text'] ?? '' ) );

		// Log the change.
		Database_Manager::log_change(
			'lunch_prices_changed',
			'lunch_prices',
			'lunch_prices',
			$old_values,
			self::get_lunch_prices()
		);

		return true;
	}

	/**
	 * Get menu items with optional filtering.
	 *
	 * @param array $args Optional query arguments.
	 * @return array Array of menu items.
	 */
	public static function get_menu_items( $args = array() ) {
		$defaults = array(
			'post_type'      => 'restaurant_menu_item',
			'posts_per_page' => -1,
			'orderby'        => 'meta_value_num',
			'meta_key'       => '_menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		);

		$args  = wp_parse_args( $args, $defaults );
		$query = new \WP_Query( $args );

		$items = array();
		foreach ( $query->posts as $post ) {
			$items[] = self::format_menu_item( $post );
		}

		return $items;
	}

	/**
	 * Format menu item data.
	 *
	 * @param \WP_Post $post The post object.
	 * @return array Formatted menu item data.
	 */
	private static function format_menu_item( $post ) {
		$categories = wp_get_object_terms( $post->ID, 'restaurant_menu_category', array( 'fields' => 'ids' ) );
		$allergens  = json_decode( get_post_meta( $post->ID, '_allergens', true ), true ) ?? array();
		$badges     = json_decode( get_post_meta( $post->ID, '_badges', true ), true ) ?? array();

		return array(
			'id'          => $post->ID,
			'name'        => $post->post_title,
			'description' => $post->post_content,
			'price'       => (float) get_post_meta( $post->ID, '_price', true ),
			'categories'  => $categories,
			'allergens'   => $allergens,
			'badges'      => $badges,
			'visible'     => $post->post_status === 'publish',
			'menu_order'  => (int) get_post_meta( $post->ID, '_menu_order', true ),
			'image_id'    => (int) get_post_thumbnail_id( $post->ID ),
		);
	}

	/**
	 * Get opening hours.
	 *
	 * @return array Array of opening hours for each day.
	 */
	public static function get_opening_hours() {
		$hours = get_option( 'restaurant_opening_hours' );
		return $hours ? json_decode( $hours, true ) : array();
	}

	/**
	 * Update opening hours.
	 *
	 * @param array $hours The opening hours data.
	 * @return bool True on success, false on failure.
	 */
	public static function update_opening_hours( $hours ) {
		// Verify capability.
		if ( ! Security::user_can( 'manage_restaurant_hours' ) ) {
			return false;
		}

		// Store old values for changelog.
		$old_hours = self::get_opening_hours();

		// Update option.
		update_option( 'restaurant_opening_hours', wp_json_encode( $hours ) );

		// Log the change.
		Database_Manager::log_change(
			'opening_hours_changed',
			'opening_hours',
			'opening_hours',
			$old_hours,
			$hours
		);

		return true;
	}

	/**
	 * Check if restaurant is currently open.
	 *
	 * @return array Status information (status, message).
	 */
	public static function is_open_now() {
		$hours       = self::get_opening_hours();
		$timezone    = wp_timezone();
		$current_date = new \DateTime( 'now', $timezone );
		$today       = strtolower( $current_date->format( 'l' ) );
		$current_time = $current_date->format( 'H:i' );

		// Check for exception.
		$exception = Database_Manager::get_opening_hours_exception( $current_date->format( 'Y-m-d' ) );
		if ( $exception ) {
			if ( $exception['is_closed'] ) {
				return array(
					'status'  => 'closed',
					'message' => $exception['message'] ?? esc_html__( 'Closed today', 'restaurant-manager' ),
				);
			}
			if ( $exception['open_time'] && $exception['close_time'] ) {
				return self::check_time_range( $current_time, $exception['open_time'], $exception['close_time'] );
			}
		}

		// Check regular hours.
		if ( ! isset( $hours[ $today ] ) ) {
			return array(
				'status'  => 'closed',
				'message' => esc_html__( 'No information available', 'restaurant-manager' ),
			);
		}

		$day_hours = $hours[ $today ];
		if ( $day_hours['closed'] ) {
			return array(
				'status'  => 'closed',
				'message' => $day_hours['note'] ?? esc_html__( 'Closed', 'restaurant-manager' ),
			);
		}

		return self::check_time_range( $current_time, $day_hours['open'], $day_hours['close'] );
	}

	/**
	 * Check if current time falls within a range.
	 *
	 * @param string $current_time Current time in H:i format.
	 * @param string $open_time Opening time in H:i format.
	 * @param string $close_time Closing time in H:i format.
	 * @return array Status information.
	 */
	private static function check_time_range( $current_time, $open_time, $close_time ) {
		if ( $current_time >= $open_time && $current_time < $close_time ) {
			return array(
				'status'  => 'open',
				'message' => sprintf(
					// Translators: %s is the closing time.
					esc_html__( 'Open until %s', 'restaurant-manager' ),
					$close_time
				),
			);
		} elseif ( $current_time < $open_time ) {
			return array(
				'status'  => 'opening_later',
				'message' => sprintf(
					// Translators: %s is the opening time.
					esc_html__( 'Opens at %s', 'restaurant-manager' ),
					$open_time
				),
			);
		} else {
			return array(
				'status'  => 'closed',
				'message' => esc_html__( 'Closed', 'restaurant-manager' ),
			);
		}
	}

	/**
	 * Get active notices.
	 *
	 * @return array Array of active notice posts.
	 */
	public static function get_active_notices() {
		$timezone = wp_timezone();
		$now      = new \DateTime( 'now', $timezone );
		$now_str  = $now->format( 'Y-m-d H:i:s' );

		args = array(
			'post_type'      => 'restaurant_notice',
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'post_status'    => 'publish',
			'meta_query'     => array(
				'relation' => 'AND',
				array(
					'key'     => '_notice_start_date',
					'value'   => $now_str,
					'compare' => '<=',
					'type'    => 'DATETIME',
				),
				array(
					'key'     => '_notice_end_date',
					'value'   => $now_str,
					'compare' => '>=',
					'type'    => 'DATETIME',
				),
			),
		);

		$query = new \WP_Query( $args );

		$notices = array();
		foreach ( $query->posts as $post ) {
			$notices[] = self::format_notice( $post );
		}

		return $notices;
	}

	/**
	 * Format notice data.
	 *
	 * @param \WP_Post $post The post object.
	 * @return array Formatted notice data.
	 */
	private static function format_notice( $post ) {
		return array(
			'id'        => $post->ID,
			'title'     => $post->post_title,
			'content'   => $post->post_content,
			'type'      => get_post_meta( $post->ID, '_notice_type', true ),
			'button_text' => get_post_meta( $post->ID, '_button_text', true ),
			'button_url'  => get_post_meta( $post->ID, '_button_url', true ),
		);
	}
}
