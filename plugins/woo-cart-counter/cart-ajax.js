jQuery(function ($) {
    function updateCartCounter() {
        $.ajax({
            url: wc_cart_refresh_params.ajax_url,
            type: 'POST',
            data: { action: 'update_cart_count' },
            success: function (response) {
                $('.cart-count').text(response.cart_count);
                setTimeout(function () {
                    location.reload(); // Auto-refresh page after cart update
                }, 1000); // Adjust delay as needed
            }
        });
    }

    // Update cart count and refresh page when an item is added
    $(document.body).on('added_to_cart removed_from_cart', function () {
        updateCartCounter();
        setTimeout(function () {
            location.reload(); // Auto-refresh page after cart update
        }, 1000); 
    });

    // Ensure cart updates when clicking the "Add to Cart" button
    $(document).on('click', '.ajax_add_to_cart', function () {
        setTimeout(updateCartCounter, 500); // Delay to allow WooCommerce to process
    });

    // // Monitor quantity changes on the cart page
    // $(document).on('change', '.woocommerce-cart-form .qty', function () {
    //     setTimeout(updateCartCounter, 500);
    // });

    // // Detect cart update and refresh button click
    // $(document).on('click', '[name="update_cart"]', function () {
    //     setTimeout(updateCartCounter, 500);
    // });
});
