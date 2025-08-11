<?php
/**
 * Plugin Name: WooCommerce Cart Counter with Auto Refresh
 * Description: A WooCommerce plugin to update the cart counter and refresh the page when a product is added to the cart using AJAX.
 * Version:     1.0
 * Author:      Senior Developer Dhananjay Gupta
 * Author URI:  
 * License:     GPL2
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Enqueue JavaScript file
function woo_cart_refresh_scripts() {
    if (function_exists('is_woocommerce')) {
        wp_enqueue_script('woo-cart-refresh-ajax', plugin_dir_url(__FILE__) . 'cart-ajax.js', array('jquery'), null, true);
        wp_localize_script('woo-cart-refresh-ajax', 'wc_cart_refresh_params', array(
            'ajax_url' => admin_url('admin-ajax.php')
        ));
    }
}
add_action('wp_enqueue_scripts', 'woo_cart_refresh_scripts');

// AJAX Handler to Get Updated Cart Count
add_action('wp_ajax_update_cart_count', 'woo_update_cart_count');
add_action('wp_ajax_nopriv_update_cart_count', 'woo_update_cart_count');

function woo_update_cart_count() {
    echo json_encode([
        'cart_count' => WC()->cart->get_cart_contents_count()
    ]);
    wp_die();
}

// Display Cart Counter in Header
function woo_display_cart_counter() {
    ?>
    <div class="header-cart">
        <!-- <a href="<?php echo wc_get_cart_url(); ?>" class="cart-link">
            🛒 Cart (<span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>)
        </a> -->
        <a href="<?php echo wc_get_cart_url(); ?>">
            <div class="wrap">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icons/cart.png"
            alt="cart" class="img-fluid"><span class="cart-count cart-counter-mobile"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
            </div>
        </a>
    </div>
    <?php
}
// add_action('wp_head', 'woo_display_cart_counter');

// Shortcode for Cart Counter (Optional)
function woo_cart_counter_shortcode() {
    ob_start();
    woo_display_cart_counter();
    return ob_get_clean();
}
add_shortcode('woo_cart_counter', 'woo_cart_counter_shortcode');
