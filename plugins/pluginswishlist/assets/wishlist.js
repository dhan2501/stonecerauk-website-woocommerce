jQuery(document).ready(function ($) {

    // ✅ Initial Wishlist Counter on Page Load
    function updateWishlistCounter() {
        $.ajax({
            url: wishlist_ajax.ajax_url,
            type: "POST",
            data: {
                action: "cw_get_wishlist_count",
            },
            success: function (response) {
                if (response.success) {
                    $("#wishlist-counter").text(response.count);
                    $(".wishlist-count-mobile").text(response.count);
                    console.log("Wishlist counter updated on load");
                }
            }
        });
    }

    // ✅ Wishlist Icon Click Handler (Add / Remove)
    $(".wishlist-icon").on("click", function () {
        var button = $(this);
        var product_id = button.data("product-id");
        var action = button.hasClass("added") ? "cw_remove_from_wishlist" : "cw_add_to_wishlist";

        $.ajax({
            url: wishlist_ajax.ajax_url,
            type: "POST",
            data: {
                action: action,
                product_id: product_id,
                nonce: wishlist_ajax.nonce
            },
            success: function (response) {
                if (response.success) {
                    // Toggle icon class and heart
                    button.toggleClass("added");
                    button.html(button.hasClass("added") ? "❤️" : "🤍");
                    newsLetter(response.data.message);
                    // ✅ Use response to update count directly
                    if (response.data && Array.isArray(response.data.wishlist)) {
                        let count = response.data.wishlist.length;
                        $(".wishlist-count-mobile").text(count);
                        $("#wishlist-counter").text(count);
                        console.log("Wishlist updated via icon click");
                    }
                }
            }
        });
    });

    // ✅ Remove From Wishlist Page
    $(".remove-from-wishlist").on("click", function () {
        var button = $(this);
        var product_id = button.data("product-id");

        $.ajax({
            url: wishlist_ajax.ajax_url,
            type: "POST",
            data: {
                action: "cw_remove_from_wishlist",
                product_id: product_id,
                nonce: wishlist_ajax.nonce
            },
            success: function (response) {
                if (response.success) {
                    button.closest(".wishlist-item").fadeOut();

                    // ✅ Use updated wishlist to update count
                    if (response.data && Array.isArray(response.data.wishlist)) {
                        let count = response.data.wishlist.length;
                        $(".wishlist-count-mobile").text(count);
                        $("#wishlist-counter").text(count);
                        console.log("Item removed, count updated");
                    }
                }
            }
        });
    }); 

    // ✅ Run Once on Page Load
    updateWishlistCounter();
});
