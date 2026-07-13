<?php
/**
 * Capabilities and roles management.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Capabilities class.
 *
 * Registers custom roles and capabilities for the plugin.
 *
 * @class Capabilities
 */
class Capabilities {

	/**
	 * Register roles and capabilities.
	 *
	 * @return void
	 */
	public static function register() {
		// Add Restaurant Staff role.
		self::add_restaurant_staff_role();

		// Grant capabilities.
		self::grant_capabilities();
	}

	/**
	 * Add the Restaurant Staff custom role.
	 *
	 * @return void
	 */
	private static function add_restaurant_staff_role() {
		// Check if role already exists.
		if ( get_role( 'restaurant_staff' ) ) {
			return;
		}

		// Create the role with no capabilities initially.
		add_role(
			'restaurant_staff',
			esc_html__( 'Restaurant Staff', 'restaurant-manager' ),
			array( 'read' => true )
		);
	}

	/**
	 * Grant restaurant-specific capabilities to roles.
	 *
	 * @return void
	 */
	private static function grant_capabilities() {
		// Get admin and restaurant staff roles.
		$admin_role = get_role( 'administrator' );
		$staff_role = get_role( 'restaurant_staff' );

		if ( ! $admin_role || ! $staff_role ) {
			return;
		}

		// Define plugin capabilities.
		$capabilities = array(
			'manage_restaurant_dashboard',
			'manage_restaurant_prices',
			'manage_restaurant_menu',
			'manage_restaurant_hours',
			'manage_restaurant_notices',
			'manage_restaurant_images',
			'manage_restaurant_settings',
		);

		// Grant all capabilities to admin.
		foreach ( $capabilities as $cap ) {
			if ( ! $admin_role->has_cap( $cap ) ) {
				$admin_role->add_cap( $cap );
			}
		}

		// Grant restaurant-specific capabilities to staff role.
		$staff_capabilities = array(
			'manage_restaurant_dashboard',
			'manage_restaurant_prices',
			'manage_restaurant_menu',
			'manage_restaurant_hours',
			'manage_restaurant_notices',
			'manage_restaurant_images',
		);

		foreach ( $staff_capabilities as $cap ) {
			if ( ! $staff_role->has_cap( $cap ) ) {
				$staff_role->add_cap( $cap );
			}
		}

		// Grant custom post type capabilities to roles.
		self::grant_post_type_capabilities( $admin_role, 'restaurant_menu_item' );
		self::grant_post_type_capabilities( $admin_role, 'restaurant_notice' );
		self::grant_post_type_capabilities( $staff_role, 'restaurant_menu_item' );
		self::grant_post_type_capabilities( $staff_role, 'restaurant_notice' );
	}

	/**
	 * Grant post type capabilities to a role.
	 *
	 * @param \WP_Role $role The role to grant capabilities to.
	 * @param string   $post_type The post type.
	 * @return void
	 */
	private static function grant_post_type_capabilities( $role, $post_type ) {
		$capabilities = array(
			"edit_{$post_type}",
			"read_{$post_type}",
			"delete_{$post_type}",
			"edit_{$post_type}s",
			"edit_others_{$post_type}s",
			"publish_{$post_type}s",
			"read_private_{$post_type}s",
		);

		foreach ( $capabilities as $cap ) {
			if ( ! $role->has_cap( $cap ) ) {
				$role->add_cap( $cap );
			}
		}
	}
}
