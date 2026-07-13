<?php
/**
 * Admin menu and routing.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Admin Menu class.
 *
 * Manages the restaurant manager admin menu and page routing.

 *
 * @class Admin_Menu
 */
class Admin_Menu {

	/**
	 * Constructor.
	 *
	 * Registers hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_init', array( $this, 'redirect_restaurant_staff' ) );
	}

	/**
	 * Register the admin menu.
	 *
	 * @return void
	 */
	public function register_menu() {
		// Main menu.
		add_menu_page(
			esc_html__( 'Restaurant Manager', 'restaurant-manager' ),
			esc_html__( 'Restaurant', 'restaurant-manager' ),
			'manage_restaurant_dashboard',
			'restaurant-manager',
			array( $this, 'render_dashboard' ),
			'dashicons-utensils',
			3
		);

		// Dashboard submenu.
		add_submenu_page(
			'restaurant-manager',
			esc_html__( 'Dashboard', 'restaurant-manager' ),
			esc_html__( 'Dashboard', 'restaurant-manager' ),
			'manage_restaurant_dashboard',
			'restaurant-manager',
			array( $this, 'render_dashboard' )
		);

		// Lunch Prices submenu.
		add_submenu_page(
			'restaurant-manager',
			esc_html__( 'Lunch Prices', 'restaurant-manager' ),
			esc_html__( 'Lunch Prices', 'restaurant-manager' ),
			'manage_restaurant_prices',
			'restaurant-manager-prices',
			array( $this, 'render_lunch_prices' )
		);

		// Menu Items submenu.
		add_submenu_page(
			'restaurant-manager',
			esc_html__( 'Menu Items', 'restaurant-manager' ),
			esc_html__( 'Menu Items', 'restaurant-manager' ),
			'manage_restaurant_menu',
			'restaurant-manager-menu',
			array( $this, 'render_menu_items' )
		);

		// Opening Hours submenu.
		add_submenu_page(
			'restaurant-manager',
			esc_html__( 'Opening Hours', 'restaurant-manager' ),
			esc_html__( 'Opening Hours', 'restaurant-manager' ),
			'manage_restaurant_hours',
			'restaurant-manager-hours',
			array( $this, 'render_opening_hours' )
		);

		// Notices submenu.
		add_submenu_page(
			'restaurant-manager',
			esc_html__( 'Notices', 'restaurant-manager' ),
			esc_html__( 'Notices', 'restaurant-manager' ),
			'manage_restaurant_notices',
			'restaurant-manager-notices',
			array( $this, 'render_notices' )
		);

		// Images submenu.
		add_submenu_page(
			'restaurant-manager',
			esc_html__( 'Images', 'restaurant-manager' ),
			esc_html__( 'Images', 'restaurant-manager' ),
			'manage_restaurant_images',
			'restaurant-manager-images',
			array( $this, 'render_images' )
		);

		// Settings submenu (only for admin).
		add_submenu_page(
			'restaurant-manager',
			esc_html__( 'Settings', 'restaurant-manager' ),
			esc_html__( 'Settings', 'restaurant-manager' ),
			'manage_options',
			'restaurant-manager-settings',
			array( $this, 'render_settings' )
		);
	}

	/**
	 * Redirect restaurant staff users to the dashboard.
	 *
	 * @return void
	 */
	public function redirect_restaurant_staff() {
		// Only apply to restaurant staff role.
		$user = wp_get_current_user();
		if ( empty( $user->roles ) || ! in_array( 'restaurant_staff', $user->roles, true ) ) {
			return;
		}

		// If not on restaurant manager page, redirect.
		if ( ! isset( $_GET['page'] ) || strpos( sanitize_text_field( wp_unslash( $_GET['page'] ) ), 'restaurant-manager' ) !== 0 ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_safe_remote_post(
				admin_url( 'admin.php?page=restaurant-manager' ),
				array( 'blocking' => false )
			);
		}
	}

	/**
	 * Render the dashboard page.
	 *
	 * @return void
	 */
	public function render_dashboard() {
		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_dashboard' ) ) {
			Security::die_error( esc_html__( 'Unauthorized access', 'restaurant-manager' ) );
		}
		?>
		<div class="restaurant-manager-page">
			<h1><?php esc_html_e( 'Restaurant Manager', 'restaurant-manager' ); ?></h1>
			<p><?php esc_html_e( 'Dashboard coming soon...', 'restaurant-manager' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Render the lunch prices page.
	 *
	 * @return void
	 */
	public function render_lunch_prices() {
		if ( ! Security::user_can( 'manage_restaurant_prices' ) ) {
			Security::die_error( esc_html__( 'Unauthorized access', 'restaurant-manager' ) );
		}
		?>
		<div class="restaurant-manager-page">
			<h1><?php esc_html_e( 'Lunch Prices', 'restaurant-manager' ); ?></h1>
			<p><?php esc_html_e( 'Lunch prices management coming soon...', 'restaurant-manager' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Render the menu items page.
	 *
	 * @return void
	 */
	public function render_menu_items() {
		if ( ! Security::user_can( 'manage_restaurant_menu' ) ) {
			Security::die_error( esc_html__( 'Unauthorized access', 'restaurant-manager' ) );
		}
		?>
		<div class="restaurant-manager-page">
			<h1><?php esc_html_e( 'Menu Items', 'restaurant-manager' ); ?></h1>
			<p><?php esc_html_e( 'Menu items management coming soon...', 'restaurant-manager' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Render the opening hours page.
	 *
	 * @return void
	 */
	public function render_opening_hours() {
		if ( ! Security::user_can( 'manage_restaurant_hours' ) ) {
			Security::die_error( esc_html__( 'Unauthorized access', 'restaurant-manager' ) );
		}
		?>
		<div class="restaurant-manager-page">
			<h1><?php esc_html_e( 'Opening Hours', 'restaurant-manager' ); ?></h1>
			<p><?php esc_html_e( 'Opening hours management coming soon...', 'restaurant-manager' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Render the notices page.
	 *
	 * @return void
	 */
	public function render_notices() {
		if ( ! Security::user_can( 'manage_restaurant_notices' ) ) {
			Security::die_error( esc_html__( 'Unauthorized access', 'restaurant-manager' ) );
		}
		?>
		<div class="restaurant-manager-page">
			<h1><?php esc_html_e( 'Notices', 'restaurant-manager' ); ?></h1>
			<p><?php esc_html_e( 'Notices management coming soon...', 'restaurant-manager' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Render the images page.
	 *
	 * @return void
	 */
	public function render_images() {
		if ( ! Security::user_can( 'manage_restaurant_images' ) ) {
			Security::die_error( esc_html__( 'Unauthorized access', 'restaurant-manager' ) );
		}
		?>
		<div class="restaurant-manager-page">
			<h1><?php esc_html_e( 'Images', 'restaurant-manager' ); ?></h1>
			<p><?php esc_html_e( 'Images management coming soon...', 'restaurant-manager' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Render the settings page (admin only).
	 *
	 * @return void
	 */
	public function render_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			Security::die_error( esc_html__( 'Unauthorized access', 'restaurant-manager' ) );
		}
		?>
		<div class="restaurant-manager-page">
			<h1><?php esc_html_e( 'Settings', 'restaurant-manager' ); ?></h1>
			<p><?php esc_html_e( 'Settings coming soon...', 'restaurant-manager' ); ?></p>
		</div>
		<?php
	}
}
