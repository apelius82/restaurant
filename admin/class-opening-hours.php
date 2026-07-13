<?php
/**
 * Opening Hours management.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Opening Hours class.
 *
 * Manages opening hours and exceptions.
 *
 * @class Opening_Hours
 */
class Opening_Hours {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_init', array( $this, 'handle_form_submit' ) );
		add_action( 'wp_ajax_restaurant_add_exception', array( $this, 'ajax_add_exception' ) );
		add_action( 'wp_ajax_restaurant_delete_exception', array( $this, 'ajax_delete_exception' ) );
	}

	/**
	 * Handle opening hours form submission.
	 *
	 * @return void
	 */
	public function handle_form_submit() {
		// Only on opening hours page.
		if ( ! isset( $_GET['page'] ) || 'restaurant-manager-hours' !== sanitize_text_field( wp_unslash( $_GET['page'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		// Only on POST.
		if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
			return;
		}

		// Verify nonce.
		if ( ! isset( $_POST['restaurant_opening_hours_nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['restaurant_opening_hours_nonce'] ) ), 'restaurant_opening_hours' ) ) {
			return;
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_hours' ) ) {
			return;
		}

		// Build hours array.
		$hours = array();
		$days  = array( 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday' );

		foreach ( $days as $day ) {
			$open_key   = 'hours_' . $day . '_open';
			$close_key  = 'hours_' . $day . '_close';
			$closed_key = 'hours_' . $day . '_closed';
			$note_key   = 'hours_' . $day . '_note';

			$is_closed = isset( $_POST[ $closed_key ] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$open_time = isset( $_POST[ $open_key ] ) ? Security::sanitize_text( wp_unslash( $_POST[ $open_key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$close_time = isset( $_POST[ $close_key ] ) ? Security::sanitize_text( wp_unslash( $_POST[ $close_key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$note      = isset( $_POST[ $note_key ] ) ? Security::sanitize_text( wp_unslash( $_POST[ $note_key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

			$hours[ $day ] = array(
				'open'   => $open_time,
				'close'  => $close_time,
				'closed' => $is_closed,
				'note'   => $note,
			);
		}

		// Update via Data_Manager.
		if ( Data_Manager::update_opening_hours( $hours ) ) {
			// Set success message.
			set_transient( 'restaurant_opening_hours_updated', true, 10 );
			wp_safe_redirect( admin_url( 'admin.php?page=restaurant-manager-hours' ) );
			exit;
		}
	}

	/**
	 * Add opening hours exception via AJAX.
	 *
	 * @return void
	 */
	public function ajax_add_exception() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'restaurant_opening_hours' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid request', 'restaurant-manager' ) ), 403 );
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_hours' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized', 'restaurant-manager' ) ), 403 );
		}

		$date       = isset( $_POST['date'] ) ? Security::sanitize_text( wp_unslash( $_POST['date'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$open_time  = isset( $_POST['open_time'] ) ? Security::sanitize_text( wp_unslash( $_POST['open_time'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$close_time = isset( $_POST['close_time'] ) ? Security::sanitize_text( wp_unslash( $_POST['close_time'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$is_closed  = isset( $_POST['is_closed'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$message    = isset( $_POST['message'] ) ? Security::sanitize_text( wp_unslash( $_POST['message'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

		if ( empty( $date ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Date is required', 'restaurant-manager' ) ), 400 );
		}

		$result = Database_Manager::add_opening_hours_exception(
			$date,
			$open_time,
			$close_time,
			$is_closed,
			$message
		);

		if ( false === $result ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Failed to add exception', 'restaurant-manager' ) ), 500 );
		}

		wp_send_json_success( array(
			'message' => esc_html__( 'Exception added', 'restaurant-manager' ),
		) );
	}

	/**
	 * Delete opening hours exception via AJAX.
	 *
	 * @return void
	 */
	public function ajax_delete_exception() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'restaurant_opening_hours' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid request', 'restaurant-manager' ) ), 403 );
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_hours' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized', 'restaurant-manager' ) ), 403 );
		}

		$date = isset( $_POST['date'] ) ? Security::sanitize_text( wp_unslash( $_POST['date'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

		if ( empty( $date ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Date is required', 'restaurant-manager' ) ), 400 );
		}

		$result = Database_Manager::delete_opening_hours_exception( $date );

		if ( ! $result ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Failed to delete exception', 'restaurant-manager' ) ), 500 );
		}

		wp_send_json_success( array(
			'message' => esc_html__( 'Exception deleted', 'restaurant-manager' ),
		) );
	}
}
