<?php
/**
 * Plugin Name: Custom Wishlist for WooCommerce
 * Description: Adds wishlist functionality to WooCommerce with AJAX support.
 * Version: 1.0
 * Author: Senior Developer Dhananjay Gupta
 */

 if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Enqueue scripts
function cw_enqueue_scripts() {
    wp_enqueue_script('wishlist-script', plugin_dir_url(__FILE__) . 'assets/wishlist.js', array('jquery'), '1.99', true);
    wp_enqueue_style('wishlist-script', plugin_dir_url(__FILE__) . 'assets/wishlist-style.css', array('jquery'), '1.0', true);
    wp_localize_script('wishlist-script', 'wishlist_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('wishlist_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'cw_enqueue_scripts');

// Add AJAX functions
require_once plugin_dir_path(__FILE__) . 'includes/wishlist-functions.php';

