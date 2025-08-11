<?php
if (!defined('ABSPATH')) {
    exit;
}

// Add product to wishlist
function cw_add_to_wishlist()
{
    check_ajax_referer('wishlist_nonce', 'nonce');

    $product_id = intval($_POST['product_id']);
    $wishlist = isset($_COOKIE['wishlist']) ? json_decode(stripslashes($_COOKIE['wishlist']), true) : [];

    if (!in_array($product_id, $wishlist)) {
        $wishlist[] = $product_id;
    }

    setcookie('wishlist', json_encode($wishlist), time() + 3600 * 24 * 30, '/'); // 30-day cookie
    wp_send_json_success(['message' => 'Added to Wishlist', 'wishlist' => $wishlist]);
}
add_action('wp_ajax_cw_add_to_wishlist', 'cw_add_to_wishlist');
add_action('wp_ajax_nopriv_cw_add_to_wishlist', 'cw_add_to_wishlist');

// Remove product from wishlist
function cw_remove_from_wishlist()
{
    check_ajax_referer('wishlist_nonce', 'nonce');

    $product_id = intval($_POST['product_id']);
    $wishlist = isset($_COOKIE['wishlist']) ? json_decode(stripslashes($_COOKIE['wishlist']), true) : [];

    if (($key = array_search($product_id, $wishlist)) !== false) {
        unset($wishlist[$key]);
    }

    setcookie('wishlist', json_encode($wishlist), time() + 3600 * 24 * 30, '/');
    wp_send_json_success(['message' => 'Removed from Wishlist', 'wishlist' => array_values($wishlist)]);
}
add_action('wp_ajax_cw_remove_from_wishlist', 'cw_remove_from_wishlist');
add_action('wp_ajax_nopriv_cw_remove_from_wishlist', 'cw_remove_from_wishlist');


function cw_add_wishlist_icon()
{
    global $product;
    $product_id = $product->get_id();
    $wishlist = isset($_COOKIE['wishlist']) ? json_decode(stripslashes($_COOKIE['wishlist']), true) : [];
    $added = in_array($product_id, $wishlist) ? 'added' : '';

    echo '<button class="wishlist-icon ' . $added . '" data-product-id="' . esc_attr($product_id) . '">'
        . ($added ? '❤️' : '🤍') . '</button>';
}
add_action('woocommerce_after_shop_loop_item', 'cw_add_wishlist_icon', 20);
// add_action('woocommerce_single_product_summary', 'cw_add_wishlist_icon', 35);
add_shortcode('product_wishlist', 'cw_add_wishlist_icon');


function cw_display_wishlist()
{
    $wishlist = isset($_COOKIE['wishlist']) ? json_decode(stripslashes($_COOKIE['wishlist']), true) : [];

    if (empty($wishlist)) {
        return '
            <div class="wp-block-woocommerce-empty-cart-block wishlist-empty"><h2 class="wp-block-heading has-text-align-center with-empty-cart-icon wc-block-cart__empty-cart__title">Your wishlist is currently empty!</h2>

<div class="wp-block-buttons is-layout-flex wp-block-buttons-is-layout-flex"><div class="wp-block-button empty-products-list"><a class="wp-block-button__link wp-element-button" href="/products/">View Products</a></div></div></div>';
    }

    $output = '
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active"
                            aria-current="page">Wishlist</li>
                    </ol>
                </nav>
            </div>
            <section class="category-page">
                <div class="container">
                    <div class="page-des mb-4">
                        <h1>My Wishlist</h1>
                    </div>
                </div>
                <hr class="divider">
            </section>
            <section class="wishlists">
                <div class="container">
                    <div class="table-responsive">
                        <table class="shop_table variations_table table">
                         <thead class="table-head">
                                <tr>
                                    <th>Product Image</th>
                                    <th>Product Name</th>
                                    <th>Product Details</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>';
    foreach ($wishlist as $product_id) {
        $product = wc_get_product($product_id);
        // if ($product) {
        //     $price = $product->is_type('variable') ? $product->get_price_html() : wc_price($product->get_price());
        //     // $output .= '<main class="main-section"><div class="container"><div class="row"><div class="wishlist-list"><div class="col-md-4"><li class="wishlist-item" data-product-id="' . esc_attr($product_id) . '">
        //     //             <a href="' . get_permalink($product_id) . '">' . $product->get_image() . ' ' . $product->get_name() . ' ' . $price . '</a>
        //     //             <button class="remove-from-wishlist" data-product-id="' . esc_attr($product_id) . '">❌</button>
        //     //         </li></div></div></div></div></main>';




        // }

        if ($product) {
            $price = $product->is_type('variable') ? $product->get_price_html() : wc_price($product->get_price());

            // Get product image or fallback
            $image_data = wp_get_attachment_image_src($product->get_image_id(), 'medium');

            if (!$image_data) {
                error_log("Image not found for product ID: " . $product->get_id()); // Log error for debugging
            }

            $image_url = $image_data ? $image_data[0] : site_url('/wp-content/uploads/woocommerce-placeholder.png');



            // Get product alt text (WooCommerce uses title as alt text)
            $alt_text = get_post_meta($product->get_image_id(), '_wp_attachment_image_alt', true);
            $alt_text = $alt_text ?: $product->get_name(); // Fallback to product name if no alt text

            $output .= '<tr data-product-id="' . esc_attr($product_id) . '" class="wishlist-item">
                            <td class="img-cell">
                                <div class="wrap">
                                    <a href="' . get_permalink($product_id) . '"><img src="' . esc_url($image_url) . '" loading="lazy" alt="' . esc_attr($alt_text) . '" title="' . esc_attr($alt_text) . '" class="img-fluid"></a>
                                </div>
                            </td>
                            <td>
                                <div class="wrap">
                                    <a href="' . get_permalink($product_id) . '"><span> ' . esc_html($product->get_name()) . ' </span></a>
                                </div>
                            </td>
                            <td>
                                <div class="wrap">
                                    <a href="' . get_permalink($product_id) . '"><span class="prod-page-table-cart-btn button add-to-cart-btn">View</span></a>
                                </div>
                            </td>
                            <td>
                                <div class="wrap">
                                    <button class="delete-btn remove-from-wishlist" data-product-id="' . esc_attr($product_id) . '">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>';
        }
    }
    $output .= '</tbody>
                        </table>
                    </div>
                </div>
            </section>';

    return $output;
}
add_shortcode('custom_wishlist', 'cw_display_wishlist');


// Get Wishlist Count
function cw_get_wishlist_count()
{
    $wishlist = isset($_COOKIE['wishlist']) ? json_decode(stripslashes($_COOKIE['wishlist']), true) : [];
    wp_send_json_success(['count' => count($wishlist)]);
}
add_action('wp_ajax_cw_get_wishlist_count', 'cw_get_wishlist_count');
add_action('wp_ajax_nopriv_cw_get_wishlist_count', 'cw_get_wishlist_count');


function show_header_counter()
{
    $wishlist = isset($_COOKIE['wishlist']) ? json_decode(stripslashes($_COOKIE['wishlist']), true) : [];
    $wishlist_count = count($wishlist);
?>
    <a href="<?php echo site_url('/wishlist/'); ?>">
        <div class="wrap">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icons/liked.png" alt="favourite" class="img-fluid"><span class="wishlist-count-mobile"><?php echo esc_html($wishlist_count); ?></span>
        </div>
    </a>
<?php }
add_shortcode('head_show', 'show_header_counter');
