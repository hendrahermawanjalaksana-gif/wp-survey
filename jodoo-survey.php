<?php
/**
 * Plugin Name: Jodoo Survey
 * Plugin URI: https://jodoo.love
 * Description: Survey plugin untuk Jodoo dating app dengan database storage dan admin panel.
 * Version: 1.0.0
 * Author: Jodoo Team
 * Author URI: https://jodoo.love
 * License: GPL v2 or later
 * Text Domain: jodoo-survey
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('JODOO_SURVEY_VERSION', '1.0.0');
define('JODOO_SURVEY_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('JODOO_SURVEY_PLUGIN_URL', plugin_dir_url(__FILE__));
define('JODOO_SURVEY_TABLE_NAME', 'jodoo_survey_responses');

// Include required files
require_once JODOO_SURVEY_PLUGIN_DIR . 'includes/class-database.php';
require_once JODOO_SURVEY_PLUGIN_DIR . 'includes/class-admin.php';
require_once JODOO_SURVEY_PLUGIN_DIR . 'includes/class-frontend.php';
require_once JODOO_SURVEY_PLUGIN_DIR . 'includes/class-ajax.php';

/**
 * Plugin activation hook
 */
function jodoo_survey_activate()
{
    Jodoo_Survey_Database::create_table();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'jodoo_survey_activate');

/**
 * Plugin deactivation hook
 */
function jodoo_survey_deactivate()
{
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'jodoo_survey_deactivate');

/**
 * Initialize the plugin
 */
function jodoo_survey_init()
{
    // Force DB update in case it's missing columns (temporary dev fix)
    Jodoo_Survey_Database::create_table();

    // Initialize admin
    if (is_admin()) {
        new Jodoo_Survey_Admin();
    }

    // Initialize frontend
    new Jodoo_Survey_Frontend();

    // Initialize AJAX
    new Jodoo_Survey_Ajax();
}
add_action('plugins_loaded', 'jodoo_survey_init');