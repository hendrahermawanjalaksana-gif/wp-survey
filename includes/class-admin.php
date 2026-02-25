<?php
/**
 * Admin panel for Jodoo Survey
 */

if (!defined('ABSPATH')) {
    exit;
}

class Jodoo_Survey_Admin
{

    public function __construct()
    {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('admin_init', array($this, 'handle_actions'));
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu()
    {
        add_menu_page(
            'Jodoo Survey',
            'Jodoo Survey',
            'manage_options',
            'jodoo-survey',
            array($this, 'render_responses_page'),
            'dashicons-clipboard',
            30
        );

        add_submenu_page(
            'jodoo-survey',
            'Survey Responses',
            'Responses',
            'manage_options',
            'jodoo-survey',
            array($this, 'render_responses_page')
        );

        add_submenu_page(
            'jodoo-survey',
            'Export Data',
            'Export',
            'manage_options',
            'jodoo-survey-export',
            array($this, 'render_export_page')
        );
    }

    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook)
    {
        if (strpos($hook, 'jodoo-survey') === false) {
            return;
        }

        wp_enqueue_style(
            'jodoo-survey-admin',
            JODOO_SURVEY_PLUGIN_URL . 'admin/admin-style.css',
            array(),
            JODOO_SURVEY_VERSION
        );

        wp_enqueue_script(
            'jodoo-survey-admin',
            JODOO_SURVEY_PLUGIN_URL . 'admin/admin-script.js',
            array('jquery'),
            JODOO_SURVEY_VERSION,
            true
        );
    }

    /**
     * Handle admin actions (delete, bulk delete, export)
     */
    public function handle_actions()
    {
        // Single delete
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            if (!wp_verify_nonce($_GET['_wpnonce'], 'delete_response_' . $_GET['id'])) {
                wp_die('Security check failed');
            }

            Jodoo_Survey_Database::delete_response(intval($_GET['id']));
            wp_redirect(admin_url('admin.php?page=jodoo-survey&deleted=1'));
            exit;
        }

        // Bulk delete
        if (isset($_POST['action']) && $_POST['action'] === 'bulk_delete' && !empty($_POST['response_ids'])) {
            if (!wp_verify_nonce($_POST['_wpnonce'], 'bulk_action_nonce')) {
                wp_die('Security check failed');
            }

            $ids = array_map('intval', $_POST['response_ids']);
            Jodoo_Survey_Database::delete_bulk($ids);
            wp_redirect(admin_url('admin.php?page=jodoo-survey&deleted=' . count($ids)));
            exit;
        }

        // Export CSV
        if (isset($_GET['action']) && $_GET['action'] === 'export_csv') {
            if (!wp_verify_nonce($_GET['_wpnonce'], 'export_csv_nonce')) {
                wp_die('Security check failed');
            }

            $this->export_csv();
        }

        // Export JSON
        if (isset($_GET['action']) && $_GET['action'] === 'export_json') {
            if (!wp_verify_nonce($_GET['_wpnonce'], 'export_json_nonce')) {
                wp_die('Security check failed');
            }

            $this->export_json();
        }

        // Reset/Clear All Data
        if (isset($_GET['action']) && $_GET['action'] === 'reset_all') {
            if (!wp_verify_nonce($_GET['_wpnonce'], 'reset_all_data_nonce')) {
                wp_die('Security check failed');
            }

            Jodoo_Survey_Database::truncate_table();
            wp_redirect(admin_url('admin.php?page=jodoo-survey&reset=1'));
            exit;
        }
    }

    /**
     * Render responses list page
     */
    public function render_responses_page()
    {
        $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
        $page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
        $per_page = 20;

        $responses = Jodoo_Survey_Database::get_responses(array(
            'per_page' => $per_page,
            'page' => $page,
            'search' => $search,
        ));

        $total = Jodoo_Survey_Database::get_total_count($search);
        $total_pages = ceil($total / $per_page);

        // View single response
        if (isset($_GET['action']) && $_GET['action'] === 'view' && isset($_GET['id'])) {
            $response = Jodoo_Survey_Database::get_response(intval($_GET['id']));
            $this->render_view_response($response);
            return;
        }
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Survey Responses</h1>
            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=jodoo-survey-export&action=export_csv'), 'export_csv_nonce'); ?>"
                class="page-title-action">Export All to CSV</a>

            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=jodoo-survey-export&action=export_json'), 'export_json_nonce'); ?>"
                class="page-title-action">Export All to JSON</a>

            <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=jodoo-survey&action=reset_all'), 'reset_all_data_nonce'); ?>"
                class="page-title-action"
                style="background-color: #d63638; color: #fff; border-color: #d63638; margin-left: 10px;"
                onclick="return confirm('PERINGATAN: Ini akan MENGHAPUS SEMUA data respon survey dan mereset ID kembali ke 1. Tindakan ini tidak dapat dibatalkan. Apakah Anda yakin?');">
                Reset Semua Data
            </a>
            <hr class="wp-header-end">

            <?php if (isset($_GET['reset'])): ?>
                <div class="notice notice-success is-dismissible">
                    <p>
                        Semua data berhasil direset. ID akan dimulai dari 1 kembali.
                    </p>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['deleted'])): ?>
                <div class="notice notice-success is-dismissible">
                    <p>
                        <?php echo intval($_GET['deleted']); ?> response(s) deleted successfully.
                    </p>
                </div>
            <?php endif; ?>

            <form method="get">
                <input type="hidden" name="page" value="jodoo-survey">
                <p class="search-box">
                    <input type="search" name="s" value="<?php echo esc_attr($search); ?>"
                        placeholder="Search by name or email...">
                    <input type="submit" class="button" value="Search">
                </p>
            </form>

            <form method="post">
                <?php wp_nonce_field('bulk_action_nonce'); ?>

                <div class="tablenav top">
                    <div class="alignleft actions bulkactions">
                        <select name="action">
                            <option value="">Bulk Actions</option>
                            <option value="bulk_delete">Delete</option>
                        </select>
                        <input type="submit" class="button action" value="Apply">
                    </div>
                    <div class="tablenav-pages">
                        <span class="displaying-num">
                            <?php echo $total; ?> items
                        </span>
                        <?php if ($total_pages > 1): ?>
                            <span class="pagination-links">
                                <?php if ($page > 1): ?>
                                    <a class="prev-page button" href="<?php echo add_query_arg('paged', $page - 1); ?>">‹</a>
                                <?php endif; ?>
                                <span class="paging-input">
                                    <?php echo $page; ?> of
                                    <?php echo $total_pages; ?>
                                </span>
                                <?php if ($page < $total_pages): ?>
                                    <a class="next-page button" href="<?php echo add_query_arg('paged', $page + 1); ?>">›</a>
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <td class="manage-column column-cb check-column">
                                <input type="checkbox" id="cb-select-all">
                            </td>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Usia</th>
                            <th>Tujuan</th>
                            <th>Premium</th>
                            <th>Response Time</th>
                            <th>JCoins</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($responses)): ?>
                            <tr>
                                <td colspan="10">No responses found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($responses as $response): ?>
                                <tr>
                                    <th class="check-column">
                                        <input type="checkbox" name="response_ids[]" value="<?php echo $response->id; ?>">
                                    </th>
                                    <td>
                                        <?php echo $response->id; ?>
                                    </td>
                                    <td><strong>
                                            <?php echo esc_html($response->nama); ?>
                                        </strong></td>
                                    <td>
                                        <?php echo esc_html($response->email); ?>
                                    </td>
                                    <td>
                                        <?php echo esc_html($response->usia); ?>
                                    </td>
                                    <td>
                                        <?php echo esc_html($response->tujuan); ?>
                                    </td>
                                    <td>
                                        <?php if ($response->premium === 'ya'): ?>
                                            <span class="dashicons dashicons-yes-alt" style="color: green;"></span> Ya
                                        <?php else: ?>
                                            <span class="dashicons dashicons-dismiss" style="color: #999;"></span> Tidak
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo number_format($response->response_time, 2); ?> min
                                    </td>
                                    <td>
                                        <?php echo number_format($response->jcoins ?? 0); ?>
                                    </td>
                                    <td>
                                        <?php echo date('d M Y H:i', strtotime($response->created_at)); ?>
                                    </td>
                                    <td>
                                        <a
                                            href="<?php echo admin_url('admin.php?page=jodoo-survey&action=view&id=' . $response->id); ?>">View</a>
                                        |
                                        <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=jodoo-survey&action=delete&id=' . $response->id), 'delete_response_' . $response->id); ?>"
                                            onclick="return confirm('Are you sure you want to delete this response?');"
                                            style="color: #a00;">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </form>
        </div>
        <?php
    }

    /**
     * Render single response view
     */
    private function render_view_response($response)
    {
        if (!$response) {
            echo '<div class="wrap"><p>Response not found.</p></div>';
            return;
        }
        ?>
        <div class="wrap">
            <h1>View Response #
                <?php echo $response->id; ?>
            </h1>
            <a href="<?php echo admin_url('admin.php?page=jodoo-survey'); ?>" class="page-title-action">← Back to List</a>
            <hr class="wp-header-end">

            <table class="form-table">
                <tr>
                    <th>Nama</th>
                    <td>
                        <?php echo esc_html($response->nama); ?>
                    </td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>
                        <?php echo esc_html($response->email); ?>
                    </td>
                </tr>
                <tr>
                    <th>Usia</th>
                    <td>
                        <?php echo esc_html($response->usia); ?>
                    </td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td>
                        <?php echo esc_html($response->gender); ?>
                    </td>
                </tr>
                <tr>
                    <th>Frustasi</th>
                    <td>
                        <?php echo esc_html($response->frustasi); ?>
                    </td>
                </tr>
                <tr>
                    <th>Sumber Info</th>
                    <td>
                        <?php echo esc_html(implode(', ', json_decode($response->sumber) ?: array())); ?>
                    </td>
                </tr>
                <tr>
                    <th>Tujuan</th>
                    <td>
                        <?php echo esc_html($response->tujuan); ?>
                        <?php echo $response->tujuan_lainnya ? '(' . esc_html($response->tujuan_lainnya) . ')' : ''; ?>
                    </td>
                </tr>
                <tr>
                    <th>Masalah</th>
                    <td>
                        <?php echo esc_html(implode(', ', json_decode($response->masalah) ?: array())); ?>
                        <?php echo $response->masalah_lainnya ? '(' . esc_html($response->masalah_lainnya) . ')' : ''; ?>
                    </td>
                </tr>
                <tr>
                    <th>Fitur yang Diinginkan</th>
                    <td>
                        <?php echo esc_html($response->fitur_ingin); ?>
                    </td>
                </tr>
                <tr>
                    <th>Rating Verifikasi AI</th>
                    <td>
                        <?php echo esc_html($response->rating_ai); ?>
                    </td>
                </tr>
                <tr>
                    <th>Matches Preference</th>
                    <td>
                        <?php echo esc_html($response->matches_pref); ?>
                    </td>
                </tr>
                <tr>
                    <th>Alasan Percaya</th>
                    <td>
                        <?php echo esc_html(implode(', ', json_decode($response->percaya) ?: array())); ?>
                        <?php echo $response->percaya_lainnya ? '(' . esc_html($response->percaya_lainnya) . ')' : ''; ?>
                    </td>
                </tr>
                <tr>
                    <th>Premium</th>
                    <td>
                        <?php echo esc_html($response->premium); ?>
                    </td>
                </tr>
                <tr>
                    <th>Harga Preference</th>
                    <td>
                        <?php echo esc_html($response->harga); ?>
                    </td>
                </tr>
                <tr>
                    <th>Response Time</th>
                    <td>
                        <?php echo number_format($response->response_time, 2); ?> minutes
                    </td>
                </tr>
                <tr>
                    <th>JCoins</th>
                    <td>
                        <?php echo number_format($response->jcoins ?? 0); ?>
                    </td>
                </tr>
                <tr>
                    <th>IP Address</th>
                    <td>
                        <?php echo esc_html($response->ip_address); ?>
                    </td>
                </tr>
                <tr>
                    <th>Submitted At</th>
                    <td>
                        <?php echo date('d M Y H:i:s', strtotime($response->created_at)); ?>
                    </td>
                </tr>
            </table>
        </div>
        <?php
    }

    /**
     * Render export page
     */
    public function render_export_page()
    {
        ?>
        <div class="wrap">
            <h1>Export Survey Data</h1>
            <hr class="wp-header-end">

            <div class="card" style="max-width: 600px; padding: 20px;">
                <h2>Export to CSV</h2>
                <p>Download all survey responses as a CSV file that can be opened in Excel.</p>
                <p>
                    <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=jodoo-survey-export&action=export_csv'), 'export_csv_nonce'); ?>"
                        class="button button-primary button-large">
                        <span class="dashicons dashicons-download" style="margin-top: 4px;"></span> Download CSV
                    </a>
                </p>
                <p class="description">
                    Total responses:
                    <?php echo Jodoo_Survey_Database::get_total_count(); ?>
                </p>
            </div>

            <div class="card" style="max-width: 600px; padding: 20px; margin-top: 20px;">
                <h2>Export to JSON</h2>
                <p>Download all survey responses as a JSON file.</p>
                <p>
                    <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=jodoo-survey-export&action=export_json'), 'export_json_nonce'); ?>"
                        class="button button-primary button-large">
                        <span class="dashicons dashicons-download" style="margin-top: 4px;"></span> Download JSON
                    </a>
                </p>
            </div>
        </div>
        <?php
    }

    /**
     * Export to CSV file
     */
    private function export_csv()
    {
        $responses = Jodoo_Survey_Database::export_csv();

        $filename = 'jodoo-survey-export-' . date('Y-m-d-His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $output = fopen('php://output', 'w');

        // Add BOM for Excel UTF-8 compatibility
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Header row
        fputcsv($output, array(
            'ID',
            'Nama',
            'Email',
            'Usia',
            'Gender',
            'Frustasi',
            'Sumber',
            'Tujuan',
            'Tujuan Lainnya',
            'Masalah',
            'Masalah Lainnya',
            'Fitur Ingin',
            'Rating AI',
            'Matches Pref',
            'Percaya',
            'Percaya Lainnya',
            'Premium',
            'Harga',
            'Response Time',
            'JCoins',
            'IP Address',
            'Created At'
        ));

        // Data rows
        foreach ($responses as $row) {
            fputcsv($output, array(
                $row->id,
                $row->nama,
                $row->email,
                $row->usia,
                $row->gender,
                $row->frustasi,
                implode(', ', json_decode($row->sumber) ?: array()),
                $row->tujuan,
                $row->tujuan_lainnya,
                implode(', ', json_decode($row->masalah) ?: array()),
                $row->masalah_lainnya,
                $row->fitur_ingin,
                $row->rating_ai,
                $row->matches_pref,
                implode(', ', json_decode($row->percaya) ?: array()),
                $row->percaya_lainnya,
                $row->premium,
                $row->harga,
                $row->response_time,
                $row->jcoins ?? 0,
                $row->ip_address,
                $row->created_at
            ));
        }

        fclose($output);
        exit;
    }

    /**
     * Export to JSON file
     */
    private function export_json()
    {
        $responses = Jodoo_Survey_Database::export_csv();

        $data = array();
        foreach ($responses as $row) {
            $data[] = array(
                'id' => intval($row->id),
                'nama' => $row->nama,
                'email' => $row->email,
                'usia' => $row->usia,
                'gender' => $row->gender,
                'frustasi' => $row->frustasi,
                'sumber' => json_decode($row->sumber) ?: array(),
                'tujuan' => $row->tujuan,
                'tujuan_lainnya' => $row->tujuan_lainnya,
                'masalah' => json_decode($row->masalah) ?: array(),
                'masalah_lainnya' => $row->masalah_lainnya,
                'fitur_ingin' => $row->fitur_ingin,
                'rating_ai' => $row->rating_ai,
                'matches_pref' => $row->matches_pref,
                'percaya' => json_decode($row->percaya) ?: array(),
                'percaya_lainnya' => $row->percaya_lainnya,
                'premium' => $row->premium,
                'harga' => $row->harga,
                'response_time' => floatval($row->response_time),
                'jcoins' => intval($row->jcoins ?? 0),
                'ip_address' => $row->ip_address,
                'created_at' => $row->created_at
            );
        }

        $filename = 'jodoo-survey-export-' . date('Y-m-d-His') . '.json';

        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        echo wp_json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }
}
