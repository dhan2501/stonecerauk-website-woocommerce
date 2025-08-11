<?php
/**
 * Plugin Name: Simple Newsletter Subscription
 * Description: A simple newsletter subscription plugin with admin dashboard.
 * Version: 1.2
 * Author: Senior Developer Dhananjay
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}


// Enqueue JS
function sns_enqueue_scripts() {
    wp_enqueue_script('sns-ajax-script', plugin_dir_url(__FILE__) . 'sns-ajax.js', ['jquery'], '1.0.3', true);
    wp_localize_script('sns-ajax-script', 'sns_ajax_object', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('sns_nonce')
    ]);
}
add_action('wp_enqueue_scripts', 'sns_enqueue_scripts');

// Activation: Create Database Table
function sns_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'sns_subscribers';
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) UNIQUE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) $charset_collate;";
    
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'sns_create_table');

// Subscription Form Shortcode
function sns_subscription_form() { 
    ob_start();
    ?>

<form class="sns-subscription-form" method="post" class="w-100">
    <input type="email" name="sns_email" required placeholder="Email">
    <button type="submit"><i class="bi bi-envelope me-2"></i>Subscribe</button>
</form>
    <?php
    return ob_get_clean();
}
add_shortcode('sns_form', 'sns_subscription_form');

// Handle Form Submission
function sns_handle_subscription() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'sns_subscribers';
    $email = isset($_POST['sns_email']) ? sanitize_email($_POST['sns_email']) : '';

    if (!is_email($email)) {
        wp_redirect(add_query_arg('sns_msg', 'invalid_email', wp_get_referer()));
        exit;
    }

    $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE email = %s", $email));
    if ($exists) {
        wp_redirect(add_query_arg('sns_msg', 'already_subscribed', wp_get_referer()));
        exit;
    }

    $wpdb->insert($table_name, ['email' => $email]);

    // Notify Admin
    $admin_email = 'developer@mpgstone.com';
    $headers = ['Cc: digital@mpgstone.com'];
    wp_mail($admin_email, 'New Subscription', "New subscriber: $email", $headers);

    wp_redirect(add_query_arg('sns_msg', 'success', wp_get_referer()));
    exit;
}
add_action('admin_post_nopriv_sns_handle_subscription', 'sns_handle_subscription');
add_action('admin_post_sns_handle_subscription', 'sns_handle_subscription');

add_action('wp_ajax_sns_ajax_subscribe', 'sns_ajax_subscribe');
add_action('wp_ajax_nopriv_sns_ajax_subscribe', 'sns_ajax_subscribe');

function sns_ajax_subscribe() {
    check_ajax_referer('sns_nonce', 'nonce');

    global $wpdb;
    $table_name = $wpdb->prefix . 'sns_subscribers';
    $email = isset($_POST['sns_email']) ? sanitize_email($_POST['sns_email']) : '';

    if (!is_email($email)) {
        wp_send_json_error(['message' => 'Invalid email address.']);
    }

    $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE email = %s", $email));
    if ($exists) {
        wp_send_json_error(['message' => 'You are already subscribed.']);
    }

    $wpdb->insert($table_name, ['email' => $email]);

    // Notify admin
    $admin_email = 'developer@mpgstone.com';
    $headers = ['Cc: digital@mpgstone.com'];
    wp_mail($admin_email, 'New Subscription', "New subscriber: $email", $headers);

    wp_send_json_success(['message' => 'Subscription successful!']);
}

function sns_display_message() {
    if (isset($_GET['sns_msg'])) {
        $msg = sanitize_text_field($_GET['sns_msg']);
        $alert_message = '';

        if ($msg === 'invalid_email') {
            $alert_message = 'Invalid email address.';
        } elseif ($msg === 'already_subscribed') {
            $alert_message = 'You are already subscribed.';
        } elseif ($msg === 'success') {
            $alert_message = 'Subscription successful!';
        }

        if ($alert_message) {
            echo "<script>
                setTimeout(function() {
                    alert('$alert_message');
                    window.location.href = window.location.href.split('?')[0]; // Refresh page without parameters
                }, 500);
            </script>";
        }
    }
}
add_action('wp_footer', 'sns_display_message');




// Admin Menu
function sns_admin_menu() {
    add_menu_page('Newsletter Subscribers', 'Newsletter', 'manage_options', 'sns_admin', 'sns_admin_page');
}
add_action('admin_menu', 'sns_admin_menu');

// Admin Dashboard Page
function sns_admin_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'sns_subscribers';
    $subscribers = $wpdb->get_results("SELECT * FROM $table_name");
    ?>
    <style>
        /* Admin Table Styles */
.wp-list-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-family: Arial, sans-serif;
}

.wp-list-table th, 
.wp-list-table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
    
}

.wp-list-table th {
    background-color: #615a52;
    color: white;
    font-weight: bold;
    
}

.wp-list-table tr:nth-child(even) {
    background-color: #f9f9f9;
}

.wp-list-table tr:hover {
    background-color: #f1f1f1;
}

/* Delete Button Style */
.sns-delete-btn {
    background-color: #ff4d4d;
    color: white;
    border: none;
    padding: 5px 10px;
    cursor: pointer;
    border-radius: 4px;
}

.sns-delete-btn:hover {
    background-color: #cc0000;
}
.sns-button-danger {
    background-color: #d63638; /* WordPress red */
    border-color: #b32d2e;
    color: white;
}

.sns-button-danger:hover {
    background-color: #b32d2e;
    border-color: #82071e;
    color: white;
}
.all-delete {
    margin: 15px 0 15px 0;
}
.select-all{
    margin: 15px 0 15px 0;
}
.select-all {
    margin: 15px 0 15px 0;
    background: #91805e;
    color: #fff;
    padding: 10px;
    text-transform: uppercase;
    border: none;
    width: 20%;
}
table.wp-list-table.widefat.fixed.striped thead tr th {
    color: #fff !important;
}
h1.newsletter_heading {
    text-align: center;
    font-size: 30px;
    font-weight: 800;
}
.newsletter_shortcode {
    font-size: 20px;
    font-weight: 700;
    margin: 12px 0 12px 0;
}

    </style>
    <div class="wrap">
        <h1 class="newsletter_heading">Newsletter Subscribers</h1>
        <div class="newsletter_shortcode"> Shortcode: [sns_form]</div>
        <form method="post">
            <!-- <textarea name="sns_email_message" placeholder="Write your message" required></textarea> -->
            <?php wp_editor('', 'sns_email_message', ['textarea_name' => 'sns_email_message']); ?>
            <button type="submit" name="sns_send_email" class="select-all">Send to All</button>
        </form>
        <h2>Subscribers</h2>
        <table class="wp-list-table widefat fixed striped">
            <!-- <tr><th>Email</th><th>Date</th><th>Action</th></tr> -->
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Date Subscribed</th>
                    <th>Action</th>
                </tr>
            </thead>
            <?php foreach ($subscribers as $sub) {
                echo "<tr>
                        <td>{$sub->id}</td>
                        <td>{$sub->email}</td>
                        <td>{$sub->created_at}</td>
                        <td>
                            <form method='post' style='display:inline;'>
                                <input type='hidden' name='sns_delete_individual' value='{$sub->id}'>
                                <button type='submit'class='sns-delete-btn'>Delete</button>
                            </form>
                        </td>
                      </tr>";
            } ?>
        </table>
        <form method="post">
            <button type="submit" name="sns_delete_all" class="sns-delete-btn all-delete">Delete All Data</button>
        </form>

        <div class="newsletter_shortcode"> Shortcode: [sns_form]</div>
    </div>
    <?php
    sns_handle_admin_actions();
}

// Handle Admin Actions
function sns_handle_admin_actions() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'sns_subscribers';
    
    if (isset($_POST['sns_send_email']) && !empty($_POST['sns_email_message'])) {
        $message = sanitize_textarea_field($_POST['sns_email_message']);
        $subscribers = $wpdb->get_col("SELECT email FROM $table_name");
        $headers = ['Cc: digital@mpgstone.com'];
        foreach ($subscribers as $email) {
            wp_mail($email, 'Newsletter Update', $message, $headers);
        }
        echo '<p style="color:green;">Email sent to all subscribers.</p>';
        echo '<meta http-equiv="refresh" content="0">';
    }
    
    if (isset($_POST['sns_delete_all'])) {
        $wpdb->query("TRUNCATE TABLE $table_name");
        echo '<p style="color:red;">All data deleted.</p>';
        echo '<meta http-equiv="refresh" content="0">';
    }
    
    if (isset($_POST['sns_delete_individual'])) {
        $id = intval($_POST['sns_delete_individual']);
        $wpdb->delete($table_name, ['id' => $id]);
        echo '<p style="color:red;">Subscriber deleted.</p>';
        echo '<meta http-equiv="refresh" content="0">';
    }
}
