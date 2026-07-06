<?php
define( 'WP_USE_THEMES', false );
ini_set( 'display_errors', '1' );
error_reporting( E_ALL );

// Capture stderr too by using output buffering on everything
ob_start();
require '/var/www/html/wp-load.php';
$stdout = ob_get_clean();

// trigger_error goes to stderr in CLI - read from error log or use custom handler
set_error_handler( function( $errno, $errstr ) {
	echo "CAUGHT ERROR: $errstr\n";
	return true;
} );

// Force reload scenario: the issue happens when WC loads before after_setup_theme.
// Check if any doing_it_wrong happened during bootstrap by looking at wc loaded state.
echo 'WC version: ' . ( defined( 'WC_VERSION' ) ? WC()->version : 'not loaded' ) . PHP_EOL;
echo 'Stdout captured length: ' . strlen( $stdout ) . PHP_EOL;
if ( $stdout ) {
	echo $stdout;
}
