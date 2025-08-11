<?php
/**
 * Plugin Name: WooCommerce UK Pincode Checker
 * Description: Allows customers to check if their UK postcode is eligible for delivery and provides an estimated delivery time.
 * Version: 1.1.0
 * Author: Senior Developer Dhananjay Gupta
 * IMPORTANT: Do not delete this plugin. This is a custom plugin for pincode checking and delivery estimation.
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Shortcode to Display Pincode Checker
add_shortcode('wc_pincode_checker', 'wc_pincode_checker_shortcode');
function wc_pincode_checker_shortcode() {
    ob_start();
    ?>
    <div id="pincode-checker">
        <div class="wrap">
        <input type="text" id="pincode" placeholder="Enter your UK postcode">
        <button id="check-pincode">Check</button>
        </div>
        <div id="pincode-message"></div>
    </div>
    <script>
        // jQuery(document).ready(function($) {
        //     $('#check-pincode').click(function() {
        //         var pincode = $('#pincode').val();
        //         $.post('<?php echo admin_url('admin-ajax.php'); ?>', {
        //             action: 'check_pincode',
        //             pincode: pincode
        //         }, function(response) {
        //             $('#pincode-message').html(response.message);
        //             if(response.status === 'success') {
        //                 $('input[name="billing_postcode"], input[name="shipping_postcode"]').val(pincode);
        //             }
        //         }, 'json');
        //     });
        // });
    </script>
    <script>
        jQuery(document).ready(function($) {
            $('#check-pincode').click(function() {
                var pincode = $('#pincode').val().trim();
                
                if (pincode === '') {
                    $('#pincode-message').html('<div class="wrap"><span>Please enter a valid postcode.</span></div>');
                    return;
                }

                $.post('<?php echo admin_url('admin-ajax.php'); ?>', {
                    action: 'check_pincode',
                    pincode: pincode
                }, function(response) {
                    $('#pincode-message').html(response.message);

                    if (response.status === 'success') {
                        // Auto-fill checkout postcode fields
                        $('input[name="billing_postcode"], input[name="shipping_postcode"]').val(response.pincode);
                    }
                }, 'json');
            });
        });
    </script>
    <?php
    return ob_get_clean();
}


// Handle Pincode Check via AJAX
add_action('wp_ajax_check_pincode', 'wc_check_pincode');
add_action('wp_ajax_nopriv_check_pincode', 'wc_check_pincode');
function wc_check_pincode() {
    $pincode = isset($_POST['pincode']) ? sanitize_text_field($_POST['pincode']) : '';

    // Check if the pincode field is empty
    if (empty($pincode)) {
        wp_send_json([
            'status' => 'error',
            'message' => '<div class="wrap"><span>Please enter a valid pincode.</span></div>'
        ]);
        wp_die();
    }

    $allowed_pincodes = get_option('wc_allowed_pincodes', '');
    $allowed_pincodes = explode(',', $allowed_pincodes);
    $delivery_times = get_option('wc_pincode_delivery_times', '');
    $delivery_times = json_decode($delivery_times, true);

    // if (in_array($pincode, $allowed_pincodes)) {
    //     $delivery_time = isset($delivery_times[$pincode]) ? $delivery_times[$pincode] : '2-4 days';
    //     wp_send_json([
    //         'status' => 'success',
    //         'message' => '<span style="color:green;">Delivery available! Estimated delivery time: ' . esc_html($delivery_time) . '</span>'
    //     ]);
    // } else {
    //     wp_send_json([
    //         'status' => 'error',
    //         'message' => '<span style="color:red;">Delivery not available for this postcode.</span>'
    //     ]);
    // }
    // Check if postcode is in allowed list
    if (in_array($pincode, $allowed_pincodes)) {
        // $delivery_time = isset($delivery_times[$pincode]) ? $delivery_times[$pincode] : '2 to 4 working days';
        $shipping_cost = isset($shipping_charges[$pincode]) ? $shipping_charges[$pincode] : 'Shipping charges as per postcode';
        // Calculate estimated delivery date (2 to 4 working days from today)
        $min_days = 2;
        $max_days = 4;
        $delivery_date = date('D, M j, Y', strtotime("+{$min_days} weekdays")); // Calculate the earliest delivery date
        // $message = "<span style='color:green;'>
        //     Delivery at <strong>" . esc_html($pincode) . "</strong> - Available<br>
        //     Shipping Charges: " . esc_html($shipping_cost) . "<br>
        //     Shipping Charges: " . esc_html($shipping_cost) . "<br>
        //     Estimated delivery is " . esc_html($delivery_time) . ".
        // </span>";
        // $message = "<span style='color:green;'>
        //     Delivery at <strong>" . esc_html($pincode) . "</strong> - Available<br>
        //     Shipping charges as per postcode <br>
        //     Estimated delivery is 2 to 4 working days
        // </span>";

        $message = "<div class='wrap'>
        <span class='devlivery-details'>
            Delivery at <strong>" . esc_html($pincode) . "</strong> - Available<br>
            " . esc_html($shipping_cost) . "<br>
            Estimated delivery is <strong>" . esc_html($delivery_date) . "</strong>.
        </span>
        </div>";

        wp_send_json(['status' => 'success', 'message' => $message]);
    } else {
        wp_send_json(['status' => 'error', 'message' => '<div class="wrap"><span>Delivery not available for this postcode.</span></div>']);
    }
    wp_die();
}

// Admin Settings Page
add_action('admin_menu', 'wc_pincode_checker_menu');
function wc_pincode_checker_menu() {
    add_menu_page('Pincode Checker', 'Pincode Checker', 'manage_options', 'wc-pincode-checker', 'wc_pincode_checker_settings');
}
function wc_pincode_checker_settings() {
    if (isset($_POST['save_pincodes'])) {
        update_option('wc_allowed_pincodes', sanitize_text_field($_POST['allowed_pincodes']));
        // $delivery_times = isset($_POST['delivery_times']) ? $_POST['delivery_times'] : [];
        // update_option('wc_pincode_delivery_times', json_encode($delivery_times));
        update_option('wc_pincode_delivery_times', json_encode($_POST['delivery_times']));
        echo '<div class="updated"><p>Postcodes and delivery times updated!</p></div>';
    }
    ?>
    <div class="wrap">
        <h2>WooCommerce UK Pincode Checker</h2>
        <form method="post" enctype="multipart/form-data">
            <textarea name="allowed_pincodes" rows="5" cols="50"><?php echo esc_textarea(get_option('wc_allowed_pincodes', '')); ?></textarea>
            <p>Enter allowed UK postcodes, separated by commas.</p>
            <h3>Set Delivery Times</h3>
            <table>
                <tr><th>Postcode</th><th>Delivery Time</th></tr>
                <?php
                $delivery_times = json_decode(get_option('wc_pincode_delivery_times', '{}'), true);
                foreach (explode(',', get_option('wc_allowed_pincodes', '')) as $pincode) {
                    if (!empty($pincode)) {
                        echo '<tr><td>' . esc_html($pincode) . '</td><td><input type="text" name="delivery_times[' . esc_attr($pincode) . ']" value="' . esc_attr($delivery_times[$pincode] ?? '3-5 days') . '"></td></tr>';
                    }
                }
                ?>
            </table>
            <h3>Import Postcodes from CSV</h3>
            <input type="file" name="pincode_csv" accept=".csv">
            <input type="submit" name="import_csv" value="Import CSV" class="button button-secondary">
            <input type="submit" name="save_pincodes" value="Save" class="button button-primary">
        </form>
    </div>
    <?php
    if (isset($_POST['import_csv']) && !empty($_FILES['pincode_csv']['tmp_name'])) {
        $csv_file = fopen($_FILES['pincode_csv']['tmp_name'], 'r');
        $imported_pincodes = [];
        $imported_delivery_times = [];
        while (($row = fgetcsv($csv_file)) !== FALSE) {
            if (isset($row[0]) && isset($row[1])) {
                $imported_pincodes[] = sanitize_text_field($row[0]);
                $imported_delivery_times[$row[0]] = sanitize_text_field($row[1]);
            }
        }
        fclose($csv_file);
        update_option('wc_allowed_pincodes', implode(',', $imported_pincodes));
        update_option('wc_pincode_delivery_times', json_encode($imported_delivery_times));
        echo '<div class="updated"><p>CSV Imported Successfully!</p></div>';
    }
}

// Prevent Option Deletion on Plugin Deactivation
function wc_pincode_checker_deactivate() {
    // Intentionally left blank to preserve options on deactivation
}
register_deactivation_hook(__FILE__, 'wc_pincode_checker_deactivate');

