<?php
/**
 * Autoloader for Restaurant Manager classes.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Autoloader class.
 *
 * Loads classes from the includes and admin directories automatically.
 *
 * @class Autoloader
 */
class Autoloader {

	/**
	 * Register the autoloader.
	 *
	 * @return void
	 */
	public static function register() {
		spl_autoload_register( array( __CLASS__, 'load' ) );
	}

	/**
	 * Load a class file.
	 *
	 * @param string $class The full class name with namespace.
	 * @return void
	 */
	public static function load( $class ) {
		// Check if the class is in the Restaurant_Manager namespace.
		if ( strpos( $class, __NAMESPACE__ . '\\' ) !== 0 ) {
			return;
		}

		// Remove the namespace prefix.
		$class_name = str_replace( __NAMESPACE__ . '\\', '', $class );

		// Build the file path.
		$file = RESTAURANT_MANAGER_DIR . 'includes/class-' . strtolower( str_replace( '_', '-', $class_name ) ) . '.php';

		// If not found in includes, try admin directory.
		if ( ! file_exists( $file ) ) {
			$file = RESTAURANT_MANAGER_DIR . 'admin/class-' . strtolower( str_replace( '_', '-', $class_name ) ) . '.php';
		}

		// If not found in admin, try public directory.
		if ( ! file_exists( $file ) ) {
			$file = RESTAURANT_MANAGER_DIR . 'public/class-' . strtolower( str_replace( '_', '-', $class_name ) ) . '.php';
		}

		// Load the file if it exists.
		if ( file_exists( $file ) ) {
			require_once $file;
		}
	}
}
