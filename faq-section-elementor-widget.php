<?php
/**
 * Plugin Name: FAQ Section - Elementor Widget
 * Plugin URI: https://jabaltorres.com/faq-section-elementor-widget
 * Description: Adds a custom Elementor widget for rendering FAQ Custom Post Type as an accessible accordion section for page bottoms.
 * Version: 1.0.1
 * Author: Jabal Torres
 * Author URI: https://jabaltorres.com
 * Text Domain: faq-section-elementor
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit;
}

define('FAQ_SECTION_ELEMENTOR_VERSION', '1.0.1');
define('FAQ_SECTION_ELEMENTOR_FILE', __FILE__);
define('FAQ_SECTION_ELEMENTOR_PATH', plugin_dir_path(__FILE__));
define('FAQ_SECTION_ELEMENTOR_URL', plugin_dir_url(__FILE__));

/**
 * Load helper functions
 */
require_once FAQ_SECTION_ELEMENTOR_PATH . 'includes/helpers.php';

/**
 * Check if Elementor is installed and activated
 */
function faq_section_elementor_check_elementor() {
    if (!did_action('elementor/loaded')) {
        add_action('admin_notices', 'faq_section_elementor_admin_notice_missing_elementor');
        return false;
    }

    if (!defined('ELEMENTOR_VERSION') || !version_compare(ELEMENTOR_VERSION, '3.5.0', '>=')) {
        add_action('admin_notices', 'faq_section_elementor_admin_notice_minimum_version');
        return false;
    }

    return true;
}

/**
 * Admin notice for missing Elementor
 */
function faq_section_elementor_admin_notice_missing_elementor() {
    $message = sprintf(
        esc_html__('"%1$s" requires "%2$s" to be installed and activated.', 'faq-section-elementor'),
        '<strong>' . esc_html__('FAQ Section - Elementor Widget', 'faq-section-elementor') . '</strong>',
        '<strong>' . esc_html__('Elementor', 'faq-section-elementor') . '</strong>'
    );
    printf('<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post($message));
}

/**
 * Admin notice for minimum Elementor version
 */
function faq_section_elementor_admin_notice_minimum_version() {
    $message = sprintf(
        esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'faq-section-elementor'),
        '<strong>' . esc_html__('FAQ Section - Elementor Widget', 'faq-section-elementor') . '</strong>',
        '<strong>' . esc_html__('Elementor', 'faq-section-elementor') . '</strong>',
        '3.5.0'
    );
    printf('<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post($message));
}

/**
 * Register the widget
 */
function faq_section_elementor_register_widget($widgets_manager) {
    // Load widget class
    require_once FAQ_SECTION_ELEMENTOR_PATH . 'includes/class-widget-faq-section.php';
    
    // Register widget
    $widgets_manager->register(new FAQ_Section_Elementor_Widget());
}

/**
 * Initialize plugin
 */
function faq_section_elementor_init() {
    // Check if Elementor is available
    if (!faq_section_elementor_check_elementor()) {
        return;
    }

    // Register widget when Elementor widgets are registered
    add_action('elementor/widgets/register', 'faq_section_elementor_register_widget');
}
add_action('elementor/init', 'faq_section_elementor_init');

/**
 * Register widget styles and scripts
 */
function faq_section_elementor_register_assets() {
    wp_register_style(
        'faq-section-elementor-widget',
        FAQ_SECTION_ELEMENTOR_URL . 'assets/css/widget.css',
        array(),
        FAQ_SECTION_ELEMENTOR_VERSION
    );

    wp_register_script(
        'faq-section-elementor-widget',
        FAQ_SECTION_ELEMENTOR_URL . 'assets/js/widget.js',
        array(),
        FAQ_SECTION_ELEMENTOR_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'faq_section_elementor_register_assets');
add_action('elementor/editor/before_enqueue_scripts', 'faq_section_elementor_register_assets');
