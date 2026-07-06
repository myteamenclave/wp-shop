<?php
/**
 * Simulate plugin activation sandbox scrape for WooCommerce.
 */
define( 'WP_USE_THEMES', false );
define( 'WP_ADMIN', true );

// Capture all output including notices.
error_reporting( E_ALL );
ini_set( 'display_errors', '1' );

require '/var/www/html/wp-load.php';
require '/var/www/html/wp-admin/includes/plugin.php';

echo 'Hooks before scrape - after_setup_theme: ' . did_action( 'after_setup_theme' ) . ', init: ' . did_action( 'init' ) . PHP_EOL;

// Deactivate first to simulate fresh activation.
deactivate_plugins( 'woocommerce/woocommerce.php', true );

echo 'After deactivate - WC loaded: ' . ( class_exists( 'WooCommerce', false ) ? 'yes' : 'no' ) . PHP_EOL;

ob_start();
define( 'WP_SANDBOX_SCRAPING', true );
include_once WP_PLUGIN_DIR . '/woocommerce/woocommerce.php';
$output = ob_get_clean();

echo 'Sandbox output length: ' . strlen( $output ) . PHP_EOL;
if ( $output ) {
	echo "--- OUTPUT START ---\n";
	echo $output;
	echo "--- OUTPUT END ---\n";
}

// Re-activate for cleanup.
activate_plugin( 'woocommerce/woocommerce.php', '', false, true );
