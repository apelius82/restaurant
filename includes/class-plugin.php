<?php
/**
 * Main plugin class.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Main Plugin class.
 *
 * Initializes the plugin, registers hooks, and coordinates all modules.
 *
 * @class Plugin
 */
class Plugin {

	/**
	 * The single instance of this class.
	 *
	 * @var Plugin
	 */
	private static $instance = null;

	/**
	 * Plugin modules.
	 *
	 * @var array
	 */
	private $modules = array();

	/**
	 * Get the instance of this class.
	 *
	 * @return Plugin The single instance.
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 *
	 * Initializes the plugin on construction.
	 */
	private function __construct() {
		$this->init_hooks();
	}

	/**
	 * Initialize plugin hooks.
	 *
	 * @return void
	 */
	private function init_hooks() {
		add_action( 'plugins_loaded', array( $this, 'on_plugins_loaded' ), 10 );
		add_action( 'init', array( $this, 'on_init' ), 10 );
		add_action( 'admin_init', array( $this, 'on_admin_init' ), 10 );
	}

	/**
	 * Hook: plugins_loaded
	 *
	 * Loads the text domain for translations.
	 *
	 * @return void
	 */
	public function on_plugins_loaded() {
		load_plugin_textdomain(
			'restaurant-manager',
			false,
			trailingslashit( RESTAURANT_MANAGER_BASENAME ) . 'languages/'
		);
	}

	/**
	 * Hook: init
	 *
	 * Registers post types, taxonomies, and other features.
	 *
	 * @return void
	 */
	public function on_init() {
		// Register custom post types.
		$this->register_post_types();

		// Register custom taxonomies.
		$this->register_taxonomies();
	}

	/**
	 * Hook: admin_init
	 *
	 * Initializes admin-specific features.
	 *
	 * @return void
	 */
	public function on_admin_init() {
		// Register capabilities.
		Capabilities::register();

		// Initialize admin menu.
		if ( is_admin() ) {
			$admin_menu = new Admin_Menu();
		}

		// Enqueue admin assets.
		Assets::enqueue_admin_assets();
	}

	/**
	 * Register custom post types.
	 *
	 * @return void
	 */
	private function register_post_types() {
		// Menu Items Post Type.
		register_post_type(
			'restaurant_menu_item',
			array(
				'label'               => esc_html__( 'Menu Items', 'restaurant-manager' ),
				'public'              => false,
				'publicly_queryable'  => false,
				'show_ui'             => false,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => true,
				'has_archive'         => false,
				'hierarchical'        => false,
				'supports'            => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
				'capability_type'     => 'restaurant_menu_item',
				'map_meta_cap'        => true,
			)
		);

		// Notices Post Type.
		register_post_type(
			'restaurant_notice',
			array(
				'label'               => esc_html__( 'Notices', 'restaurant-manager' ),
				'public'              => false,
				'publicly_queryable'  => false,
				'show_ui'             => false,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => true,
				'has_archive'         => false,
				'hierarchical'        => false,
				'supports'            => array( 'title', 'editor', 'custom-fields' ),
				'capability_type'     => 'restaurant_notice',
				'map_meta_cap'        => true,
			)
		);
	}

	/**
	 * Register custom taxonomies.
	 *
	 * @return void
	 */
	private function register_taxonomies() {
		// Menu Category Taxonomy.
		register_taxonomy(
			'restaurant_menu_category',
			'restaurant_menu_item',
			array(
				'label'              => esc_html__( 'Menu Categories', 'restaurant-manager' ),
				'public'             => false,
				'publicly_queryable' => false,
				'show_ui'            => false,
				'show_in_menu'       => false,
				'show_in_nav_menus'  => false,
				'show_in_rest'       => true,
				'hierarchical'       => true,
			)
		);
	}
}
