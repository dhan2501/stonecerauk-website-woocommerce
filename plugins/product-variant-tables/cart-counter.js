jQuery(document).ready(function ($) {
    function updateCartCounter() {
        $.ajax({
            type: 'POST',
            url: cart_ajax_object.ajax_url,
            data: {
                action: 'update_cart_counter'
            },
            success: function (response) {
                $('.cart-count').text(response);
            }
        });
    }

    // Update cart counter after AJAX Add to Cart
    $(document).on('click', '.add-to-cart-btn', function () {
        setTimeout(updateCartCounter, 1000);
    });

    // Trigger update on WooCommerce cart refresh
    $(document.body).on('wc_fragment_refresh', function () {
        updateCartCounter();
    });
});
