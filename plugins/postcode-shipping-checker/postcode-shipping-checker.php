<?php
/*
Plugin Name: Postcode Shipping Checker
Description: Search UK postcodes and show shipping info using multiple CSV chunks.
Version: 2.0
Author: Dhananjay Gupta(Software Engineer)
*/

if (!defined('ABSPATH')) exit;

// Include AJAX handler and shipping class
require_once plugin_dir_path(__FILE__) . 'includes/ajax-handler.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-postcode-shipping-method.php';

// Enqueue frontend JavaScript
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script('psc-script', plugins_url('/assets/script.js', __FILE__), ['jquery'], null, true);
    wp_localize_script('psc-script', 'psc_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('psc_nonce'),
    ]);
});

// Register custom shipping method
add_filter('woocommerce_shipping_methods', function($methods) {
    $methods['postcode_shipping'] = 'WC_Shipping_Postcode_Rates';
    return $methods;
});

// Shortcode for displaying the postcode checker form
add_shortcode('postcode_shipping_checker', function () {
    ob_start(); ?>
    <div class="psc-container">
        <input type="text" id="psc-postcode" placeholder="Enter UK Postcode">
        <button id="psc-search">Check</button>
        <div id="psc-result"></div>
    </div>
    <?php return ob_get_clean();
});

// Show postcode checker form on cart page
add_action('woocommerce_cart_totals_after_shipping', 'psc_cart_postcode_form');
function psc_cart_postcode_form() {
    ?>
    <div id="psc-cart-form" style="margin-top: 20px;">
        <h3>Check Delivery Options</h3>
        <input type="text" id="psc-postcode" placeholder="Enter UK Postcode" style="width: 100%; padding: 8px;"><br><br>
        <button type="button" id="psc-search">Check Delivery Options</button>
        <div id="psc-result" style="margin-top: 10px;"></div>
    </div>
    <?php
}

// Handle AJAX request to store selected charge in session
add_action('wp_ajax_psc_apply_shipping_charge', 'psc_apply_shipping_charge');
add_action('wp_ajax_nopriv_psc_apply_shipping_charge', 'psc_apply_shipping_charge');
function psc_apply_shipping_charge() {
    check_ajax_referer('psc_nonce', 'nonce');
    $charge = floatval($_POST['charge']);
    WC()->session->set('psc_shipping_charge', $charge);
    wp_send_json_success();
}

// Apply the saved charge to WooCommerce cart
// add_action('woocommerce_cart_calculate_fees', 'psc_add_shipping_fee');
// function psc_add_shipping_fee() {
//     if (is_admin() && !defined('DOING_AJAX')) return;
//     $charge = WC()->session->get('psc_shipping_charge');
//     if ($charge) {
//         WC()->cart->add_fee('Postcode Shipping', $charge, true);
//     }
// }
