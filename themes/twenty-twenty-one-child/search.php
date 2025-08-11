<?php get_header(); ?>

<main id="search-results-page">
    <h1>Search Results for: "<?php echo get_search_query(); ?>"</h1>

    <?php
    $search_query = get_search_query();
    $args = array(
        'post_type'      => 'product', // Only search for WooCommerce products
        'posts_per_page' => 12, // Number of results per page
        's'              => $search_query,
    );
    $query = new WP_Query($args);
    ?>

    <?php if ($query->have_posts()) : ?>
        <div class="product-grid">
            <?php while ($query->have_posts()) : $query->the_post(); ?>
                <div class="product-item">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium'); ?>
                        <h2><?php the_title(); ?></h2>
                        <span class="price"><?php echo wc_get_product(get_the_ID())->get_price_html(); ?></span>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="pagination">
            <?php 
            echo paginate_links(array(
                'total' => $query->max_num_pages,
            )); 
            ?>
        </div>

    <?php else : ?>
        <p>No products found matching your search.</p>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
</main>

<style>
    #search-results-page {
        width: 80%;
        margin: 0 auto;
        padding: 20px;
    }
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }
    .product-item {
        border: 1px solid #eee;
        padding: 15px;
        text-align: center;
        background: #fff;
    }
    .product-item img {
        width: 100%;
        height: auto;
        object-fit: cover;
    }
    .price {
        color: #0073aa;
        font-weight: bold;
    }
</style>

<?php get_footer(); ?>
