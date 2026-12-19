<?php
/** Main plugin orchestrator. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Wires plugin hooks and components together. */
class GLSC_Plugin {
	/** @var GLSC_Plugin|null */
	private static $instance = null;

	/** Return the single plugin instance. */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/** Hook WordPress admin, assets, and shortcode behavior. */
	private function __construct() {
		add_action( 'admin_init', array( 'GLSC_Settings', 'register' ) );
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_assets' ) );
		GLSC_Assets::init();
		GLSC_Shortcode::init();
	}

	/** Add a Settings submenu visible only to site administrators. */
	public function add_settings_page() {
		add_options_page( __( 'Soil Calculator', 'gl-soil-calculator' ), __( 'Soil Calculator', 'gl-soil-calculator' ), 'manage_options', 'glsc-settings', array( 'GLSC_Admin', 'render' ) );
	}

	/** Load admin CSS only on this plugin's settings screen. */
	public function admin_assets( $hook ) {
		if ( 'settings_page_glsc-settings' !== $hook ) {
			return;
		}
		$path = GLSC_PATH . 'admin/css/glsc-admin.css';
		if ( file_exists( $path ) ) {
			wp_enqueue_style( 'glsc-admin', GLSC_URL . 'admin/css/glsc-admin.css', array(), (string) filemtime( $path ) );
		}
	}
}

require_once GLSC_PATH . 'admin/views/settings-page.php';
