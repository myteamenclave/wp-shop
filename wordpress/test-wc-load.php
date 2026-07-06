<?php
define( 'WP_USE_THEMES', false );
require '/var/www/html/wp-load.php';

echo 'Before include - after_setup_theme: ' . did_action( 'after_setup_theme' ) . ', init: ' . did_action( 'init' ) . PHP_EOL;

ob_start();
include_once WP_PLUGIN_DIR . '/woocommerce/woocommerce.php';
$out = ob_get_clean();

echo 'Output length: ' . strlen( $out ) . PHP_EOL;
if ( $out ) {
	echo $out;
}
