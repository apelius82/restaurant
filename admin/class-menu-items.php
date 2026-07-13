<?php
/**
 * Menu Items management.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Menu Items class.
 *
 * Manages menu item CRUD operations and form handling.
 *
 * @class Menu_Items
 */
class Menu_Items {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'wp_ajax_restaurant_add_menu_item', array( $this, 'ajax_add_menu_item' ) );
		add_action( 'wp_ajax_restaurant_update_menu_item', array( $this, 'ajax_update_menu_item' ) );
		add_action( 'wp_ajax_restaurant_delete_menu_item', array( $this, 'ajax_delete_menu_item' ) );
		add_action( 'wp_ajax_restaurant_toggle_menu_item_visibility', array( $this, 'ajax_toggle_visibility' ) );
		add_action( 'wp_ajax_restaurant_reorder_menu_items', array( $this, 'ajax_reorder_items' ) );
	}

	/**
	 * Add a menu item via AJAX.
	 *
	 * @return void
	 */
	public function ajax_add_menu_item() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'restaurant_menu_items' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid request', 'restaurant-manager' ) ), 403 );
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_menu' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized', 'restaurant-manager' ) ), 403 );
		}

		// Get posted data.
		$data = array(
			'name'        => isset( $_POST['name'] ) ? Security::sanitize_text( wp_unslash( $_POST['name'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'description' => isset( $_POST['description'] ) ? Security::sanitize_post_content( wp_unslash( $_POST['description'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'price'       => isset( $_POST['price'] ) ? Security::sanitize_float( wp_unslash( $_POST['price'] ) ) : 0, // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'categories'  => isset( $_POST['categories'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['categories'] ) ) : array(), // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'allergens'   => isset( $_POST['allergens'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['allergens'] ) ) : array(), // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'badges'      => isset( $_POST['badges'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['badges'] ) ) : array(), // phpcs:ignore WordPress.Security.NonceVerification.Missing
		);

		// Validate required fields.
		if ( empty( $data['name'] ) || empty( $data['price'] ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Name and price are required', 'restaurant-manager' ) ), 400 );
		}

		// Create post.
		$post_id = wp_insert_post( array(
			'post_type'    => 'restaurant_menu_item',
			'post_title'   => $data['name'],
			'post_content' => $data['description'],
			'post_status'  => 'publish',
			'post_author'  => get_current_user_id(),
		) );

		if ( is_wp_error( $post_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Failed to create menu item', 'restaurant-manager' ) ), 500 );
		}

		// Set price.
		update_post_meta( $post_id, '_price', $data['price'] );
		update_post_meta( $post_id, '_allergens', wp_json_encode( $data['allergens'] ) );
		update_post_meta( $post_id, '_badges', wp_json_encode( $data['badges'] ) );

		// Set menu order.
		$max_order = $this->get_max_menu_order();
		update_post_meta( $post_id, '_menu_order', $max_order + 1 );

		// Set categories.
		if ( ! empty( $data['categories'] ) ) {
			wp_set_object_terms( $post_id, $data['categories'], 'restaurant_menu_category' );
		}

		// Log change.
		Database_Manager::log_change(
			'menu_item_added',
			'menu_item',
			$post_id,
			null,
			$data
		);

		wp_send_json_success( array(
			'message' => esc_html__( 'Menu item added', 'restaurant-manager' ),
			'item_id' => $post_id,
		) );
	}

	/**
	 * Update a menu item via AJAX.
	 *
	 * @return void
	 */
	public function ajax_update_menu_item() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'restaurant_menu_items' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid request', 'restaurant-manager' ) ), 403 );
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_menu' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized', 'restaurant-manager' ) ), 403 );
		}

		$post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing

		if ( ! $post_id ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid item ID', 'restaurant-manager' ) ), 400 );
		}

		// Get old data for logging.
		$old_data = Data_Manager::format_menu_item( get_post( $post_id ) );

		// Get posted data.
		$data = array(
			'name'        => isset( $_POST['name'] ) ? Security::sanitize_text( wp_unslash( $_POST['name'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'description' => isset( $_POST['description'] ) ? Security::sanitize_post_content( wp_unslash( $_POST['description'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'price'       => isset( $_POST['price'] ) ? Security::sanitize_float( wp_unslash( $_POST['price'] ) ) : 0, // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'categories'  => isset( $_POST['categories'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['categories'] ) ) : array(), // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'allergens'   => isset( $_POST['allergens'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['allergens'] ) ) : array(), // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'badges'      => isset( $_POST['badges'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['badges'] ) ) : array(), // phpcs:ignore WordPress.Security.NonceVerification.Missing
		);

		// Update post.
		wp_update_post( array(
			'ID'           => $post_id,
			'post_title'   => $data['name'],
			'post_content' => $data['description'],
		) );

		// Update meta.
		update_post_meta( $post_id, '_price', $data['price'] );
		update_post_meta( $post_id, '_allergens', wp_json_encode( $data['allergens'] ) );
		update_post_meta( $post_id, '_badges', wp_json_encode( $data['badges'] ) );

		// Update categories.
		wp_set_object_terms( $post_id, $data['categories'], 'restaurant_menu_category' );

		// Log change.
		$new_data = Data_Manager::format_menu_item( get_post( $post_id ) );
		Database_Manager::log_change(
			'menu_item_updated',
			'menu_item',
			$post_id,
			$old_data,
			$new_data
		);

		wp_send_json_success( array(
			'message' => esc_html__( 'Menu item updated', 'restaurant-manager' ),
		) );
	}

	/**
	 * Delete a menu item via AJAX.
	 *
	 * @return void
	 */
	public function ajax_delete_menu_item() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'restaurant_menu_items' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid request', 'restaurant-manager' ) ), 403 );
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_menu' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized', 'restaurant-manager' ) ), 403 );
		}

		$post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing

		if ( ! $post_id ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid item ID', 'restaurant-manager' ) ), 400 );
		}

		// Get old data for logging.
		$old_data = Data_Manager::format_menu_item( get_post( $post_id ) );

		// Delete post.
		wp_delete_post( $post_id, true );

		// Log change.
		Database_Manager::log_change(
			'menu_item_deleted',
			'menu_item',
			$post_id,
			$old_data,
			null
		);

		wp_send_json_success( array(
			'message' => esc_html__( 'Menu item deleted', 'restaurant-manager' ),
		) );
	}

	/**
	 * Toggle menu item visibility via AJAX.
	 *
	 * @return void
	 */
	public function ajax_toggle_visibility() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'restaurant_menu_items' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid request', 'restaurant-manager' ) ), 403 );
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_menu' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized', 'restaurant-manager' ) ), 403 );
		}

		$post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing

		if ( ! $post_id ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid item ID', 'restaurant-manager' ) ), 400 );
		}

		// Get current post.
		$post = get_post( $post_id );

		// Toggle visibility.
		$new_status = 'publish' === $post->post_status ? 'draft' : 'publish';
		wp_update_post( array(
			'ID'          => $post_id,
			'post_status' => $new_status,
		) );

		// Log change.
		Database_Manager::log_change(
			'menu_item_visibility_toggled',
			'menu_item',
			$post_id,
			array( 'status' => $post->post_status ),
			array( 'status' => $new_status )
		);

		wp_send_json_success( array(
			'message' => esc_html__( 'Visibility updated', 'restaurant-manager' ),
			'new_status' => $new_status,
		) );
	}

	/**
	 * Reorder menu items via AJAX.
	 *
	 * @return void
	 */
	public function ajax_reorder_items() {
		// Verify nonce.
		if ( ! isset( $_POST['nonce'] ) || ! Security::verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'restaurant_menu_items' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid request', 'restaurant-manager' ) ), 403 );
		}

		// Check capability.
		if ( ! Security::user_can( 'manage_restaurant_menu' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized', 'restaurant-manager' ) ), 403 );
		}

		$items = isset( $_POST['items'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['items'] ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing

		if ( empty( $items ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'No items provided', 'restaurant-manager' ) ), 400 );
		}

		// Update menu order for each item.
		foreach ( $items as $order => $post_id ) {
			update_post_meta( $post_id, '_menu_order', $order );
		}

		// Log change.
		Database_Manager::log_change(
			'menu_items_reordered',
			'menu_items',
			'all',
			array(),
			$items
		);

		wp_send_json_success( array(
			'message' => esc_html__( 'Items reordered', 'restaurant-manager' ),
		) );
	}

	/**
	 * Get maximum menu order value.
	 *
	 * @return int The highest menu order value.
	 */
	private function get_max_menu_order() {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$max = $wpdb->get_var(
			"SELECT MAX(CAST(meta_value AS UNSIGNED)) FROM {$wpdb->postmeta}
			WHERE meta_key = '_menu_order'"
		);

		return $max ? (int) $max : 0;
	}
}
