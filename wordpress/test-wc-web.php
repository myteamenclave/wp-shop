<?php
/**
 * Web SAPI test for WooCommerce early translation warning.
 */
define( 'WP_USE_THEMES', false );

require '/var/www/html/wp-load.php';

header( 'Content-Type: text/plain' );

echo 'SAPI: ' . PHP_SAPI . PHP_EOL;
echo 'WP_DEBUG: ' . ( WP_DEBUG ? 'true' : 'false' ) . PHP_EOL;
echo 'WP_DEBUG_DISPLAY: ' . ( defined( 'WP_DEBUG_DISPLAY' ) ? ( WP_DEBUG_DISPLAY ? 'true' : 'false' ) : 'not defined' ) . PHP_EOL;
echo 'after_setup_theme: ' . did_action( 'after_setup_theme' ) . PHP_EOL;
echo 'init: ' . did_action( 'init' ) . PHP_EOL;

// Deactivate to simulate activation scrape.
if ( is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
	deactivate_plugins( 'woocommerce/woocommerce.php', true );
}

echo 'WC class exists before scrape: ' . ( class_exists( 'WooCommerce', false ) ? 'yes' : 'no' ) . PHP_EOL;

ob_start();
define( 'WP_SANDBOX_SCRAPING', true );
include_once WP_PLUGIN_DIR . '/woocommerce/woocommerce.php';
$output = ob_get_clean();

echo 'Sandbox output length: ' . strlen( $output ) . PHP_EOL;
echo $output;

// Re-activate silently.
activate_plugin( 'woocommerce/woocommerce.php', '', false, true );
