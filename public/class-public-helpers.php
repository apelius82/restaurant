<?php
/**
 * Public helper functions and API.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Public Helpers class.
 *
 * Provides convenient helper functions for themes and shortcodes.
 *
 * @class Public_Helpers
 */
class Public_Helpers {

	/**
	 * Get lunch prices.
	 *
	 * @return array Array of lunch prices.
	 */
	public static function get_lunch_prices() {
		return Data_Manager::get_lunch_prices();
	}

	/**
	 * Get menu items.
	 *
	 * @param array $args Optional query arguments.
	 * @return array Array of menu items.
	 */
	public static function get_menu_items( $args = array() ) {
		return Data_Manager::get_menu_items( $args );
	}

	/**
	 * Get menu items by category.
	 *
	 * @param string $category_slug The category slug.
	 * @return array Array of menu items in that category.
	 */
	public static function get_menu_items_by_category( $category_slug ) {
		$category = get_term_by( 'slug', $category_slug, 'restaurant_menu_category' );

		if ( ! $category ) {
			return array();
		}

		return Data_Manager::get_menu_items( array(
			'tax_query' => array(
				array(
					'taxonomy' => 'restaurant_menu_category',
					'field'    => 'term_id',
					'terms'    => $category->term_id,
				),
			),
		) );
	}

	/**
	 * Get opening hours.
	 *
	 * @return array Array of opening hours.
	 */
	public static function get_opening_hours() {
		return Data_Manager::get_opening_hours();
	}

	/**
	 * Check if restaurant is open now.
	 *
	 * @return array Status information.
	 */
	public static function is_open_now() {
		return Data_Manager::is_open_now();
	}

	/**
	 * Get active notices.
	 *
	 * @return array Array of active notices.
	 */
	public static function get_active_notices() {
		return Data_Manager::get_active_notices();
	}

	/**
	 * Get menu categories.
	 *
	 * @return array Array of category terms.
	 */
	public static function get_menu_categories() {
		return get_terms( array(
			'taxonomy'   => 'restaurant_menu_category',
			'hide_empty' => false,
		) );
	}

	/**
	 * Display lunch prices.
	 *
	 * @return void
	 */
	public static function display_lunch_prices() {
		echo do_shortcode( '[restaurant_lunch_prices]' );
	}

	/**
	 * Display menu.
	 *
	 * @param string $category Optional category slug.
	 * @return void
	 */
	public static function display_menu( $category = '' ) {
		if ( ! empty( $category ) ) {
			echo do_shortcode( '[restaurant_menu category="' . esc_attr( $category ) . '"]' );
		} else {
			echo do_shortcode( '[restaurant_menu]' );
		}
	}

	/**
	 * Display opening hours.
	 *
	 * @return void
	 */
	public static function display_opening_hours() {
		echo do_shortcode( '[restaurant_opening_hours]' );
	}

	/**
	 * Display notices.
	 *
	 * @return void
	 */
	public static function display_notices() {
		echo do_shortcode( '[restaurant_notices]' );
	}
}
