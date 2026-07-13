<?php
/**
 * Plugin Name:       Restaurant Manager
 * Plugin URI:        https://github.com/apelius82/restaurant
 * Description:       Production-ready WordPress plugin for easy restaurant website management
 * Version:           1.0.0
 * Author:            Restaurant Manager Team
 * Author URI:        https://example.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       restaurant-manager
 * Domain Path:       /languages
 * Requires PHP:      8.1
 * Requires WP:       6.0
 *
 * @package RestaurantManager
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'RESTAURANT_MANAGER_VERSION', '1.0.0' );
define( 'RESTAURANT_MANAGER_FILE', __FILE__ );
define( 'RESTAURANT_MANAGER_DIR', plugin_dir_path( __FILE__ ) );
define( 'RESTAURANT_MANAGER_URL', plugin_dir_url( __FILE__ ) );
define( 'RESTAURANT_MANAGER_BASENAME', plugin_basename( __FILE__ ) );

// Check PHP version.
if ( version_compare( PHP_VERSION, '8.1', '<' ) ) {
	add_action( 'admin_notices', function() {
		?>
		<div class="notice notice-error is-dismissible">
			<p>
				<?php
				 printf(
					// Translators: %s is the required PHP version.
					esc_html__( 'Restaurant Manager requires PHP 8.1 or higher. You are running PHP %s.', 'restaurant-manager' ),
					esc_html( PHP_VERSION )
				);
				?>
			</p>
		</div>
		<?php
	} );
	return;
}

// Check WordPress version.
if ( version_compare( get_bloginfo( 'version' ), '6.0', '<' ) ) {
	add_action( 'admin_notices', function() {
		?>
		<div class="notice notice-error is-dismissible">
			<p>
				<?php esc_html_e( 'Restaurant Manager requires WordPress 6.0 or higher.', 'restaurant-manager' ); ?>
			</p>
		</div>
		<?php
	} );
	return;
}

// Autoloader.
require_once RESTAURANT_MANAGER_DIR . 'includes/class-autoloader.php';
Restaurant_Manager\Autoloader::register();

// Bootstrap the plugin.
require_once RESTAURANT_MANAGER_DIR . 'includes/class-plugin.php';

// Activation and deactivation hooks.
register_activation_hook( RESTAURANT_MANAGER_FILE, array( 'Restaurant_Manager\Activator', 'activate' ) );
register_deactivation_hook( RESTAURANT_MANAGER_FILE, array( 'Restaurant_Manager\Deactivator', 'deactivate' ) );

// Initialize the plugin.
Restaurant_Manager\Plugin::get_instance();
