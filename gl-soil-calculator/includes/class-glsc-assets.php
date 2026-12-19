<?php
/** Conditional front-end asset registration. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Registers calculator assets only on pages using its shortcode. */
class GLSC_Assets {
	/** Hook conditional asset registration. */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue' ) );
	}

	/** Detect shortcode content in the queried singular post. */
	public static function maybe_enqueue() {
		if ( ! is_singular() ) {
			return;
		}
		$post = get_queried_object();
		if ( $post instanceof WP_Post && has_shortcode( $post->post_content, 'gl_soil_calculator' ) ) {
			self::enqueue();
		}
	}

	/** Register available files with file modification timestamps and defer scripts. */
	public static function enqueue() {
		$css = GLSC_PATH . 'assets/css/glsc-calculator.css';
		$engine = GLSC_PATH . 'assets/js/glsc-engine.js';
		$ui = GLSC_PATH . 'assets/js/glsc-ui.js';
		if ( file_exists( $css ) ) {
			wp_enqueue_style( 'glsc-calculator', GLSC_URL . 'assets/css/glsc-calculator.css', array(), (string) filemtime( $css ) );
		}
		if ( file_exists( $engine ) ) {
			wp_enqueue_script( 'glsc-engine', GLSC_URL . 'assets/js/glsc-engine.js', array(), (string) filemtime( $engine ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
		if ( file_exists( $ui ) ) {
			wp_enqueue_script( 'glsc-ui', GLSC_URL . 'assets/js/glsc-ui.js', array( 'glsc-engine' ), (string) filemtime( $ui ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
	}
}
