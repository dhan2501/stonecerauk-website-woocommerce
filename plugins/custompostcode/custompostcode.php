<?php
/*
Plugin Name: UK Postcode Shipping Checker
Description: A WooCommerce plugin to check postcode availability, import/export CSV data, and add economy/premium shipping options to the cart.
Version: 1.0
Author: Senior Developer Dhananjay Gupta
*/

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}


class UK_Postcode_Shipping_Checker {
    public function __construct() {
        add_action('admin_menu', array($this, 'create_admin_menu'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_ajax_check_postcode', array($this, 'check_postcode'));
        add_action('wp_ajax_nopriv_check_postcode', array($this, 'check_postcode'));
        add_action('woocommerce_cart_calculate_fees', array($this, 'add_shipping_fee'));
        add_action('woocommerce_single_product_summary', array($this, 'display_postcode_checker'), 25);
        add_shortcode('wc_pincode_checker', array($this, 'display_postcode_checker'));
    }

    public function create_admin_menu() {
        add_menu_page('Postcode Shipping', 'Postcode Shipping', 'manage_options', 'postcode_shipping', array($this, 'admin_page'));
    }

    public function admin_page() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'custom_postcode_shipping';

        if (isset($_POST['export_csv'])) {
            $filename = 'postcode_shipping_export_' . date('Y-m-d_H-i-s') . '.csv';
            header("Content-Type: text/csv; charset=UTF-8");
            header("Content-Disposition: attachment; filename=\"$filename\"");

            if (ob_get_length()) ob_end_clean();

            $output = fopen("php://output", "w");

            // Write UTF-8 BOM to fix Excel character issues
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($output, [
                'id',
                'postcode', 'eastings', 'northings', 'latitude', 'longitude',
                'town', 'region', 'country', 'country_string',
                'economy_price', 'premium_price'
            ]);

            $rows = $wpdb->get_results("SELECT * FROM $table_name", ARRAY_A);
            foreach ($rows as $row) {
                // Add pound sign
                $row['economy_price'] = '£' . $row['economy_price'];
                $row['premium_price'] = '£' . $row['premium_price'];

                fputcsv($output, $row);
            }

            fclose($output);
            exit;
        }



        // ✅ Now begin normal page output
        echo '<h2>Postcode Shipping Management</h2>';

        // CSV Import Form
        echo '<form method="post" enctype="multipart/form-data" style="margin-bottom: 10px;">
                <input type="file" name="postcode_csv" required>
                <input type="submit" name="import_csv" value="Import CSV">
            </form>';

        // CSV Export Button
        echo '<form method="post" style="margin-bottom: 30px;">
                <input type="submit" name="export_csv" value="Export CSV">
            </form>';

        // Handle CSV Import
        if (isset($_POST['import_csv']) && !empty($_FILES['postcode_csv']['tmp_name'])) {
            $this->import_csv($_FILES['postcode_csv']['tmp_name']);
            echo '<p style="color: green;">CSV imported successfully!</p>';
        }

        if (isset($_POST['update_price']) && isset($_POST['id'])) {
            $id = intval($_POST['id']);
            $economy = floatval(str_replace([',', '£', '$'], '', $_POST['economy_price']));
            $premium = floatval(str_replace([',', '£', '$'], '', $_POST['premium_price']));

            $wpdb->update($table_name, [
                'economy_price' => $economy,
                'premium_price' => $premium
            ], ['id' => $id]);

            echo '<p style="color: green;">Prices updated for record ID <strong>' . esc_html($id) . '</strong>.</p>';
        }

        // Fetch Data
        $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY postcode ASC", ARRAY_A);
        echo '<h3>Postcode Shipping Rates</h3>';

        if (empty($results)) {
            echo '<p>No data found in the table.</p>';
            return;
        }

        // Display Table
        echo '<div class="postcode_table" style="height: 600px; overflow-y: auto; width: fit-content; border: 1px solid #ccc;">';
        echo '<table border="1" cellspacing="0" cellpadding="5" style="border-collapse: collapse; min-width: 1000px;">';
        echo '<thead style="position: sticky; top: 0; background-color: #f9f9f9;">
                <tr>
                    <th>ID</th>
                    <th>Postcode</th>
                    <th>Eastings</th>
                    <th>Northings</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Town</th>
                    <th>Region</th>
                    <th>Country</th>
                    <th>Country String</th>
                    <th>Economy Price</th>
                    <th>Premium Price</th>
                    <th>Action</th>
                </tr>
            </thead><tbody>';

        foreach ($results as $row) {
            echo '<tr>
                <form method="post">
                    <td>' . esc_html($row['id']) . '</td>
                    <td>' . esc_html($row['postcode']) . '</td>
                    <td>' . esc_html($row['eastings']) . '</td>
                    <td>' . esc_html($row['northings']) . '</td>
                    <td>' . esc_html($row['latitude']) . '</td>
                    <td>' . esc_html($row['longitude']) . '</td>
                    <td>' . esc_html($row['town']) . '</td>
                    <td>' . esc_html($row['region']) . '</td>
                    <td>' . esc_html($row['country']) . '</td>
                    <td>' . esc_html($row['country_string']) . '</td>
                    <td><input type="text" name="economy_price" value="£' . esc_attr($row['economy_price']) . '" style="width: 80px;"></td>
                    <td><input type="text" name="premium_price" value="£' . esc_attr($row['premium_price']) . '" style="width: 80px;"></td>
                    <td>
                        <input type="hidden" name="postcode" value="' . esc_attr($row['postcode']) . '">
                        <input type="submit" name="update_price" value="Save">
                    </td>
                </form>
            </tr>';
        }

        echo '</tbody></table></div>';
    }


    public function init_ajax_hooks() {
        add_action('wp_ajax_apply_shipping_option', array($this, 'apply_shipping_option_callback'));
        add_action('wp_ajax_nopriv_apply_shipping_option', array($this, 'apply_shipping_option_callback'));
    }

    public function apply_shipping_option_callback() {
        $shipping_option = sanitize_text_field($_POST['shipping_option']);
        $economy_price = floatval($_POST['economy_price']);
        $premium_price = floatval($_POST['premium_price']);
        $tail_left = isset($_POST['tail_left']) ? 1 : 0;

        WC()->session->set('shipping_option', $shipping_option);
        WC()->session->set('economy_price', $economy_price);
        WC()->session->set('premium_price', $premium_price);
        WC()->session->set('tail_left', $tail_left);

        WC()->cart->calculate_totals();

        wp_send_json_success(['message' => 'Shipping option applied.']);
    }


    public function import_csv($file) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'custom_postcode_shipping';

        $wpdb->query("DELETE FROM $table_name");

        if (($handle = fopen($file, 'r')) !== FALSE) {
            $row_number = 0;

            while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                $row_number++;
                if ($row_number === 1 && strtolower($data[0]) === 'postcode') {
                    continue; // skip header
                }

                if (count($data) < 11) {
                    error_log("Row $row_number skipped, not enough columns");
                    continue;
                }

                $wpdb->insert($table_name, [
                    'postcode'        => sanitize_text_field($data[0]),
                    'eastings'        => intval($data[1]),
                    'northings'       => intval($data[2]),
                    'latitude'        => floatval($data[3]),
                    'longitude'       => floatval($data[4]),
                    'town'            => sanitize_text_field($data[5]),
                    'region'          => sanitize_text_field($data[6]),
                    'country'         => sanitize_text_field($data[7]),
                    'country_string'  => sanitize_text_field($data[8]),
                    'economy_price'   => floatval(str_replace(['£', ','], '', $data[9])),
                    'premium_price'   => floatval(str_replace(['£', ','], '', $data[10]))
                ]);
            }

            fclose($handle);
        }
    }

    public function enqueue_scripts() {
        wp_enqueue_script('postcode-checker', plugin_dir_url(__FILE__) . 'script.js', array('jquery'), filemtime(plugin_dir_path(__FILE__) . 'script.js'), true);

        
        wp_localize_script('postcode-checker', 'ajax_object', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('postcode_check_nonce') // Add nonce
        ));
    }

    public function check_postcode() {
        check_ajax_referer('postcode_check_nonce', 'security'); // Verify nonce
    
        global $wpdb;
        $postcode = sanitize_text_field($_POST['postcode']);
        $table_name = $wpdb->prefix . 'custom_postcode_shipping';
     
        $result = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE postcode = %s", $postcode));
    
        if ($result) {
            wp_send_json_success([
                'town' => $result->town,
                'region' => $result->region,
                'economy' => $result->economy_price,
                'premium' => $result->premium_price
            ]);
        } else {
            wp_send_json_error(['message' => 'Postcode not found.']);
        }
    }
    
    public function display_postcode_checker() {
        $current_hour = date('G'); // Get current hour (0-23 format)
    
        return '<div class="postcode-checker position-relative">
            <div class="pincodes">
                <a href="' . site_url() . '/postcode-list/">
                    <i class="bi bi-info-circle-fill" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-custom-class="custom-tooltip" data-bs-title="Click for Postcodes"></i>
                </a>
            </div>
            <input type="text" id="postcode_input" name="postcode" placeholder="Enter Pincode">
            <button id="check_postcode">Check</button>
            <div id="postcode_result"></div>

            <div id="shipping_options" style="display:none; margin-top: 10px;">
                <label>
                    <input type="radio" name="shipping_option" value="economy"> Economy
                </label>
                <label style="margin-left: 15px;">
                    <input type="radio" name="shipping_option" value="premium"> Premium
                </label>
                <br>
                <button id="apply_shipping" style="margin-top: 10px;">Apply Shipping</button>
            </div>

            <div class="mt-2" id="tail_left_container" style="display:none;">
                <label><input type="checkbox" id="tail_left" value="yes"> <span>Add Tail Lift (+£5)</span>
                    <i data-bs-toggle="tooltip" data-bs-placement="right" data-bs-custom-class="custom-tooltip" data-bs-title="These are deliveries which are carried out on a heavy vehicles" class="bi bi-info-circle-fill ms-1"></i>
                </label>
                <p id="tail_left_message" style="display:none; color: red;">Tail Left Service is only available before 2 PM.</p>
            </div>

            <p id="delivery_info" style="margin-top:10px;"></p>
            <div id="shipping_message" style="display:none; margin-top: 10px; color: green;"></div>
            <script>
                var currentHour = ' . $current_hour . ';
            </script>
        </div>';

    }    

    public function add_shipping_fee($cart) {
        $shipping_option = WC()->session->get('shipping_option');
        $economy_price = WC()->session->get('economy_price', 0);
        $premium_price = WC()->session->get('premium_price', 0);
        $tail_left = WC()->session->get('tail_left', 0);
    
        date_default_timezone_set('Europe/London'); // Set UK timezone
        $current_hour = date('G'); // Get current hour (0-23)
    
        if ($shipping_option === 'economy') {
            $cart->add_fee('Economy Shipping', $economy_price);
        } elseif ($shipping_option === 'premium') {
            $cart->add_fee('Premium Shipping', $premium_price);
        }
    
        // Only add Tail Left Service fee if before 2 PM (14:00)
        if ($tail_left > 0 && $current_hour < 14) {
            $cart->add_fee('Tail Left Service', 5);
        }
    }             
    
}

new UK_Postcode_Shipping_Checker();

// Create Database Table on Activation
function install_postcode_shipping_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_postcode_shipping';
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_name (
        id MEDIUMINT NOT NULL AUTO_INCREMENT,
        postcode VARCHAR(20) NOT NULL,
        eastings INT NOT NULL,
        northings INT NOT NULL,
        latitude FLOAT NOT NULL,
        longitude FLOAT NOT NULL,
        town VARCHAR(100) NOT NULL,
        region VARCHAR(100) NOT NULL,
        country VARCHAR(100) NOT NULL,
        country_string VARCHAR(255) NOT NULL,
        economy_price FLOAT NOT NULL,
        premium_price FLOAT NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;";
    
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'install_postcode_shipping_table');


// Handle Adding Shipping to Cart
add_action('wp_ajax_add_shipping_to_cart', 'add_shipping_to_cart');
add_action('wp_ajax_nopriv_add_shipping_to_cart', 'add_shipping_to_cart');


function add_shipping_to_cart() {
    if (!isset($_POST['shipping_option'])) {
        wp_send_json_error(['message' => 'Shipping option is missing.']);
        return;
    }

    WC()->session->set('shipping_option', sanitize_text_field($_POST['shipping_option']));
    WC()->session->set('economy_price', floatval($_POST['economy_price']));
    WC()->session->set('premium_price', floatval($_POST['premium_price']));
    WC()->session->set('tail_left', isset($_POST['tail_left']) && $_POST['tail_left'] === 'yes' ? 5 : 0);

    // Construct a success message dynamically
    $message = "Shipping option updated successfully.";

    wp_send_json_success(['message' => $message]);
}



add_action('admin_post_export_postcode_data', 'export_postcode_data');
function export_postcode_data() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_postcode_shipping';

    // ✅ Fetch all columns
    $results = $wpdb->get_results("SELECT * FROM $table_name", ARRAY_A);

    // ✅ Set headers
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="postcode_shipping_data.csv"');

    $output = fopen('php://output', 'w');

    // ✅ Output headers dynamically
    if (!empty($results)) {
        fputcsv($output, array_keys($results[0]));
    }

    // ✅ Output rows
    foreach ($results as $row) {
        fputcsv($output, $row);
    }

    fclose($output);
    exit;
}



// Admin Upload Form for Economy and Premium Update
function admin_upload_form() {
    echo '<h2>Upload Economy and Premium Prices</h2>';
    echo '<form method="post" enctype="multipart/form-data">';
    echo '<input type="file" name="update_csv">';
    echo '<input type="submit" name="upload_csv" value="Upload CSV">';
    echo '</form>';

    if (isset($_POST['upload_csv']) && !empty($_FILES['update_csv']['tmp_name'])) {
        update_economy_premium_by_id($_FILES['update_csv']['tmp_name']);
        echo '<p style="color: green;">Prices updated successfully!</p>';
    }
}

// Update Economy and Premium Prices based on ID
function update_economy_premium_by_id($file) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_postcode_shipping';

    if (($handle = fopen($file, 'r')) !== FALSE) {
        $header = fgetcsv($handle); // Read header row

        // Find index of columns by header name for flexibility
        $idIndex = array_search('id', array_map('strtolower', $header));
        $economyIndex = array_search('economy_price', array_map('strtolower', $header));
        $premiumIndex = array_search('premium_price', array_map('strtolower', $header));

        if ($idIndex === false || $economyIndex === false || $premiumIndex === false) {
            error_log('CSV missing required columns: id, economy_price, premium_price');
            fclose($handle);
            return;
        }

        while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
            $id = intval($data[$idIndex]);
            $economy_price = floatval(str_replace(['£', ',', '$'], '', $data[$economyIndex]));
            $premium_price = floatval(str_replace(['£', ',', '$'], '', $data[$premiumIndex]));

            // Check if record exists by ID
            $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE id = %d", $id));
            if ($exists) {
                $wpdb->update(
                    $table_name,
                    [
                        'economy_price' => $economy_price,
                        'premium_price' => $premium_price,
                    ],
                    ['id' => $id],
                    ['%f', '%f'],
                    ['%d']
                );
            }
        }
        fclose($handle);
    }
}



// Add Export and Upload Options to Admin Menu
add_action('admin_menu', function() {
    add_submenu_page(
        'postcode_shipping',
        'Export/Upload Postcode Data',
        'Export/Upload',
        'manage_options',
        'export_upload_postcode_data',
        function() {
            echo '<h2>Export and Upload Postcode Data</h2>';
            echo '<a href="' . admin_url('admin-post.php?action=export_postcode_data') . '" class="button button-primary">Download CSV</a>';
            admin_upload_form();
        }
    );
});

