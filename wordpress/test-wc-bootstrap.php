<?php
define( 'WP_USE_THEMES', false );
ob_start();
require '/var/www/html/wp-load.php';
$out = ob_get_clean();
echo 'after_setup_theme: ' . did_action( 'after_setup_theme' ) . PHP_EOL;
echo 'init: ' . did_action( 'init' ) . PHP_EOL;
echo 'Output length: ' . strlen( $out ) . PHP_EOL;
if ( $out ) {
	echo $out;
}
