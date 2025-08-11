<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

get_header('shop'); ?>
<main class="main-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= site_url(); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url(); ?>/product-category/">Product Category</a></li>
                <?php if (is_product_category()) : ?>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?php echo esc_html(single_cat_title('', false)); ?>
                    </li>
                <?php endif; ?>
            </ol>
        </nav>
    </div>
    <section class="category-page">
        <div class="container">
            <div class="page-des mb-4">
                <?php
                if (is_product_category()) {
                    $category = get_queried_object();
                    echo '<h1>' . esc_html($category->name) . '</h1>';
                }
                ?>
                <?php
                if (is_product_category()) {
                    $category = get_queried_object();
                    $shortdescription = get_field('short_description', 'product_cat_' . $category->term_id);
                    if ($shortdescription) {
                        echo '<p>' . $shortdescription . '</p>';
                    }
                }
                ?>
            </div>
        </div>
        <hr class="divider">
    </section>
    <section class="woocommerce-custom-container cat-filter">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    <aside class="woocommerce-custom-sidebar filter-opt">
                        <div class="fil-top">
                            <span class="filter-text">Filters</span>
                            <i class="bi bi-x-lg close-filter"></i>
                        </div>
                        <?php
                        echo do_shortcode('[shortside]');
                        ?>
                    </aside>
                </div>

                <div class="col-lg-9 col-md-8">
                    <div class="woocommerce-custom-main">
                        <div class="top-optns">
                            <button class="filter-btn"><i class="bi bi-funnel"></i> <span>Filters</span></button>

                            <div class="sort-by mt-0">
                                <div class="text">
                                    <span>Sort By:</span>
                                </div>
                                <ul class="sort-items">
                                    <?php
                                    $sort_options = [
                                        'menu_order'  => 'Recommended',
                                        'date'        => 'New',
                                        'price'       => 'Price: Low to High',
                                        'price-desc'  => 'Price: High to Low',
                                    ];

                                    $current_orderby = isset($_GET['orderby']) ? $_GET['orderby'] : 'menu_order';

                                    foreach ($sort_options as $key => $label) :
                                        $active_class = ($current_orderby === $key) ? 'active' : ''; // Add active class if selected
                                    ?>
                                        <li class="item <?php echo esc_attr($active_class); ?>">
                                            <a href="<?php echo esc_url(add_query_arg('orderby', $key)); ?>">
                                                <div class="content"><?php echo esc_html($label); ?></div>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <style>
                            .sort-items .item.active a {
                                font-weight: bold;
                                color: #000;
                            }
                        </style>
                        <?php if (woocommerce_product_loop()) : ?>
                            <div class="all-products products">
                                <div class="row g-3">
                                    <?php while (have_posts()) : the_post(); ?>
                                        <?php
                                        global $product;

                                        $product_id = $product->get_id();

                                        // Get the product image ID
                                       $image_id = get_post_thumbnail_id($product_id);
                       
                                       // Get the product image URL
                                       $image_url = wp_get_attachment_url($image_id);
                       
                                       // Get the alt text for the image
                                       $alt_text = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                       
                                       // Fallback for alt text in case it's empty
                                       if (empty($alt_text)) {
                                           $alt_text = 'Product image of ' . get_the_title($product_id); // Default alt text
                                       }
                                        if (!$product) continue;
                                        $price_per_pack = get_post_meta($product->get_id(), '_price_per_pack', true);
                                        $pack_size = $product->get_attribute('pack-size');
                                        ?>

                                        <div class="col-lg-4 col-md-6 col-sm-6 col-12 d-flex">
                                            <div class="card">
                                            <div class="product_wishlist_icon wishlist-size"><?= do_shortcode('[product_wishlist]');?></div>
                                                <a href="<?php the_permalink(); ?>">
                                                    <div class="wrapper">
                                                        <div class="icn-tool" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-custom-class="custom-tooltip" data-bs-title="Read More">
                                                            <i class="bi bi-bag-fill"></i>
                                                        </div>
                                                        <div class="img-box">
                                                            <img src="<?php echo get_the_post_thumbnail_url($product->get_id(), 'medium'); ?>"
                                                                class="img-fluid" loading="lazy" alt="<?php echo esc_attr($alt_text); ?>">
                                                        </div>
                                                        <div class="content-box">
                                                            <div class="cont-des">
                                                                <h3><?php the_title(); ?></h3>
                                                            </div>
                                                           <div class="pricing">
                                                                <div class="left-side">
                                                                    <span class="d-block">Per m<sup>2</sup><span class="vat">Inc. VAT</span></span>
                                                                    <span class="price d-block">
                                                                        <?php
                                                                        if ( $product->is_type( 'variable' ) ) {
                                                                            $variations = $product->get_available_variations();
                                                                            $best_price_data = null;

                                                                            foreach ( $variations as $variation_data ) {
                                                                                $variation = wc_get_product( $variation_data['variation_id'] );
                                                                                $price = (float) $variation->get_price();

                                                                                // Get pack size and format it
                                                                                $pack_size_raw = $variation_data['attributes']['attribute_pa_pack-size'] ?? '';
                                                                                $pack_size = floatval( str_replace( '-', '.', $pack_size_raw ) );

                                                                                if ( $price > 0 && $pack_size > 0 ) {
                                                                                    $per_m2 = $price / $pack_size;

                                                                                    // Save first or better per m² deal
                                                                                    if ( ! $best_price_data || $per_m2 < $best_price_data['per_m2'] ) {
                                                                                        $best_price_data = [
                                                                                            'per_m2' => $per_m2,
                                                                                            'pack_price' => $price,
                                                                                        ];
                                                                                    }
                                                                                }
                                                                            }

                                                                            if ( $best_price_data ) {
                                                                                echo '<span class="from_style">From: </span> £' . number_format( $best_price_data['per_m2'], 2 );
                                                                            } else {
                                                                                echo 'N/A';
                                                                            }
                                                                        } else {
                                                                            echo 'N/A';
                                                                        }
                                                                        ?>
                                                                    </span>
                                                                </div>

                                                                <div class="right-side">
                                                                    <span class="d-block">Per Pack<span class="vat">Inc. VAT</span></span>
                                                                    <span class="price d-block">
                                                                        <?php
                                                                        if ( isset($best_price_data['pack_price']) ) {
                                                                            echo '<span class="from_style">From: </span> ' . wc_price( $best_price_data['pack_price'] );
                                                                        } elseif ( ! $product->is_type('variable') ) {
                                                                            echo '<span class="from_style">From: </span> ' . wc_price( $product->get_price() );
                                                                        } else {
                                                                            echo 'N/A';
                                                                        }
                                                                        ?>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>

                                    <?php endwhile; ?>
                                </div>
                                <div class="pagination-container">
                                    <?php
                                    // $total_pages = wc_get_loop_prop('total_pages'); // Get total pages
                                    // $current_page = wc_get_loop_prop('current_page'); // Get current page

                                    // if ($total_pages > 1) {
                                    //     $pagination_links = paginate_links([
                                    //         'total'   => $total_pages,
                                    //         'current' => $current_page,
                                    //         'format'  => '?paged=%#%',
                                    //         'prev_text' => __('« Prev'),
                                    //         'next_text' => __('Next »'),
                                    //         'type'    => 'array', // Get links as an array
                                    //     ]);

                                    //     if (!empty($pagination_links)) {
                                    //         echo '<ul class="custom-pagination">';
                                    //         foreach ($pagination_links as $link) {
                                    //             echo '<li>' . $link . '</li>';
                                    //         }
                                    //         echo '</ul>';
                                    //     }
                                    // }

                                        $total_pages = wc_get_loop_prop('total_pages'); // Total number of pages
                                        $current_page = wc_get_loop_prop('current_page'); // Current page number

                                        if ($total_pages > 1) {
                                            $pagination_links = paginate_links([
                                                'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                                                'format'    => '',
                                                'total'     => $total_pages,
                                                'current'   => $current_page,
                                                'prev_text' => __('« Prev'),
                                                'next_text' => __('Next »'),
                                                'type'      => 'array', // Return as array to customize HTML
                                            ]);

                                            if (!empty($pagination_links)) {
                                                echo '<ul class="custom-pagination">';
                                                foreach ($pagination_links as $link) {
                                                    echo '<li>' . $link . '</li>';
                                                }
                                                echo '</ul>';
                                            }
                                        }
                                    ?>
                                </div>



                            </div>
                            <?php do_action('woocommerce_after_shop_loop'); ?>
                        <?php else : ?>
                            <?php wc_get_template('loop/no-products-found.php'); ?>
                        <?php endif; ?>








                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php 
    // if (is_product_category()) : 
    //     $category = get_queried_object();
    //     $catdescription = get_field('category_descriptions', 'product_cat_' . $category->term_id);
    //     if ($catdescription) : 
        ?>
            <!-- <section class="cat-desc">
                <div class="container">
                    <div class="wrapper">
                        <div class="category-description">
                            <p><?php echo $catdescription; ?></p>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center">
                        <button class="read-more-btn">Read More</button>
                    </div>
                </div>
            </section> -->
        <?php //endif; ?>
    <?php //endif; ?>
    <?php if (is_product_category() && !is_paged()) : 
    $category = get_queried_object();
    $catdescription = get_field('category_descriptions', 'product_cat_' . $category->term_id);
    if ($catdescription) : ?>
        <section class="cat-desc">
            <div class="container">
                <div class="wrapper">
                    <div class="category-description">
                        <p><?php echo $catdescription; ?></p>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <button class="read-more-btn">Read More</button>
                </div>
            </div>
        </section>
<?php endif; ?>
<?php endif; ?>


</main>
<style>
    img.attachment-woocommerce_thumbnail.size-woocommerce_thumbnail {
        width: 200px !important;
        height: 200px !important;
    }
</style>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const filterNodes = document.querySelectorAll(".filter-select");
        filterNodes.forEach((filter) => {
            filter.addEventListener("click", () => {
                let filterOptionsIcn = filter.children[0];
                let filterOptions = filter.children[1];
                filterOptions.classList.contains("close") ? filterOptions.classList.remove("close") : filterOptions.classList.add("close");
                filterOptionsIcn.classList.contains("open") ? filterOptionsIcn.classList.remove("open") : filterOptionsIcn.classList.add("open");
            })
        });

        const filterBtn = document.querySelector(".cat-filter .filter-btn");
        const sideFilter = document.querySelector(".cat-filter .filter-opt");
        filterBtn.addEventListener("click", () => {
            sideFilter.classList.contains("open") ? sideFilter.classList.remove("open") : sideFilter.classList.add("open");
        });

        const closeFilter = document.querySelector(".cat-filter .close-filter");
        closeFilter.addEventListener("click", () => sideFilter.classList.remove("open"));

        const descriptionWrapper = document.querySelector(".cat-desc .wrapper");
        const readMoreBtn = document.querySelector(".cat-desc .read-more-btn");

        readMoreBtn.addEventListener("click", function() {
            if (descriptionWrapper.classList.contains("read-more")) {
                descriptionWrapper.classList.remove("read-more")
                readMoreBtn.textContent = "Read More";
            } else {
                descriptionWrapper.classList.add("read-more")
                readMoreBtn.textContent = "Read Less";
            }
        });
    });
</script>
<?php get_footer('shop'); ?>