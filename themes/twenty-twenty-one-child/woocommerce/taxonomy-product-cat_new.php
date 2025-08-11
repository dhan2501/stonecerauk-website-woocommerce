<?php
/**
 * Template Name: Custom Product Category Filter
 */

get_header();

$category = get_queried_object();

function get_product_count_by_price_range($min, $max, $category_id) {
    $meta_query = array(
        array(
            'key' => '_price',
            'value' => array($min, $max),
            'compare' => 'BETWEEN',
            'type' => 'NUMERIC'
        )
    );
    
    $query = new WP_Query(array(
        'post_type' => 'product',
        'meta_query' => $meta_query,
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'id',
                'terms'    => $category_id,
            ),
        ),
    ));
    return $query->found_posts;
}
?>
<main class="main-section">
<div class="container">
    <h1><?php echo esc_html($category->name); ?></h1>
    
    <div class="custom-product-filter">
        <form id="product-filter-form">
            <div class="filter-section">
                <h4>Price Range</h4>
                <ul class="filter-list">
                    <li><label><input type="radio" name="price" class="filter-price" value="30-50"> £30 - £50 (<?php echo get_product_count_by_price_range(30, 50, $category->term_id); ?>)</label></li>
                    <li><label><input type="radio" name="price" class="filter-price" value="50-70"> £50 - £70 (<?php echo get_product_count_by_price_range(50, 70, $category->term_id); ?>)</label></li>
                    <li><label><input type="radio" name="price" class="filter-price" value="70-90"> £70 - £90 (<?php echo get_product_count_by_price_range(70, 90, $category->term_id); ?>)</label></li>
                    <li><label><input type="radio" name="price" class="filter-price" value="90+"> £90+ (<?php echo get_product_count_by_price_range(90, 9999, $category->term_id); ?>)</label></li>
                </ul>
            </div>
            
            <?php
            $attribute_taxonomies = wc_get_attribute_taxonomies();
            if (!empty($attribute_taxonomies)) {
                foreach ($attribute_taxonomies as $attribute) {
                    $taxonomy = 'pa_' . $attribute->attribute_name;
                    $terms = get_terms(array('taxonomy' => $taxonomy, 'hide_empty' => true));
                    if (!empty($terms) && !is_wp_error($terms)) {
                        echo '<div class="filter-section">';
                        echo '<h4>' . esc_html($attribute->attribute_label) . '</h4>';
                        echo '<ul class="filter-list">';
                        foreach ($terms as $term) {
                            $term_slug = esc_attr($term->slug);
                            $term_name = esc_html($term->name);
                            $product_count = $term->count;
                            if ($taxonomy === 'pa_color') {
                                echo '<li><label><input type="checkbox" class="filter-checkbox" data-taxonomy="' . $taxonomy . '" data-term-id="' . esc_attr($term->term_id) . '"><span class="color-box" style="background-color:' . $term_slug . ';"></span> ' . $term_name . ' (' . $product_count . ')</label></li>';
                            } else {
                                echo '<li><label><input type="checkbox" class="filter-checkbox" data-taxonomy="' . $taxonomy . '" data-term-id="' . esc_attr($term->term_id) . '"> ' . $term_name . ' (' . $product_count . ')</label></li>';
                            }
                        }
                        echo '</ul></div>';
                    }
                }
            }
            ?>
        </form>
    </div>
    
    <div id="filtered-products" class="products-grid">
        <?php if (have_posts()) : ?>
            <div class="product-list">
                <?php while (have_posts()) : the_post(); ?>
                    <div class="product-item">
                        <?php wc_get_template_part('content', 'product'); 
                        ?>
                        
                    </div>
                <?php endwhile; ?>
            </div>
            
            <?php woocommerce_pagination(); ?>
        <?php else : ?>
            <p>No products found.</p>
        <?php endif; ?>
    </div>
</div>
        </main>
<script>
jQuery(document).ready(function ($) {
    function apply_filters() {
        let filters = {};
        let category = $('body').attr('class').match(/product_cat-([\w-]+)/);
        category = category ? category[1] : '';
        
        let price = $('input[name="price"]:checked').val();
        if (price) {
            filters['price'] = price;
        }
        
        $('.filter-checkbox:checked').each(function () {
            let taxonomy = $(this).data('taxonomy');
            let term_id = $(this).data('term-id');
            
            if (!filters[taxonomy]) {
                filters[taxonomy] = [];
            }
            filters[taxonomy].push(term_id);
        });
        
        $.ajax({
            type: 'POST',
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            data: {
                action: 'product_filter',
                filters: filters,
                category: category
            },
            beforeSend: function () {
                $('#filtered-products').html('<p>Loading products...</p>');
            },
            success: function (response) {
                $('#filtered-products').html(response);
            }
        });
    }
    
    $('.filter-checkbox, .filter-price').on('change', apply_filters);
    apply_filters();
});
</script>

<?php get_footer(); ?>
