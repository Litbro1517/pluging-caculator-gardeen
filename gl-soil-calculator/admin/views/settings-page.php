<?php
/** Administrator settings screen. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Render the plugin settings screen. */
class GLSC_Admin {
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$settings = GLSC_Settings::get();
		$materials = array(
			'blend' => __( 'Compost + topsoil blend', 'gl-soil-calculator' ),
			'premium' => __( 'Premium potting mix', 'gl-soil-calculator' ),
			'mix' => __( "Mel's Mix", 'gl-soil-calculator' ),
		);
		$markets = array( 'us' => 'United States (USD)', 'ca' => 'Canada (CAD)', 'uk' => 'United Kingdom (GBP)' );
		?>
		<div class="wrap glsc-admin">
			<h1><?php esc_html_e( 'GL Soil Calculator', 'gl-soil-calculator' ); ?></h1>
			<p><?php esc_html_e( 'Enter only prices and weights you have checked. Blank values remain unavailable to visitors.', 'gl-soil-calculator' ); ?></p>
			<form action="options.php" method="post">
				<?php settings_fields( 'glsc_settings' ); ?>
				<?php foreach ( $markets as $code => $label ) : $market = $settings['markets'][ $code ]; ?>
					<section class="glsc-admin__market" aria-labelledby="glsc-market-<?php echo esc_attr( $code ); ?>">
						<h2 id="glsc-market-<?php echo esc_attr( $code ); ?>"><?php echo esc_html( $label ); ?></h2>
						<div class="glsc-admin__grid">
							<label><?php esc_html_e( 'Currency code', 'gl-soil-calculator' ); ?><input type="text" maxlength="3" pattern="[A-Za-z]{3}" name="gl_soil_settings[markets][<?php echo esc_attr( $code ); ?>][currency]" value="<?php echo esc_attr( $market['currency'] ); ?>"></label>
							<label><?php echo esc_html( 'uk' === $code ? __( 'Bag sizes (liters)', 'gl-soil-calculator' ) : __( 'Bag sizes (cu ft)', 'gl-soil-calculator' ) ); ?><input type="text" inputmode="decimal" name="gl_soil_settings[markets][<?php echo esc_attr( $code ); ?>][bag_sizes]" value="<?php echo esc_attr( implode( ', ', $market['bag_sizes'] ) ); ?>"><span class="description"><?php esc_html_e( 'Comma-separated. Defaults are examples until confirmed.', 'gl-soil-calculator' ); ?></span></label>
						</div>
						<h3><?php esc_html_e( 'Example prices (leave blank until checked)', 'gl-soil-calculator' ); ?></h3>
						<table class="widefat striped glsc-admin__prices"><thead><tr><th><?php esc_html_e( 'Material', 'gl-soil-calculator' ); ?></th><th><?php esc_html_e( 'Price per bag', 'gl-soil-calculator' ); ?></th><th><?php echo esc_html( 'uk' === $code ? __( 'Price per m³', 'gl-soil-calculator' ) : __( 'Price per cu yd', 'gl-soil-calculator' ) ); ?></th></tr></thead><tbody>
						<?php foreach ( $materials as $key => $title ) : $prices = $market['prices'][ $key ]; ?>
							<tr><th scope="row"><?php echo esc_html( $title ); ?></th><td><label class="screen-reader-text" for="<?php echo esc_attr( $code . '-' . $key . '-bag' ); ?>"><?php esc_html_e( 'Price per bag', 'gl-soil-calculator' ); ?></label><input id="<?php echo esc_attr( $code . '-' . $key . '-bag' ); ?>" type="number" min="0" step="0.01" name="gl_soil_settings[markets][<?php echo esc_attr( $code ); ?>][prices][<?php echo esc_attr( $key ); ?>][bag]" value="<?php echo esc_attr( $prices['bag'] ); ?>"></td><td><label class="screen-reader-text" for="<?php echo esc_attr( $code . '-' . $key . '-bulk' ); ?>"><?php esc_html_e( 'Bulk price', 'gl-soil-calculator' ); ?></label><input id="<?php echo esc_attr( $code . '-' . $key . '-bulk' ); ?>" type="number" min="0" step="0.01" name="gl_soil_settings[markets][<?php echo esc_attr( $code ); ?>][prices][<?php echo esc_attr( $key ); ?>][bulk]" value="<?php echo esc_attr( $prices['bulk'] ); ?>"></td></tr>
						<?php endforeach; ?>
						</tbody></table>
						<div class="glsc-admin__grid glsc-admin__verification">
							<label><?php esc_html_e( 'Prices checked on', 'gl-soil-calculator' ); ?><input type="date" name="gl_soil_settings[markets][<?php echo esc_attr( $code ); ?>][checked_date]" value="<?php echo esc_attr( $market['checked_date'] ); ?>"></label>
							<label><?php esc_html_e( 'Price source', 'gl-soil-calculator' ); ?><input type="text" name="gl_soil_settings[markets][<?php echo esc_attr( $code ); ?>][source]" value="<?php echo esc_attr( $market['source'] ); ?>"></label>
							<label class="glsc-admin__check"><input type="checkbox" value="1" name="gl_soil_settings[markets][<?php echo esc_attr( $code ); ?>][verified]" <?php checked( $market['verified'] ); ?>><?php esc_html_e( 'I verified these prices', 'gl-soil-calculator' ); ?></label>
						</div>
					</section>
				<?php endforeach; ?>
				<section class="glsc-admin__market" aria-labelledby="glsc-estimates">
					<h2 id="glsc-estimates"><?php esc_html_e( 'Estimates and alerts', 'gl-soil-calculator' ); ?></h2>
					<p><?php esc_html_e( 'Weights are approximate pounds per cubic foot. Leave a weight blank if it is not known.', 'gl-soil-calculator' ); ?></p>
					<div class="glsc-admin__grid">
						<?php foreach ( $materials as $key => $title ) : ?>
							<label><?php echo esc_html( $title . ' — lb/cu ft' ); ?><input type="number" min="0.01" max="1000" step="0.01" name="gl_soil_settings[weights_lb_per_cuft][<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $settings['weights_lb_per_cuft'][ $key ] ); ?>"></label>
						<?php endforeach; ?>
						<label><?php esc_html_e( 'Premium soil alert threshold (cu ft)', 'gl-soil-calculator' ); ?><input type="number" min="1" step="1" name="gl_soil_settings[alerts][premium_cuft]" value="<?php echo esc_attr( $settings['alerts']['premium_cuft'] ); ?>"></label>
						<label><?php esc_html_e( 'Bulk comparison threshold (cu yd)', 'gl-soil-calculator' ); ?><input type="number" min="0.01" step="0.01" name="gl_soil_settings[alerts][bulk_cuyd]" value="<?php echo esc_attr( $settings['alerts']['bulk_cuyd'] ); ?>"></label>
					</div>
				</section>
				<section class="glsc-admin__market" aria-labelledby="glsc-links">
					<h2 id="glsc-links"><?php esc_html_e( 'Optional article links', 'gl-soil-calculator' ); ?></h2>
					<div class="glsc-admin__grid">
						<label><?php esc_html_e( 'Premium soil article URL', 'gl-soil-calculator' ); ?><input type="url" name="gl_soil_settings[links][premium_article]" value="<?php echo esc_attr( $settings['links']['premium_article'] ); ?>"></label>
						<label><?php esc_html_e( 'Bulk delivery article URL', 'gl-soil-calculator' ); ?><input type="url" name="gl_soil_settings[links][bulk_article]" value="<?php echo esc_attr( $settings['links']['bulk_article'] ); ?>"></label>
					</div>
				</section>
				<?php submit_button( __( 'Save Soil Calculator Settings', 'gl-soil-calculator' ) ); ?>
			</form>
		</div>
		<?php
	}
}
