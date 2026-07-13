<?php
/**
 * Notices management.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Notices class.
 *
 * Manages restaurant notices with time-based visibility.
 *
 * @class Notices
 */
class Notices {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'wp_ajax_restaurant_add_notice', array( $this, 'ajax_add_notice' ) );
		add_action( 'wp_ajax_restaurant_update_notice', array( $this, 'ajax_update_notice' ) );
		add_action( 'wp_ajax_restaurant_delete_notice', array( $this, 'ajax_delete_notice' ) );
		add_action( 'wp_ajax_restaurant_get_notices', array( $this, 'ajax_get_notices' ) );
	}

	/**
	 * Add a notice via AJAX.
	 *
	 * @return void
	 */
	public function ajax_add_notice() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'restaurant_notices' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid request', 'restaurant-manager' ) ), 403 );
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_notices' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized', 'restaurant-manager' ) ), 403 );
		}

		// Get posted data.
		$data = array(
			'title'       => isset( $_POST['title'] ) ? Security::sanitize_text( wp_unslash( $_POST['title'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'content'     => isset( $_POST['content'] ) ? Security::sanitize_post_content( wp_unslash( $_POST['content'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'type'        => isset( $_POST['type'] ) ? Security::sanitize_text( wp_unslash( $_POST['type'] ) ) : 'info', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'start_date'  => isset( $_POST['start_date'] ) ? Security::sanitize_text( wp_unslash( $_POST['start_date'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'start_time'  => isset( $_POST['start_time'] ) ? Security::sanitize_text( wp_unslash( $_POST['start_time'] ) ) : '00:00', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'end_date'    => isset( $_POST['end_date'] ) ? Security::sanitize_text( wp_unslash( $_POST['end_date'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'end_time'    => isset( $_POST['end_time'] ) ? Security::sanitize_text( wp_unslash( $_POST['end_time'] ) ) : '23:59', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'button_text' => isset( $_POST['button_text'] ) ? Security::sanitize_text( wp_unslash( $_POST['button_text'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'button_url'  => isset( $_POST['button_url'] ) ? Security::sanitize_url( wp_unslash( $_POST['button_url'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
		);

		// Validate required fields.
		if ( empty( $data['title'] ) || empty( $data['start_date'] ) || empty( $data['end_date'] ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Title, start date, and end date are required', 'restaurant-manager' ) ), 400 );
		}

		// Create post.
		$post_id = wp_insert_post( array(
			'post_type'    => 'restaurant_notice',
			'post_title'   => $data['title'],
			'post_content' => $data['content'],
			'post_status'  => 'publish',
			'post_author'  => get_current_user_id(),
		) );

		if ( is_wp_error( $post_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Failed to create notice', 'restaurant-manager' ) ), 500 );
		}

		// Set meta.
		update_post_meta( $post_id, '_notice_type', $data['type'] );
		update_post_meta( $post_id, '_notice_start_date', $data['start_date'] . ' ' . $data['start_time'] . ':00' );
		update_post_meta( $post_id, '_notice_end_date', $data['end_date'] . ' ' . $data['end_time'] . ':00' );
		update_post_meta( $post_id, '_button_text', $data['button_text'] );
		update_post_meta( $post_id, '_button_url', $data['button_url'] );

		// Log change.
		Database_Manager::log_change(
			'notice_added',
			'notice',
			$post_id,
			null,
			$data
		);

		wp_send_json_success( array(
			'message' => esc_html__( 'Notice added', 'restaurant-manager' ),
			'item_id' => $post_id,
		) );
	}

	/**
	 * Update a notice via AJAX.
	 *
	 * @return void
	 */
	public function ajax_update_notice() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'restaurant_notices' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid request', 'restaurant-manager' ) ), 403 );
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_notices' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized', 'restaurant-manager' ) ), 403 );
		}

		$post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing

		if ( ! $post_id ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid notice ID', 'restaurant-manager' ) ), 400 );
		}

		// Get posted data.
		$data = array(
			'title'       => isset( $_POST['title'] ) ? Security::sanitize_text( wp_unslash( $_POST['title'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'content'     => isset( $_POST['content'] ) ? Security::sanitize_post_content( wp_unslash( $_POST['content'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'type'        => isset( $_POST['type'] ) ? Security::sanitize_text( wp_unslash( $_POST['type'] ) ) : 'info', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'start_date'  => isset( $_POST['start_date'] ) ? Security::sanitize_text( wp_unslash( $_POST['start_date'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'start_time'  => isset( $_POST['start_time'] ) ? Security::sanitize_text( wp_unslash( $_POST['start_time'] ) ) : '00:00', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'end_date'    => isset( $_POST['end_date'] ) ? Security::sanitize_text( wp_unslash( $_POST['end_date'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'end_time'    => isset( $_POST['end_time'] ) ? Security::sanitize_text( wp_unslash( $_POST['end_time'] ) ) : '23:59', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'button_text' => isset( $_POST['button_text'] ) ? Security::sanitize_text( wp_unslash( $_POST['button_text'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'button_url'  => isset( $_POST['button_url'] ) ? Security::sanitize_url( wp_unslash( $_POST['button_url'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
		);

		// Update post.
		wp_update_post( array(
			'ID'           => $post_id,
			'post_title'   => $data['title'],
			'post_content' => $data['content'],
		) );

		// Update meta.
		update_post_meta( $post_id, '_notice_type', $data['type'] );
		update_post_meta( $post_id, '_notice_start_date', $data['start_date'] . ' ' . $data['start_time'] . ':00' );
		update_post_meta( $post_id, '_notice_end_date', $data['end_date'] . ' ' . $data['end_time'] . ':00' );
		update_post_meta( $post_id, '_button_text', $data['button_text'] );
		update_post_meta( $post_id, '_button_url', $data['button_url'] );

		// Log change.
		Database_Manager::log_change(
			'notice_updated',
			'notice',
			$post_id,
			array(),
			$data
		);

		wp_send_json_success( array(
			'message' => esc_html__( 'Notice updated', 'restaurant-manager' ),
		) );
	}

	/**
	 * Delete a notice via AJAX.
	 *
	 * @return void
	 */
	public function ajax_delete_notice() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'restaurant_notices' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid request', 'restaurant-manager' ) ), 403 );
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_notices' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized', 'restaurant-manager' ) ), 403 );
		}

		$post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing

		if ( ! $post_id ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid notice ID', 'restaurant-manager' ) ), 400 );
		}

		// Delete post.
		wp_delete_post( $post_id, true );

		// Log change.
		Database_Manager::log_change(
			'notice_deleted',
			'notice',
			$post_id,
			array(),
			null
		);

		wp_send_json_success( array(
			'message' => esc_html__( 'Notice deleted', 'restaurant-manager' ),
		) );
	}

	/**
	 * Get notices via AJAX.
	 *
	 * @return void
	 */
	public function ajax_get_notices() {
		// No nonce needed for public data.
		$notices = Data_Manager::get_active_notices();
		wp_send_json_success( array( 'notices' => $notices ) );
	}
}
