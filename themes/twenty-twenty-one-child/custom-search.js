jQuery(document).ready(function ($) {
    let searchBox = $('#custom_search');
    let searchResults = $('#search_results');

    searchBox.on('keyup', function () {
        let searchQuery = $(this).val().trim();

        if (searchQuery.length > 2) {
            $.ajax({
                type: 'POST',
                url: ajaxurl.ajaxurl, // Use the AJAX URL localized in WordPress
                data: {
                    action: 'custom_search_products_categories',
                    search: searchQuery
                },
                success: function (response) {
                    if (response.trim() !== '') {
                        searchResults.html(response).show();
                    } else {
                        searchResults.html('<p>No results found</p>').show();
                    }
                }
            });
        } else {
            searchResults.hide();
        }
    });

    // Handle click on search results
    $(document).on('click', '.search-item', function () {
        let url = $(this).data('url');

        if (url) {
            window.location.href = url;
        }
    });

    // Hide search results when clicking outside
    $(document).on('click', function (e) {
        if (!searchBox.is(e.target) && !searchResults.is(e.target) && searchResults.has(e.target).length === 0) {
            searchResults.hide();
        }
    });
});
 