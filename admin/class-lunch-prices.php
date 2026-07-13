<?php
/**
 * Lunch Prices management.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Lunch Prices class.
 *
 * Manages lunch price data and forms.
 *
 * @class Lunch_Prices
 */
class Lunch_Prices {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_init', array( $this, 'handle_form_submit' ) );
	}

	/**
	 * Handle form submission.
	 *
	 * @return void
	 */
	public function handle_form_submit() {
		// Only on lunch prices page.
		if ( ! isset( $_GET['page'] ) || 'restaurant-manager-prices' !== sanitize_text_field( wp_unslash( $_GET['page'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		// Only on POST.
		if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
			return;
		}

		// Verify nonce.
		if ( ! isset( $_POST['restaurant_lunch_prices_nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['restaurant_lunch_prices_nonce'] ) ), 'restaurant_lunch_prices' ) ) {
			return;
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_prices' ) ) {
			return;
		}

		// Prepare data.
		$data = array(
			'price'         => isset( $_POST['lunch_price'] ) ? Security::sanitize_float( wp_unslash( $_POST['lunch_price'] ) ) : 0, // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'soup_price'    => isset( $_POST['lunch_soup_price'] ) ? Security::sanitize_float( wp_unslash( $_POST['lunch_soup_price'] ) ) : 0, // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'kids_price'    => isset( $_POST['lunch_kids_price'] ) ? Security::sanitize_float( wp_unslash( $_POST['lunch_kids_price'] ) ) : 0, // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'kids_text'     => isset( $_POST['lunch_kids_text'] ) ? Security::sanitize_text( wp_unslash( $_POST['lunch_kids_text'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'time'          => isset( $_POST['lunch_time'] ) ? Security::sanitize_text( wp_unslash( $_POST['lunch_time'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'description'   => isset( $_POST['lunch_description'] ) ? Security::sanitize_post_content( wp_unslash( $_POST['lunch_description'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'visible'       => isset( $_POST['lunch_visible'] ), // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'sold_out'      => isset( $_POST['lunch_sold_out'] ), // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'sold_out_text' => isset( $_POST['lunch_sold_out_text'] ) ? Security::sanitize_text( wp_unslash( $_POST['lunch_sold_out_text'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'nonce'         => sanitize_text_field( wp_unslash( $_POST['restaurant_lunch_prices_nonce'] ) ), // phpcs:ignore WordPress.Security.NonceVerification.Missing
		);

		// Update via Data_Manager.
		if ( Data_Manager::update_lunch_prices( $data ) ) {
			// Set success message.
			set_transient( 'restaurant_lunch_prices_updated', true, 10 );
			wp_safe_redirect( admin_url( 'admin.php?page=restaurant-manager-prices' ) );
			exit;
		}
	}
}
