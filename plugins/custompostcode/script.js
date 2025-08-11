jQuery(document).ready(function ($) {
    $('#check_postcode').on('click', function () {
        let postcode = $('#postcode_input').val();

        if (postcode === '') {
            $('#postcode_result').html('<p>Please enter a postcode.</p>');
            return;
        }

        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'check_postcode',
                postcode: postcode,
                security: ajax_object.nonce
            },
            success: function (response) {
                if (response.success) {
                    let town = response.data.town;
                    let region = response.data.region;
                    let economyPrice = response.data.economy;
                    let premiumPrice = response.data.premium;

                    let deliveryMessage = `<p class="mb-2"><strong>Delivery at ${postcode} - ${town}, ${region}</strong></p>
                                           <p>Shipping charges are listed below.</p>`;

                    let shippingOptions = `<p>Economy: £${economyPrice} <i data-bs-toggle="tooltip" data-bs-placement="right" data-bs-custom-class="custom-tooltip" data-bs-title="Delivery will be made within 3-4 days." class="bi bi-info-circle-fill"></i></p>
                                           <p>Premium: £${premiumPrice} <i data-bs-toggle="tooltip" data-bs-placement="right" data-bs-custom-class="custom-tooltip" data-bs-title="Delivery will be made within 1-2 days" class="bi bi-info-circle-fill"></i></p>
                                           <p id="delivery_info"></p>`;

                    $('#postcode_result').html(deliveryMessage + shippingOptions);

                    // Set data-price dynamically
                    $('#select_economy').data('price', economyPrice).show();
                    $('#select_premium').data('price', premiumPrice).show();
                    $('#tail_left_container').show();
                    const tooltipTriggerListProduct = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                    const tooltipListProduct = [...tooltipTriggerListProduct].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
                } else {
                    $('#postcode_result').html('<p>Postcode not found.</p>');
                    $('#select_economy, #select_premium, #tail_left_container').hide();
                }
            }
        });
    });

    function updateShipping(option) {
        let tailLeftChecked = $('#tail_left').prop('checked') ? 'yes' : 'no';
        let economyPrice = $('#select_economy').data('price') || 0;
        let premiumPrice = $('#select_premium').data('price') || 0;
        let estimatedDelivery = '';

        // Calculate estimated delivery date
        let today = new Date();
        if (option === 'economy') {
            today.setDate(today.getDate() + 3); // Economy: 3-4 days
            estimatedDelivery = `Estimated Delivery: ${formatDate(today)} - ${formatDate(new Date(today.getTime() + 86400000))}`;
        } else if (option === 'premium') {
            // today.setDate(today.getDate() + 1); // Premium: 1-2 day
            // // estimatedDelivery = `Estimated Delivery: ${formatDate(today)}`;
            // estimatedDelivery = `Estimated Delivery: ${formatDate(today)} - ${formatDate(new Date(today.getTime() + 86400000))}`;
            today.setDate(today.getDate() + 1); // Premium: 1-2 days
            estimatedDelivery = `Estimated Delivery: ${formatDate(today)} - ${formatDate(new Date(today.getTime() + 86400000))}`;
        }

        $('#delivery_info').html(estimatedDelivery); // Update delivery info text

        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'add_shipping_to_cart',
                shipping_option: option,
                economy_price: economyPrice,
                premium_price: premiumPrice,
                tail_left: tailLeftChecked
            },
            success: function (response) {
                if (response.success) {
                    $('#shipping_message')
                        .html(response.message || "Shipping updated successfully!") // Show message
                        .fadeIn(); // Display message

                    $(document.body).trigger('wc_fragment_refresh'); // Refresh WooCommerce cart totals

                    // Hide the message after 1 second
                    setTimeout(function () {
                        $('#shipping_message').fadeOut();
                    }, 4000);
                } else {
                    $('#shipping_message')
                        .html(response.message || "Failed to update shipping.")
                        .css('color', 'red')
                        .fadeIn();

                    // Hide the message after 1 second
                    setTimeout(function () {
                        $('#shipping_message').fadeOut();
                    }, 4000);
                }
            },
            error: function () {
                $('#shipping_message')
                    .html("Something went wrong. Please try again.")
                    .css('color', 'red')
                    .fadeIn();

                // Hide the message after 1 second
                setTimeout(function () {
                    $('#shipping_message').fadeOut();
                }, 1000);
            }
        });
    }

    let selectedShippingOption = null; // Store user selection

    $('#select_economy').on('click', function () {
        selectedShippingOption = 'economy';
        updateShipping('economy');
    });

    $('#select_premium').on('click', function () {
        selectedShippingOption = 'premium';
        updateShipping('premium');
    });

    $('#tail_left').on('change', function () {
        // if ($(this).prop('checked')) {
        //     alert("Thank you for selecting the Tail Left option!");
        // }

        if (!selectedShippingOption) {
            selectedShippingOption = 'economy'; // Default to economy if not set
        }
        updateShipping(selectedShippingOption);
    });


    // Helper function to format the date as "Day, Month Date"
    function formatDate(date) {
        let options = { weekday: 'long', month: 'long', day: 'numeric' };
        return date.toLocaleDateString('en-GB', options); // UK format
    }
});
