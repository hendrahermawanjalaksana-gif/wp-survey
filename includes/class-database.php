<?php
/**
 * Database operations for Jodoo Survey
 */

if (!defined('ABSPATH')) {
    exit;
}

class Jodoo_Survey_Database
{

    /**
     * Get full table name with WordPress prefix
     */
    public static function get_table_name()
    {
        global $wpdb;
        return $wpdb->prefix . JODOO_SURVEY_TABLE_NAME;
    }

    /**
     * Create database table on plugin activation
     */
    public static function create_table()
    {
        global $wpdb;

        $table_name = self::get_table_name();
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            nama varchar(255) NOT NULL,
            email varchar(255) NOT NULL,
            usia varchar(50) DEFAULT '',
            gender varchar(50) DEFAULT '',
            frustasi varchar(100) DEFAULT '',
            sumber text DEFAULT '',
            tujuan varchar(100) DEFAULT '',
            tujuan_lainnya varchar(255) DEFAULT '',
            masalah text DEFAULT '',
            masalah_lainnya varchar(255) DEFAULT '',
            fitur_ingin varchar(100) DEFAULT '',
            rating_ai varchar(50) DEFAULT '',
            matches_pref varchar(100) DEFAULT '',
            percaya text DEFAULT '',
            percaya_lainnya varchar(255) DEFAULT '',
            premium varchar(10) DEFAULT '',
            harga varchar(50) DEFAULT '',
            response_time decimal(10,2) DEFAULT 0,
            ip_address varchar(45) DEFAULT '',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            jcoins int(11) DEFAULT 0,
            PRIMARY KEY (id),
            KEY email (email),
            KEY created_at (created_at)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    /**
     * Insert new survey response
     */
    public static function insert_response($data)
    {
        global $wpdb;

        $table_name = self::get_table_name();

        // Sanitize data
        $insert_data = array(
            'nama' => sanitize_text_field($data['nama'] ?? ''),
            'email' => sanitize_email($data['email'] ?? ''),
            'usia' => sanitize_text_field($data['usia'] ?? ''),
            'gender' => sanitize_text_field($data['gender'] ?? ''),
            'frustasi' => sanitize_text_field($data['frustasi'] ?? ''),
            'sumber' => is_array($data['sumber'] ?? '') ? wp_json_encode($data['sumber']) : '',
            'tujuan' => sanitize_text_field($data['tujuan'] ?? ''),
            'tujuan_lainnya' => sanitize_text_field($data['tujuanLainnya'] ?? ''),
            'masalah' => is_array($data['masalah'] ?? '') ? wp_json_encode($data['masalah']) : '',
            'masalah_lainnya' => sanitize_text_field($data['masalahLainnya'] ?? ''),
            'fitur_ingin' => sanitize_text_field($data['fiturIngin'] ?? ''),
            'rating_ai' => sanitize_text_field($data['ratingAi'] ?? ''),
            'matches_pref' => sanitize_text_field($data['matchesPref'] ?? ''),
            'percaya' => is_array($data['percaya'] ?? '') ? wp_json_encode($data['percaya']) : '',
            'percaya_lainnya' => sanitize_text_field($data['percayaLainnya'] ?? ''),
            'premium' => sanitize_text_field($data['premium'] ?? ''),
            'harga' => sanitize_text_field($data['harga'] ?? ''),
            'response_time' => floatval($data['responseTimeMinutes'] ?? 0),
            'jcoins' => (floatval($data['responseTimeMinutes'] ?? 0) < 2) ? 5000 : 1000,
            'ip_address' => self::get_client_ip(),
            'created_at' => current_time('mysql'),
        );

        $result = $wpdb->insert($table_name, $insert_data);

        if ($result === false) {
            return false;
        }

        return $wpdb->insert_id;
    }

    /**
     * Get client IP address
     */
    private static function get_client_ip()
    {
        $ip = '';
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return sanitize_text_field($ip);
    }

    /**
     * Get all responses with pagination
     */
    public static function get_responses($args = array())
    {
        global $wpdb;

        $defaults = array(
            'per_page' => 20,
            'page' => 1,
            'orderby' => 'created_at',
            'order' => 'DESC',
            'search' => '',
        );

        $args = wp_parse_args($args, $defaults);
        $table_name = self::get_table_name();

        $offset = ($args['page'] - 1) * $args['per_page'];
        $orderby = sanitize_sql_orderby($args['orderby'] . ' ' . $args['order']);

        $where = '1=1';
        if (!empty($args['search'])) {
            $search = '%' . $wpdb->esc_like($args['search']) . '%';
            $where .= $wpdb->prepare(" AND (nama LIKE %s OR email LIKE %s)", $search, $search);
        }

        $sql = "SELECT * FROM $table_name WHERE $where ORDER BY $orderby LIMIT %d OFFSET %d";

        return $wpdb->get_results($wpdb->prepare($sql, $args['per_page'], $offset));
    }

    /**
     * Get total count of responses
     */
    public static function get_total_count($search = '')
    {
        global $wpdb;

        $table_name = self::get_table_name();

        $where = '1=1';
        if (!empty($search)) {
            $search_term = '%' . $wpdb->esc_like($search) . '%';
            $where .= $wpdb->prepare(" AND (nama LIKE %s OR email LIKE %s)", $search_term, $search_term);
        }

        return $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE $where");
    }

    /**
     * Get single response by ID
     */
    public static function get_response($id)
    {
        global $wpdb;

        $table_name = self::get_table_name();

        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));
    }

    /**
     * Update response by ID
     */
    public static function update_response($id, $data)
    {
        global $wpdb;

        $table_name = self::get_table_name();

        $update_data = array();

        if (isset($data['nama']))
            $update_data['nama'] = sanitize_text_field($data['nama']);
        if (isset($data['email']))
            $update_data['email'] = sanitize_email($data['email']);
        if (isset($data['usia']))
            $update_data['usia'] = sanitize_text_field($data['usia']);
        if (isset($data['gender']))
            $update_data['gender'] = sanitize_text_field($data['gender']);
        if (isset($data['frustasi']))
            $update_data['frustasi'] = sanitize_text_field($data['frustasi']);
        if (isset($data['tujuan']))
            $update_data['tujuan'] = sanitize_text_field($data['tujuan']);
        if (isset($data['premium']))
            $update_data['premium'] = sanitize_text_field($data['premium']);
        if (isset($data['harga']))
            $update_data['harga'] = sanitize_text_field($data['harga']);

        if (empty($update_data)) {
            return false;
        }

        return $wpdb->update($table_name, $update_data, array('id' => $id));
    }

    /**
     * Delete response by ID
     */
    public static function delete_response($id)
    {
        global $wpdb;

        $table_name = self::get_table_name();

        return $wpdb->delete($table_name, array('id' => $id), array('%d'));
    }

    /**
     * Bulk delete responses
     */
    public static function delete_bulk($ids)
    {
        global $wpdb;

        if (empty($ids)) {
            return false;
        }

        $table_name = self::get_table_name();
        $ids = array_map('intval', $ids);
        $ids_string = implode(',', $ids);

        return $wpdb->query("DELETE FROM $table_name WHERE id IN ($ids_string)");
    }

    /**
     * Export responses to CSV
     */
    public static function export_csv($ids = array())
    {
        global $wpdb;

        $table_name = self::get_table_name();

        if (!empty($ids)) {
            $ids = array_map('intval', $ids);
            $ids_string = implode(',', $ids);
            $results = $wpdb->get_results("SELECT * FROM $table_name WHERE id IN ($ids_string) ORDER BY created_at DESC");
        } else {
            $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
        }

        return $results;
    }
    /**
     * Truncate table to reset data and IDs
     */
    public static function truncate_table()
    {
        global $wpdb;
        $table_name = self::get_table_name();
        return $wpdb->query("TRUNCATE TABLE $table_name");
    }
}
