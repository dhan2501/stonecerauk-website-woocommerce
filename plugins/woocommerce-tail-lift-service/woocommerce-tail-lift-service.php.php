<?php

/**
 * Plugin Name: WooCommerce Tail Lift Service
 * Description: Adds a Tail Lift Service checkbox inside WooCommerce Blocks shipping options, applying a £5 charge when selected.
 * Version: 1.1
 * Author: Senior Developer Dhananjay Gupta
 * License: GPL2
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Ensure WooCommerce session is available
add_action('wp_loaded', function () {
    if (WC()->session && !WC()->session->get('tail_lift_service')) {
        WC()->session->set('tail_lift_service', 'no');
    }
});

// Register extra fee for tail lift service in WooCommerce Blocks
add_action('woocommerce_cart_calculate_fees', function () {
    if (WC()->session->get('tail_lift_service') === 'yes') {
        WC()->cart->add_fee('Tail Lift Service', 5, false);
    }
});

// Add Tail Lift Checkbox inside WooCommerce Blocks Shipping Options
add_action('wp_footer', function () {
    if (!is_checkout() && !is_cart()) return;
?>
    <script>
        jQuery(document).ready(function($) {
            // function addTailLiftCheckbox() {
            //     if ($('#tail-lift-option').length === 0) {
            //         var checkboxHTML = `
            //             <div class="wc-block-components-radio-control__label-group">
            //                 <label class="tail-checkbox">
            //                     <i data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="Deliveries carried out on heavy vehicles" class="bi bi-info-circle-fill"></i>
            //                     <input type="checkbox" id="tail-lift-option">
            //                     <span id="tail-lift-text">Add Tail Lift Service <br> <span class="tail-price">£5.00</span></span>
            //                 </label>
            //             </div>`;
            //         $('.wc-block-components-totals-shipping__collaterals').append(checkboxHTML);

            //         const tooltipList = [...document.querySelectorAll('[data-bs-toggle="tooltip"]')]
            //             .map(el => new bootstrap.Tooltip(el));

            //         <?php if (!is_user_logged_in()) : ?>
            //             if (localStorage.getItem('tail_lift_service') === 'yes') {
            //                 $('#tail-lift-option').prop('checked', true);
            //                 $('#tail-lift-text').html(`Tail Lift Service Added <br> <span class="tail-price">£5.00</span>`);
            //             }
            //         <?php endif; ?>
            //     }
            // }
            function addTailLiftCheckbox() {
                if ($('#tail-lift-option').length === 0) {
                    var checkboxHTML = `
            <div class="wc-block-components-radio-control__label-group">
                <label class="tail-checkbox">
                    <i data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="A hydraulic or electric platform fitted to the rear of a lorry, van, or truck, used to raise or lower goods between the ground and the vehicle's load bed." class="bi bi-info-circle-fill"></i>
                    <input type="checkbox" id="tail-lift-option">
                    <span id="tail-lift-text">Add Tail Lift Service <br> <span class="tail-price">£5.00</span></span>
                </label>
            </div>`;
                    $('.wc-block-components-totals-shipping__collaterals').append(checkboxHTML);

                    // Activate Bootstrap tooltips
                    const tooltipList = [...document.querySelectorAll('[data-bs-toggle="tooltip"]')]
                        .map(el => new bootstrap.Tooltip(el));

                    // Load previous selection from session/localStorage
                    <?php if (is_user_logged_in()) : ?>
                        var serviceStatus = '<?php echo WC()->session->get('tail_lift_service'); ?>';
                        if (serviceStatus === 'yes') {
                            $('#tail-lift-option').prop('checked', true);
                            $('#tail-lift-text').html(`Tail Lift Service Added <br> <span class="tail-price">£5.00</span>`);
                        }
                    <?php else : ?>
                        if (localStorage.getItem('tail_lift_service') === 'yes') {
                            $('#tail-lift-option').prop('checked', true);
                            $('#tail-lift-text').html(`Tail Lift Service Added <br> <span class="tail-price">£5.00</span>`);
                        }
                    <?php endif; ?>
                }
            }


            const cartObserver = new MutationObserver(() => {
                if (document.querySelector(".wc-block-components-totals-shipping__collaterals")) {
                    addTailLiftCheckbox();
                    cartObserver.disconnect();
                }
            });
            cartObserver.observe(document.body, {
                childList: true,
                subtree: true
            });

            // Add single modal container if not exists
            const popupModalHTML = `
    <div class="add-to-cart-modal">
        <div class="wrapper">
            <div class="top-prt">
                <span class="success">Success</span>
                <i class="bi bi-x-lg"></i>
            </div>
            <div class="message-prt">
                <span class="d-block"></span>
            </div>
        </div>
    </div>`;

            // Append the custom modal to the body once
            $('body').append(popupModalHTML);

            $(document).on('change', '#tail-lift-option', function() {
                var isChecked = $(this).is(':checked') ? 'yes' : 'no';

                <?php if (!is_user_logged_in()) : ?>
                    localStorage.setItem('tail_lift_service', isChecked);
                <?php endif; ?>

                if (isChecked === 'yes') {
                    $('#tail-lift-text').html(`Tail Lift Service Added <br> <span class="tail-price">£5.00</span>`);
                } else {
                    $('#tail-lift-text').html(`Add Tail Lift Service <br> <span class="tail-price">£5.00</span>`);
                }

                // AJAX to update the cart
                $.ajax({
                    type: 'POST',
                    url: '<?php echo esc_url(admin_url('admin-ajax.php')); ?>',
                    data: {
                        action: 'update_tail_lift_service_wc_blocks',
                        tail_lift: isChecked
                    },
                    success: function() {
                        $(document.body).trigger('update_checkout');

                        // Set message
                        var message = isChecked === 'yes' ?
                            'Tail Lift Service has been <strong>added</strong> to your order!' :
                            'Tail Lift Service has been <strong>removed</strong> from your order!';

                        // Inject message into the custom modal
                        $('.add-to-cart-modal .message-prt span').html(message);

                        // Show the modal
                        $('.add-to-cart-modal').addClass('show');

                        // Optional: Auto-hide after 3s
                        setTimeout(function() {
                            $('.add-to-cart-modal').removeClass('show');
                            location.reload();
                        }, 3000);
                    }
                });
            });

            // Optional: Close button inside modal
            $(document).on('click', '.add-to-cart-modal .bi-x-lg', function() {
                $('.add-to-cart-modal').removeClass('show');
            });

        });
    </script>
<?php
});

// Handle AJAX request to save checkbox state in WooCommerce session
add_action('wp_ajax_update_tail_lift_service_wc_blocks', 'update_tail_lift_service_wc_blocks');
add_action('wp_ajax_nopriv_update_tail_lift_service_wc_blocks', 'update_tail_lift_service_wc_blocks');
function update_tail_lift_service_wc_blocks()
{
    if (isset($_POST['tail_lift'])) {
        WC()->session->set('tail_lift_service', $_POST['tail_lift']);
    }
    wp_die();
}
