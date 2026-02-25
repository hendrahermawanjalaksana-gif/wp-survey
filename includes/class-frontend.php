<?php
/**
 * Frontend functionality for Jodoo Survey
 */

if (!defined('ABSPATH')) {
    exit;
}

class Jodoo_Survey_Frontend
{

    public function __construct()
    {
        add_shortcode('jodoo_survey', array($this, 'render_shortcode'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
    }

    /**
     * Enqueue frontend assets
     */
    public function enqueue_assets()
    {
        // Only load on pages with shortcode
        global $post;
        if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'jodoo_survey')) {
            // Google Fonts
            wp_enqueue_style(
                'google-fonts-lexend',
                'https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap',
                array(),
                null
            );

            // Main CSS
            wp_enqueue_style(
                'jodoo-survey-style',
                JODOO_SURVEY_PLUGIN_URL . 'assets/css/style.css',
                array(),
                JODOO_SURVEY_VERSION
            );

            // Main JS
            wp_enqueue_script(
                'jodoo-survey-script',
                JODOO_SURVEY_PLUGIN_URL . 'assets/js/script.js',
                array('jquery'),
                JODOO_SURVEY_VERSION,
                true
            );

            // Pass AJAX URL and nonce to script
            wp_localize_script('jodoo-survey-script', 'jodooSurvey', array(
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('jodoo_survey_nonce'),
            ));
        }
    }

    /**
     * Render shortcode
     */
    public function render_shortcode($atts)
    {
        $atts = shortcode_atts(array(
            'show_intro' => 'true',
        ), $atts);

        ob_start();
        include JODOO_SURVEY_PLUGIN_DIR . 'templates/survey-template.php';
        return ob_get_clean();
    }
}
