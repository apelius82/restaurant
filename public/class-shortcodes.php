<?php
/**
 * Shortcodes registration.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Shortcodes class.
 *
 * Registers and manages all shortcodes.
 *
 * @class Shortcodes
 */
class Shortcodes {

	/**
	 * Constructor.
	 *
	 * Registers shortcodes on init.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_shortcodes' ), 11 );
	}

	/**
	 * Register all shortcodes.
	 *
	 * @return void
	 */
	public function register_shortcodes() {
		add_shortcode( 'restaurant_lunch_prices', array( $this, 'lunch_prices_shortcode' ) );
		add_shortcode( 'restaurant_menu', array( $this, 'menu_shortcode' ) );
		add_shortcode( 'restaurant_opening_hours', array( $this, 'opening_hours_shortcode' ) );
		add_shortcode( 'restaurant_notices', array( $this, 'notices_shortcode' ) );
	}

	/**
	 * Lunch prices shortcode.
	 *
	 * Usage: [restaurant_lunch_prices]
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string The shortcode output.
	 */
	public function lunch_prices_shortcode( $atts ) {
		Assets::enqueue_public_assets();

		// Get template.
		$template = RESTAURANT_MANAGER_DIR . 'public/templates/lunch-prices.php';

		if ( ! file_exists( $template ) ) {
			return '';
		}

		ob_start();
		include $template;
		return ob_get_clean();
	}

	/**
	 * Menu shortcode.
	 *
	 * Usage: [restaurant_menu category="main-dishes"]
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string The shortcode output.
	 */
	public function menu_shortcode( $atts ) {
		Assets::enqueue_public_assets();

		$atts = shortcode_atts(
			array(
				'category' => '',
				'limit'    => -1,
			),
			$atts
		);

		$template = RESTAURANT_MANAGER_DIR . 'public/templates/menu-items.php';

		if ( ! file_exists( $template ) ) {
			return '';
		}

		ob_start();
		include $template;
		return ob_get_clean();
	}

	/**
	 * Opening hours shortcode.
	 *
	 * Usage: [restaurant_opening_hours]
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string The shortcode output.
	 */
	public function opening_hours_shortcode( $atts ) {
		Assets::enqueue_public_assets();

		$template = RESTAURANT_MANAGER_DIR . 'public/templates/opening-hours.php';

		if ( ! file_exists( $template ) ) {
			return '';
		}

		ob_start();
		include $template;
		return ob_get_clean();
	}

	/**
	 * Notices shortcode.
	 *
	 * Usage: [restaurant_notices]
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string The shortcode output.
	 */
	public function notices_shortcode( $atts ) {
		Assets::enqueue_public_assets();

		$template = RESTAURANT_MANAGER_DIR . 'public/templates/notices.php';

		if ( ! file_exists( $template ) ) {
			return '';
		}

		ob_start();
		include $template;
		return ob_get_clean();
	}
}
