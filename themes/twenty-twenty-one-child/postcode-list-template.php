<?php
/*
Template Name: Postcode List Template
*/
get_header();
?>
<main class="main-section" style="margin-top: 163px;">
    <section class="pincode-page">
        <div class="container">
            <h1 class="heading">Postcode Shipping Rates</h1>

            <input type="text" id="postcode-search" placeholder="Search postcode..." style="margin-bottom: 20px; padding: 5px; width: 300px;">

            <div id="postcode-table">
                <?php
                // Reusable table output function
                function render_postcode_table($results)
                {
                    ob_start();
                    echo '<div class="table-responsive" >
        <table class="table table-striped table-hover">
                <tr>
                <th>Id</th>
                    <th>Postcode</th>
                    <th>Town</th>
                    <th>Region</th>
                    <th>Economy Price</th>
                    <th>Premium Price</th>
                </tr>';
                    $counter = 1;
                    foreach ($results as $row) {
                        echo '<tr>
                    <td>' . $counter . '</td>
                    <td>' . esc_html($row['postcode']) . '</td>
                    <td>' . esc_html($row['town']) . '</td>
                    <td>' . esc_html($row['region']) . '</td>
                    <td>£ ' . number_format($row['economy_price'], 2) . '</td>
                    <td>£ ' . number_format($row['premium_price'], 2) . '</td>
                </tr>';
                        $counter++;
                    }
                    echo '</table></div>';
                    return ob_get_clean();
                }

                global $wpdb;
                $table_name = $wpdb->prefix . 'custom_postcode_shipping';
                $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY postcode ASC", ARRAY_A);
                echo render_postcode_table($results);
                ?>
            </div>
        </div>
    </section>
</main>
<script>
    jQuery(document).ready(function($) {
        $('#postcode-search').on('keyup', function() {
            var searchTerm = $(this).val();

            $.ajax({
                url: '<?php echo admin_url("admin-ajax.php"); ?>',
                type: 'POST',
                data: {
                    action: 'filter_postcode_list',
                    search: searchTerm
                },
                success: function(response) {
                    $('#postcode-table').html(response);
                }
            });
        });
    });
</script>

<?php get_footer(); ?>