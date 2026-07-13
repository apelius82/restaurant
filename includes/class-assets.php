<?php
/**
 * Asset enqueuing and management.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Assets class.
 *
 * Handles CSS and JavaScript enqueuing for both admin and public areas.
 *
 * @class Assets
 */
class Assets {

	/**
	 * Enqueue admin assets.
	 *
	 * @return void
	 */
	public static function enqueue_admin_assets() {
		// Only enqueue on restaurant manager pages.
		if ( ! self::is_restaurant_manager_page() ) {
			return;
		}

		// Enqueue admin CSS.
		wp_enqueue_style(
			'restaurant-manager-admin',
			RESTAURANT_MANAGER_URL . 'assets/css/admin.css',
			array(),
			RESTAURANT_MANAGER_VERSION
		);

		// Enqueue admin mobile CSS.
		wp_enqueue_style(
			'restaurant-manager-admin-mobile',
			RESTAURANT_MANAGER_URL . 'assets/css/admin-mobile.css',
			array( 'restaurant-manager-admin' ),
			RESTAURANT_MANAGER_VERSION
		);

		// Enqueue admin JS.
		wp_enqueue_script(
			'restaurant-manager-admin',
			RESTAURANT_MANAGER_URL . 'assets/js/admin.js',
			array( 'wp-i18n' ),
			RESTAURANT_MANAGER_VERSION,
			true
		);

		// Localize admin script.
		wp_localize_script(
			'restaurant-manager-admin',
			'restaurantManagerAdmin',
			array(
				'nonce'        => wp_create_nonce( 'restaurant_manager_admin' ),
				'restUrl'      => rest_url( 'restaurant-manager/v1/' ),
				'restNonce'    => wp_create_nonce( 'wp_rest' ),
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'i18n'         => self::get_i18n_strings(),
			)
		);
	}

	/**
	 * Enqueue public assets.
	 *
	 * @return void
	 */
	public static function enqueue_public_assets() {
		// Enqueue public CSS.
		wp_enqueue_style(
			'restaurant-manager-public',
			RESTAURANT_MANAGER_URL . 'assets/css/public.css',
			array(),
			RESTAURANT_MANAGER_VERSION
		);

		// Enqueue public JS.
		wp_enqueue_script(
			'restaurant-manager-public',
			RESTAURANT_MANAGER_URL . 'assets/js/public.js',
			array( 'wp-i18n' ),
			RESTAURANT_MANAGER_VERSION,
			true
		);
	}

	/**
	 * Check if we're on a restaurant manager page.
	 *
	 * @return bool
	 */
	private static function is_restaurant_manager_page() {
		if ( ! is_admin() ) {
			return false;
		}

		// Check the page parameter.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		return strpos( $page, 'restaurant-manager' ) === 0;
	}

	/**
	 * Get i18n strings for JavaScript.
	 *
	 * @return array
	 */
	private static function get_i18n_strings() {
		return array(
			'saved'        => esc_html__( 'Saved successfully', 'restaurant-manager' ),
			'error'        => esc_html__( 'An error occurred', 'restaurant-manager' ),
			'loading'      => esc_html__( 'Loading...', 'restaurant-manager' ),
			'deleteConfirm' => esc_html__( 'Are you sure?', 'restaurant-manager' ),
		);
	}
}
