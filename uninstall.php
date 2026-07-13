<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package RestaurantManager
 */

// Exit if accessed directly.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Check if user wants to keep data on uninstall.
$delete_data = get_option( 'restaurant_manager_delete_data_on_uninstall', false );

if ( ! $delete_data ) {
	return;
}

// Load WordPress.
require_once dirname( dirname( __FILE__ ) ) . '/wp-load.php';

// Only proceed if user can manage options.
if ( ! current_user_can( 'manage_options' ) ) {
	return;
}

global $wpdb;

// Delete custom post types and their posts.
$post_types = array( 'restaurant_menu_item', 'restaurant_notice' );
foreach ( $post_types as $post_type ) {
	$posts = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", $post_type ) );
	if ( ! empty( $posts ) ) {
		foreach ( $posts as $post_id ) {
			wp_delete_post( $post_id, true );
		}
	}
}

// Delete custom taxonomies.
$taxonomies = array( 'restaurant_menu_category' );
foreach ( $taxonomies as $taxonomy ) {
	$terms = $wpdb->get_results( $wpdb->prepare( "SELECT t.term_id FROM {$wpdb->terms} t INNER JOIN {$wpdb->term_taxonomy} tt ON t.term_id = tt.term_id WHERE tt.taxonomy = %s", $taxonomy ) );
	if ( ! empty( $terms ) ) {
		foreach ( $terms as $term ) {
			wp_delete_term( $term->term_id, $taxonomy );
		}
	}
}

// Delete all plugin options.
$option_keys = array(
	'restaurant_lunch_price',
	'restaurant_lunch_soup_price',
	'restaurant_lunch_kids_price',
	'restaurant_lunch_kids_text',
	'restaurant_lunch_time',
	'restaurant_lunch_description',
	'restaurant_lunch_visible',
	'restaurant_lunch_sold_out',
	'restaurant_lunch_sold_out_text',
	'restaurant_opening_hours',
	'restaurant_images',
	'restaurant_manager_delete_data_on_uninstall',
);

foreach ( $option_keys as $key ) {
	delete_option( $key );
}

// Drop custom database tables.
$tables = array(
	$wpdb->prefix . 'restaurant_manager_exceptions',
	$wpdb->prefix . 'restaurant_manager_changelog',
);

foreach ( $tables as $table ) {
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$wpdb->query( "DROP TABLE IF EXISTS {$table}" );
}

// Remove custom role.
remove_role( 'restaurant_staff' );

// Clear scheduled events.
wp_clear_scheduled_hook( 'restaurant_manager_hide_expired_notices' );
