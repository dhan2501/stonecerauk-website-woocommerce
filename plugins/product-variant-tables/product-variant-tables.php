<?php

/**
 * Plugin Name: Custom Product Variant Tables for woocommerce
 * Plugin URI:  https://stonecera.co.uk/
 * Description: A simple plugin to add customer reviews as a custom post type with star ratings. **Shortcode [customer_reviews]**
 * Version:     1.0
 * Author:      Developer Dhananjay
 * Author URI:  https://stonecera.co.uk/
 * License:     GPL2
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}


// Enqueue Stylesheet
function customer_variation_enqueue_styles()
{
    wp_enqueue_style(
        'customer-variation-style',
        plugin_dir_url(__FILE__) . 'variationcustom.css?v=1.1',
        array(),
        '1.3'
    );
    wp_enqueue_script('woo-variation', plugin_dir_url(__FILE__) . 'customvariation.js', array('jquery'), filemtime(plugin_dir_path(__FILE__) . 'customvariation.js'), true);
}
add_action('wp_enqueue_scripts', 'customer_variation_enqueue_styles');

function display_variation_table_with_columns()
{
    global $product;

    if (!$product || !$product->is_type('variable')) {
        return;
    }

    $variations = $product->get_available_variations();
    $attributes = $product->get_attributes();
    // print_r($attributes);
?>
    <div class="table-wrapper">
        <div class="table-responsive single-prod-table">
            <table class="shop_table variations_table table">
                <thead class="table-head">
                    <tr>
                        <?php foreach ($attributes as $attribute_name => $attribute) : ?>
                            <?php if ($attribute_name === 'pa_color') continue; // Skip Color heading 
                            ?>
                            <th><?php echo esc_html(wc_attribute_label($attribute_name)); ?></th>

                        <?php endforeach; ?>
                        <?php
                        // Define the desired attribute order
                        // $attribute_order = ['pa_thickness', 'pa_size', 'pa_finish', 'pa_pcs', 'pa_pack-size'];

                        // foreach ($attribute_order as $attribute_name) : 
                        //     if (isset($attributes[$attribute_name])) :
                        ?>
                        <?php
                        //     endif;
                        // endforeach; 
                        ?>
                        <!-- <th>Price</th> -->
                        <th>Per m²</th>
                        <th>Stock</th>
                        <!-- <th>PCS</th>
                <th>Pack Size</th> -->
                        <th>Qty</th>
                        <th>Price<i class="bi bi-info-circle-fill ms-1" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-custom-class="custom-tooltip" data-bs-title="Inc VAT"></i></th>
                        <th class="action-col" style="display: none;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($variations as $variation) :
                        $variation_id = $variation['variation_id'];
                        $variation_obj = new WC_Product_Variation($variation_id);
                        $price = $variation_obj->get_price();
                        $stock_qty = $variation_obj->get_stock_quantity();
                        $is_in_stock = $variation_obj->is_in_stock();
                        $price_html = wc_price($price);
                        $pack_size_raw = isset($variation['attributes']['attribute_pa_pack-size']) ?
                            str_replace('-', '.', $variation['attributes']['attribute_pa_pack-size']) : 0;
                        $pack_size_value = floatval($pack_size_raw);
                        if ($pack_size_value > 0) {
                            $per_m2_price = $price / $pack_size_value;
                        } else {
                            $per_m2_price = 0;
                        }
                        // $pack_size = get_post_meta($variation_id, 'pa_pack-size', true); // Custom Pack Size Meta Field

                    ?>
                        <tr>
                            <?php foreach ($attributes as $attribute_name => $attribute) : ?>
                                <?php if ($attribute_name === 'pa_color') continue; // Skip the 'Color' attribute 
                                ?>
                                <td>
                                    <?php
                                    $attribute_value = isset($variation['attributes']['attribute_' . $attribute_name]) ?
                                        ucwords(str_replace('-', '.', $variation['attributes']['attribute_' . $attribute_name])) : 'N/A';

                                    // Check if the attribute is 'pa_pack-size' and append extra text
                                    if ($attribute_name === 'pa_pack-size') {
                                        $attribute_value .= ' sqm'; // Append extra text
                                    }
                                    // Convert thickness value if it's in the format 'xx.xx.mm' or 'xx.xxmm'
                                    if ($attribute_name === 'pa_thickness' && preg_match('/^(\d+)\.(\d+)\.?mm$/i', $attribute_value, $matches)) {
                                        $attribute_value = $matches[1] . '-' . $matches[2] . ' mm';
                                    }

                                    // Check if the attribute is 'pa_size' and change "Mix.pack" to "Mix Pack"
                                    if ($attribute_name === 'pa_size' && strtolower($attribute_value) === 'mix.pack') {
                                        $attribute_value = 'Mix Pack';
                                    }


                                    // Special case for 'pa_finish' to remove dots
                                    if ($attribute_name === 'pa_finish') {
                                        $attribute_value = str_replace('.', ' ', $attribute_value);
                                    }
                                    echo esc_html($attribute_value);
                                    ?>

                                </td>
                            <?php endforeach; ?>
                            <!-- <td> <?php //echo $pack_size_value > 0 ? number_format($per_m2_price, 2) . ' /m²' : 'N/A'; ?></td> -->
                             <td>
                             <?php
                                if ( $is_in_stock && $pack_size_value > 0 && $price > 0 ) {
                                    $per_m2_price = $price / $pack_size_value;
                                    echo number_format( $per_m2_price, 2 ) . ' /m²';
                                } else {
                                    echo 'N/A';
                                }
                            ?>
                             </td>
                            <td class="variation-price" data-price="<?php echo esc_attr($price); ?>" hidden>
                                <?php echo $price_html; ?>
                            </td>
                            <td class="variation-stock" data-stock="<?php echo esc_attr($stock_qty); ?>">
                                <?php echo ($is_in_stock ? $stock_qty . ' Stock' : 'Out of Stock'); ?>
                            </td>
                            <!-- <td class="variation-pcs"><?php echo esc_html($pcs); ?></td>
                    <td class="variation-pack-size"><?php echo esc_html($pack_size); ?></td> -->
                            <!--<td class="position-relative">-->
                            <!--    <input type="number" class="variation-qty" value="1" min="1" data-variation-id="<?php echo esc_attr($variation_id); ?>">-->
                            <!--    <p class="stock-warning" style="display: none;"><span>Not enough stock!</span></p>-->
                            <!--</td>-->
                            <td class="position-relative">
                                <input type="number" class="variation-qty" value="1" min="1" data-variation-id="<?php echo esc_attr($variation_id); ?>">
                                <p class="stock-warning" style="display: none;"><span>Not enough stock!</span></p>
                            </td>

                            <!-- <td class="variation-subtotal"><?php echo $price_html; ?></td> -->
                            <td class="cell-heigth-001 variation-subtotal" data-price="<?php echo esc_attr($price); ?>">
                                <?php echo $is_in_stock ? wc_price($price) : wc_price(0); ?>
                            </td>
                            <td class="add-cart-colm border-0" style="display: none;">
                                <!-- <button class="button add-to-cart-btn" data-variation-id="<?php echo esc_attr($variation_id); ?>" <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
                            Add to Cart
                        </button> -->
                                <button class="prod-page-table-cart-btn button add-to-cart-btn" data-variation-id="<?php echo esc_attr($variation_id); ?>"
                                    <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
                                    <?php echo $is_in_stock ? 'Add to Cart' : 'Out of Stock'; ?>
                                </button>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="fixed-action">
            <table class="shop_table variations_table table">
                <thead class="table-head">
                    <tr>
                        <th class="action-col"><span class="text-action">Action</span><span class="text-cart">Cart</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($variations as $variation) :
                        $variation_id = $variation['variation_id'];
                        $variation_obj = new WC_Product_Variation($variation_id);
                        $price = $variation_obj->get_price();
                        $stock_qty = $variation_obj->get_stock_quantity();
                        $is_in_stock = $variation_obj->is_in_stock();
                        $price_html = wc_price($price);
                        // $pack_size = get_post_meta($variation_id, 'pa_pack-size', true); // Custom Pack Size Meta Field

                    ?>
                        <tr>
                            <td class="add-cart-colm border-0">
                                <!-- <button class="button add-to-cart-btn" data-variation-id="<?php echo esc_attr($variation_id); ?>" <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
                            Add to Cart
                        </button> -->
                                <button class="prod-page-table-cart-btn button add-to-cart-btn" data-variation-id="<?php echo esc_attr($variation_id); ?>"
                                    <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
                                    <?php echo $is_in_stock ? '<i class="bi bi-cart-plus-fill"></i>' : '<i class="bi bi-cart-x-fill"></i>'; ?>
                                </button>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="below-table d-block d-sm-none">
        <span>*Please scroll right if required.</span>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const mainTableCartBtns = document.querySelectorAll(".fixed-action .prod-page-table-cart-btn");
            const cellHeigth = document.querySelector(".cell-heigth-001").offsetHeight;
            mainTableCartBtns.forEach(button => {
                button.style.height = `${cellHeigth - 0.5}px`;
                button.addEventListener("click", function() {
                    let variationId = this.getAttribute("data-variation-id");
                    let mainTableRow = document.querySelector(`.single-prod-table .shop_table .add-to-cart-btn[data-variation-id='${variationId}']`);
                    if (mainTableRow) {
                        mainTableRow.click();
                    }
                });
            })
            // document.querySelectorAll(".variation-qty").forEach(function(input) {
            //     input.addEventListener("input", function() {
            //         if (this.value < 1) {
            //             this.value = 1;
            //         }
            //     });
            // });
        });
        jQuery(document).ready(function($) {
            const addToCartModal = document.querySelector(".add-to-cart-modal");
            const modalWrapper = document.querySelector(".add-to-cart-modal .wrapper");
            const addToCartModalCloseBtn = document.querySelector(".add-to-cart-modal .bi-x-lg");
            addToCartModalCloseBtn.addEventListener("click", () => {
                addToCartModal.classList.remove("show");
            })
            addToCartModal.addEventListener("click", (event) => {
                if (!modalWrapper.contains(event.target)) {
                    addToCartModal.classList.remove("show");
                }
            });

            function wc_price_format(price) {
                return '£' + price.toFixed(2);
            }
            // Update subtotal and check stock when quantity changes
            $('.variation-qty').on('input', function() {
                var row = $(this).closest('tr');
                var price = parseFloat(row.find('.variation-price').data('price'));
                var stock = parseInt(row.find('.variation-stock').data('stock'));
                var qty = parseInt($(this).val()) || 1;
                console.log("object1")
                if (qty > stock) {
                    $(this).val(stock);
                    row.find('.stock-warning').show();
                    qty = stock;
                } else {
                    row.find('.stock-warning').hide();
                }

                var subtotal = price * qty;
                row.find('.variation-subtotal').html(wc_price_format(subtotal));
            });
            // AJAX Add to Cart
            $('.add-to-cart-btn').on('click', function(e) {
                e.preventDefault();
                var button = $(this);
                var row = button.closest('tr');
                var variation_id = button.data('variation-id');
                var quantity = row.find('.variation-qty').val();
                var stock = parseInt(row.find('.variation-stock').data('stock'));
                console.log(variation_id)
                if (quantity > stock) {
                    alert('Not enough stock available!');
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: wc_add_to_cart_params.ajax_url,
                    data: {
                        action: 'woocommerce_ajax_add_to_cart',
                        product_id: variation_id,
                        quantity: quantity
                    },
                    beforeSend: function() {
                        button.html('<i class="bi bi-cart-plus-fill"></i>');
                    },
                    success: function(response) {
                        $('.custom-wc-errors ul').empty(); // Clear previous messages
                        if (response.error && response.product_url) {
                            $('.custom-wc-errors ul').append('<li>' + response.error + '</li>');
                            $('.custom-wc-errors').show();
                        } else {
                            $('.custom-wc-errors').hide();
                            button.html('<i class="bi bi-cart-check-fill"></i>');
                            if (!addToCartModal.classList.contains("show")) {
                                addToCartModal.classList.add("show");
                            }
                            setTimeout(function() {
                                button.html('<i class="bi bi-cart-plus-fill"></i>');
                            }, 3000);

                            $(document.body).trigger('wc_fragment_refresh');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('.custom-wc-errors ul').empty();
                        $('.custom-wc-errors ul').append('<li>Something went wrong. Please try again.</li>');
                        $('.custom-wc-errors').show();
                        console.error("AJAX Error:", status, error);
                        console.log("Response Text:", xhr.responseText);
                    }
                });

            });
        });
    </script>

<?php
}
add_action('woocommerce_before_add_to_cart_form', 'display_variation_table_with_columns', 15);


function custom_ajax_add_to_cart()
{
    $product_id = absint($_POST['product_id']);
    $quantity = absint($_POST['quantity']);

    if (!$product_id) {
        echo json_encode(['error' => 'Invalid product']);
        wp_die();
    }

    $cart_item_key = WC()->cart->add_to_cart($product_id, $quantity);

    if ($cart_item_key) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Could not add to cart']);
    }

    wp_die();
}

add_action('wp_ajax_woocommerce_ajax_add_to_cart', 'custom_ajax_add_to_cart');
add_action('wp_ajax_nopriv_woocommerce_ajax_add_to_cart', 'custom_ajax_add_to_cart');
// Shortcode to display WooCommerce cart counter
function custom_cart_counter_shortcode()
{
    $cart_count = WC()->cart->get_cart_contents_count();
    ob_start();
?>
    <div class="wrap position-relative">
        <a href="<?php echo wc_get_cart_url(); ?>" class="cart-counter">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icons/cart.png"
                alt="cart" class="img-fluid"><span class="cart-count cart-counter-mobile">
                <?php echo esc_html($cart_count); ?></span>
        </a>
    </div>
<?php
    return ob_get_clean();
}
add_shortcode('cart_counter', 'custom_cart_counter_shortcode');


function custom_enqueue_cart_update_script()
{
    wp_enqueue_script(
        'cart-counter-update',
        plugin_dir_url(__FILE__) . 'cart-counter.js',
        array('jquery'),
        '1.0',
        true
    );

    wp_localize_script('cart-counter-update', 'cart_ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'custom_enqueue_cart_update_script');


function custom_update_cart_counter()
{
    echo WC()->cart->get_cart_contents_count();
    wp_die();
}
add_action('wp_ajax_update_cart_counter', 'custom_update_cart_counter');
add_action('wp_ajax_nopriv_update_cart_counter', 'custom_update_cart_counter');
