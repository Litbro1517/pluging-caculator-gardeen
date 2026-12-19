<?php
/** Shortcode registration and rendering. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Renders unique, independently configured calculator instances. */
class GLSC_Shortcode {
	/** Incrementing instance ID. */
	private static $instance = 0;

	/** Register shortcode. */
	public static function init() {
		add_shortcode( 'gl_soil_calculator', array( __CLASS__, 'render' ) );
	}

	/** Render a calculator instance. */
	public static function render( $attributes = array() ) {
		GLSC_Assets::enqueue();
		$attributes = shortcode_atts( array( 'market' => 'us', 'units' => '' ), $attributes, 'gl_soil_calculator' );
		$market = in_array( $attributes['market'], array( 'us', 'ca', 'uk' ), true ) ? $attributes['market'] : 'us';
		$units = in_array( $attributes['units'], array( 'ft', 'in', 'm', 'cm' ), true ) ? $attributes['units'] : ( 'uk' === $market ? 'cm' : 'ft' );
		$settings = GLSC_Settings::get();
		$markets = $settings['markets'];
		$config = array(
			'markets' => $markets,
			'weights' => $settings['weights_lb_per_cuft'],
			'alerts'  => $settings['alerts'],
			'links'   => $settings['links'],
			'mix'     => array( 'ratios' => array( 'compost' => 1 / 3, 'base' => 1 / 3, 'aerator' => 1 / 3 ), 'ratio_is_sample' => true ),
			'default_market' => $market,
			'default_units'  => $units,
		);
		$instance_id = 'glsc-' . ( ++self::$instance );
		ob_start();
		include GLSC_PATH . 'templates/calculator.php';
		return (string) ob_get_clean();
	}
}
