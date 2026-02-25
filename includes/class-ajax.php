<?php
/**
 * Ajax handler for Jodoo Survey
 */

if (!defined('ABSPATH')) {
    exit;
}

class Jodoo_Survey_Ajax
{

    public function __construct()
    {
        add_action('wp_ajax_jodoo_survey_submit', array($this, 'handle_submission'));
        add_action('wp_ajax_nopriv_jodoo_survey_submit', array($this, 'handle_submission'));
    }

    /**
     * Handle survey submission
     */
    public function handle_submission()
    {
        // Check for nonce security
        if (!check_ajax_referer('jodoo_survey_nonce', 'nonce', false)) {
            wp_send_json_error(array('message' => 'Security check failed'));
        }

        // Get data from POST
        $data = isset($_POST['data']) ? $_POST['data'] : array();

        if (empty($data)) {
            wp_send_json_error(array('message' => 'No data received'));
        }

        // Insert into database
        $response_id = Jodoo_Survey_Database::insert_response($data);

        if ($response_id) {
            wp_send_json_success(array(
                'message' => 'Survey submitted successfully',
                'id' => $response_id
            ));
        } else {
            wp_send_json_error(array('message' => 'Failed to save survey response'));
        }
    }
}
