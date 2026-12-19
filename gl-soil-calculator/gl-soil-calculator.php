<?php
/**
 * Plugin Name: GL Soil Calculator
 * Description: Raised bed soil volume and cost calculator.
 * Version: 1.0.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Text Domain: gl-soil-calculator
 * Domain Path: /languages
 *
 * @package GLSC
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GLSC_VERSION', '1.0.0' );
define( 'GLSC_PATH', plugin_dir_path( __FILE__ ) );
define( 'GLSC_URL', plugin_dir_url( __FILE__ ) );

require_once GLSC_PATH . 'includes/class-glsc-defaults.php';
require_once GLSC_PATH . 'includes/class-glsc-settings.php';
require_once GLSC_PATH . 'includes/class-glsc-assets.php';
require_once GLSC_PATH . 'includes/class-glsc-shortcode.php';
require_once GLSC_PATH . 'includes/class-glsc-plugin.php';

GLSC_Plugin::instance();
