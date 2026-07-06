<?php
/**
 * Simulate active plugin load order: load WC before after_setup_theme.
 */
define( 'WP_USE_THEMES', false );

// Load wp-config constants and DB without full wp-settings.
require '/var/www/html/wp-load.php';

// Reset - we need to test during NEXT request with WC active.
echo 'WC active test - check active plugins and reload' . PHP_EOL;
