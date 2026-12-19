<?php
/** Default calculator settings. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Provides safe defaults; all unverified prices and weights stay blank. */
class GLSC_Defaults {
	/** Return the complete default settings structure. */
	public static function get() {
		$markets = array();
		$definitions = array(
			'us' => array( 'United States', 'USD', array( 1.5, 2 ) ),
			'ca' => array( 'Canada', 'CAD', array( 1.5, 2 ) ),
			'uk' => array( 'United Kingdom', 'GBP', array( 40 ) ),
		);
		foreach ( $definitions as $code => $definition ) {
			$prices = array();
			foreach ( array( 'blend', 'premium', 'mix' ) as $material ) {
				$prices[ $material ] = array( 'bag' => '', 'bulk' => '' );
			}
			$markets[ $code ] = array(
				'label'         => $definition[0],
				'currency'      => $definition[1],
				'bag_sizes'     => $definition[2],
				'prices'        => $prices,
				'checked_date'  => '',
				'source'        => '',
				'verified'      => false,
			);
		}
		return array(
			'markets'             => $markets,
			'weights_lb_per_cuft' => array( 'blend' => '', 'premium' => '', 'mix' => '' ),
			'alerts'              => array( 'premium_cuft' => 32, 'bulk_cuyd' => 1 ),
			'links'               => array( 'premium_article' => '', 'bulk_article' => '' ),
		);
	}
}
