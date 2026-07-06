<?php
/**
 * Simulate WooCommerce loading as an active plugin (before after_setup_theme).
 */
define( 'WP_USE_THEMES', false );

// Minimal bootstrap up to plugin loading.
require '/var/www/html/wp-includes/load.php';
require '/var/www/html/wp-includes/functions.php';
require '/var/www/html/wp-includes/class-wp.php';
require '/var/www/html/wp-includes/plugin.php';
require '/var/www/html/wp-includes/theme.php';
require '/var/www/html/wp-includes/class-wp-textdomain-registry.php';
require '/var/www/html/wp-includes/l10n.php';
require '/var/www/html/wp-includes/l10n/class-wp-translation-controller.php';
require '/var/www/html/wp-includes/l10n/class-wp-translations.php';
require '/var/www/html/wp-includes/l10n/class-wp-translation-file.php';
require '/var/www/html/wp-includes/l10n/class-wp-translation-file-mo.php';
require '/var/www/html/wp-includes/l10n/class-wp-translation-file-php.php';
require '/var/www/html/wp-includes/pomo/mo.php';
require '/var/www/html/wp-includes/pomo/translations.php';
require '/var/www/html/wp-includes/pomo/entry.php';
require '/var/www/html/wp-includes/pomo/streams.php';
require '/var/www/html/wp-includes/pomo/plural-forms.php';

// This is complex - easier to test by temporarily making WC active and loading wp-load.

echo "Use active plugin test instead.\n";
