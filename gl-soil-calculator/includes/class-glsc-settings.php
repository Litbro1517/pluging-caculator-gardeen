<?php
/** Settings registration and sanitization. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Handles the plugin option through the WordPress Settings API. */
class GLSC_Settings {
	const OPTION_NAME = 'gl_soil_settings';

	/** Register the option with its strict sanitizer. */
	public static function register() {
		register_setting( 'glsc_settings', self::OPTION_NAME, array(
			'type' => 'array',
			'sanitize_callback' => array( __CLASS__, 'sanitize' ),
			'default' => GLSC_Defaults::get(),
		) );
	}

	/** Merge stored values over the current defaults. */
	public static function get() {
		$stored = get_option( self::OPTION_NAME, array() );
		return self::sanitize( $stored );
	}

	/** Sanitize settings submitted through the Settings API. */
	public static function sanitize( $input ) {
		$defaults = GLSC_Defaults::get();
		if ( ! is_array( $input ) ) {
			return $defaults;
		}
		$output = $defaults;
		foreach ( array( 'us', 'ca', 'uk' ) as $market ) {
			$values = isset( $input['markets'][ $market ] ) && is_array( $input['markets'][ $market ] ) ? $input['markets'][ $market ] : array();
			$currency = isset( $values['currency'] ) && is_scalar( $values['currency'] ) ? strtoupper( sanitize_text_field( (string) $values['currency'] ) ) : $defaults['markets'][ $market ]['currency'];
			$output['markets'][ $market ]['currency'] = in_array( $currency, array( 'USD', 'CAD', 'GBP' ), true ) ? $currency : $defaults['markets'][ $market ]['currency'];
			$output['markets'][ $market ]['bag_sizes'] = self::sanitize_bag_sizes( $values['bag_sizes'] ?? '', $defaults['markets'][ $market ]['bag_sizes'] );
			$prices = isset( $values['prices'] ) && is_array( $values['prices'] ) ? $values['prices'] : array();
			foreach ( array( 'blend', 'premium', 'mix' ) as $material ) {
				$item = isset( $prices[ $material ] ) && is_array( $prices[ $material ] ) ? $prices[ $material ] : array();
				$output['markets'][ $market ]['prices'][ $material ]['bag'] = self::number_or_empty( $item['bag'] ?? '', 0, 1000000 );
				$output['markets'][ $market ]['prices'][ $material ]['bulk'] = self::number_or_empty( $item['bulk'] ?? '', 0, 1000000 );
			}
			$date = isset( $values['checked_date'] ) && is_scalar( $values['checked_date'] ) ? sanitize_text_field( (string) $values['checked_date'] ) : '';
			$output['markets'][ $market ]['checked_date'] = preg_match( '/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $date ) && self::valid_date( $date ) ? $date : '';
			$output['markets'][ $market ]['source'] = isset( $values['source'] ) && is_scalar( $values['source'] ) ? sanitize_text_field( (string) $values['source'] ) : '';
			$output['markets'][ $market ]['verified'] = ! empty( $values['verified'] ) && '1' === (string) $values['verified'];
		}
		$weights = isset( $input['weights_lb_per_cuft'] ) && is_array( $input['weights_lb_per_cuft'] ) ? $input['weights_lb_per_cuft'] : array();
		foreach ( array( 'blend', 'premium', 'mix' ) as $material ) {
			$output['weights_lb_per_cuft'][ $material ] = self::number_or_empty( $weights[ $material ] ?? '', 0.01, 1000 );
		}
		$alerts = isset( $input['alerts'] ) && is_array( $input['alerts'] ) ? $input['alerts'] : array();
		$output['alerts']['premium_cuft'] = self::number_or_empty( $alerts['premium_cuft'] ?? 32, 1, 100000, 32 );
		$output['alerts']['bulk_cuyd'] = self::number_or_empty( $alerts['bulk_cuyd'] ?? 1, 0.01, 100000, 1 );
		$links = isset( $input['links'] ) && is_array( $input['links'] ) ? $input['links'] : array();
		foreach ( array( 'premium_article', 'bulk_article' ) as $key ) {
			$url = isset( $links[ $key ] ) && is_scalar( $links[ $key ] ) ? esc_url_raw( (string) $links[ $key ] ) : '';
			$output['links'][ $key ] = $url;
		}
		return $output;
	}

	/** Merge nested stored settings while ignoring unknown keys. */
	private static function merge_defaults( $defaults, $stored ) {
		foreach ( $stored as $key => $value ) {
			if ( ! array_key_exists( $key, $defaults ) ) {
				continue;
			}
			$defaults[ $key ] = is_array( $defaults[ $key ] ) && is_array( $value ) ? self::merge_defaults( $defaults[ $key ], $value ) : $value;
		}
		return $defaults;
	}

	/** Validate YYYY-MM-DD, including real calendar dates. */
	private static function valid_date( $date ) {
		$parts = explode( '-', $date );
		return 3 === count( $parts ) && checkdate( (int) $parts[1], (int) $parts[2], (int) $parts[0] );
	}

	/** Return a bounded number or an empty string / supplied fallback. */
	private static function number_or_empty( $value, $min, $max, $fallback = '' ) {
		if ( '' === $value || null === $value ) {
			return $fallback;
		}
		if ( ! is_scalar( $value ) || ! is_numeric( $value ) ) {
			return $fallback;
		}
		$number = (float) $value;
		return $number >= $min && $number <= $max ? $number : $fallback;
	}

	/** Accept comma- or newline-separated bag sizes, otherwise use examples. */
	private static function sanitize_bag_sizes( $values, $fallback ) {
		if ( is_string( $values ) ) {
			$values = preg_split( '/[,\s]+/', trim( $values ) );
		}
		if ( ! is_array( $values ) ) {
			return $fallback;
		}
		$sizes = array();
		foreach ( $values as $value ) {
			$size = self::number_or_empty( $value, 0.01, 10000 );
			if ( '' !== $size ) {
				$sizes[] = $size;
			}
		}
		return empty( $sizes ) ? $fallback : array_values( array_unique( $sizes ) );
	}
}
