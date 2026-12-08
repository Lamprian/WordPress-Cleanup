<?php
/**
 * Plugin Name: WordPress Cleanup
 * Description: Preview and safely remove selected obsolete WordPress data.
 * Version: 0.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * License: GPL-2.0-or-later
 * Text Domain: wordpress-cleanup
 * Domain Path: /languages
 */
if (!defined('ABSPATH')) { exit; }
require_once __DIR__ . '/includes/class-wpc-cleaner.php';
require_once __DIR__ . '/admin/class-wpc-admin.php';
add_action('init', static function () {
    load_plugin_textdomain('wordpress-cleanup', false, dirname(plugin_basename(__FILE__)) . '/languages');
});
add_action('plugins_loaded', static function () {
    if (is_admin()) { new WPC_Admin(); }
});
