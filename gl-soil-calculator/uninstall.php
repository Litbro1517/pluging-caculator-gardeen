<?php
/** Remove only this plugin's settings when it is uninstalled. */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'gl_soil_settings' );
