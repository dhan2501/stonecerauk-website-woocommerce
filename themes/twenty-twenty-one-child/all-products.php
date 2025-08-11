<?php
/*Template Name: All Products */
get_header();
?>
<main class="main-section">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= site_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active"
                            aria-current="page">Products</li>
                    </ol>
                </nav>
            </div>
            <section class="category-page">
                <div class="container">
                    <div class="page-des mb-4">
                        <h1>Products</h1>
                    </div>
                </div>
                <hr class="divider">
            </section>
            <div class="container">
                <div class="sort-by">
                    <div class="text">
                        <span>Sort By:</span>
                    </div>
                    <ul class="sort-items">
                        <li class="item">
                            <a href="?orderby=recommended">
                                <div class="content">Recommended</div>
                            </a>
                        </li>
                        <li class="item">
                            <a href="?orderby=date">
                                <div class="content">New</div>
                            </a>
                        </li>
                        <li class="item">
                            <a href="?orderby=price_asc">
                                <div class="content">Price: Low to High</div>
                            </a>
                        </li>
                        <li class="item">
                            <a href="?orderby=price_desc">
                                <div class="content">Price: High to Low</div>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
            <section class="all-products products">
                <div class="container">
                    <div class="row g-md-4 g-2" id="product-list">
                        <?php
                        $orderby = isset($_GET['orderby']) ? sanitize_text_field($_GET['orderby']) : 'date'; // Default to "New"
                        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                                            $args = array(
                                'post_type'      => 'product',
                                'posts_per_page' => 12, // Change as needed
                                'paged' => $paged,
                            );
                            // Apply sorting based on selected option
                        switch ($orderby) {
                            case 'recommended':
                                $args['orderby'] = 'rand'; // Random products for "Recommended"
                                break;
                            case 'date':
                                $args['orderby'] = 'date';
                                $args['order'] = 'DESC'; // Newest first
                                break;
                            case 'price_asc':
                                $args['meta_key'] = '_price';
                                $args['orderby'] = 'meta_value_num';
                                $args['order'] = 'ASC';
                                break;
                            case 'price_desc':
                                $args['meta_key'] = '_price';
                                $args['orderby'] = 'meta_value_num';
                                $args['order'] = 'DESC';
                                break;
                        }

    $loop = new WP_Query($args);
    if ($loop->have_posts()) : ?>
                <?php while ($loop->have_posts()) : $loop->the_post(); global $product; 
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
                ?>
                    <div class="col-xl-3 col-lg-4 col-6" >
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
                                                    
                                                    <!-- Inc VAT -->
                                                     <?php
                                                    echo do_shortcode('[shortcode_per_m2_mini]');
                                                    ?>
                                                </span>
                                            </div>
                                            <div class="right-side">
                                                <span class="d-block">Per Pack<span class="vat">Inc. VAT</span></span>
                                                <span class="price d-block">
                                                    <?php
                                                    if ($product->is_type('variable')) {
                                                        $prices = $product->get_variation_prices();
                                                        $min_price = !empty($prices['price']) ? min($prices['price']) : 0;
                                                        echo '<span Class="from_style">From: </span> ' . wc_price($min_price) . '';
                                                    } else {
                                                        echo '<span Class="from_style">From: </span> ' . wc_price(get_post_meta($product->get_id(), '_price_per_pack', true)) . '';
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
                <!-- <div class="custom-pagination"> -->
                <?php //$total_pages = $loop->max_num_pages; ?>

                <?php 
                // if ($total_pages > 1){

                //         $current_page = max(1, get_query_var('paged'));

                //         echo paginate_links(array(
                //             'base' => get_pagenum_link(1) . '%_%',
                //             'format' => '/page/%#%',
                //             'current' => $current_page,
                //             'total' => $total_pages,
                //             // 'prev_text'    => __('« prev'),
                //             // 'next_text'    => __('next »'),
                //         ));
                //     }
                    ?>    
                <?php //else :?>
                <!-- <h3><?php //_e('404 Error&#58; Not Found', ''); ?></h3> -->
                <!-- </div> -->

                <div class="custom-pagination">
                <?php 
                        // $total_pages = $loop->max_num_pages;
                
                        // if ($total_pages > 1) {
                        //     $current_page = max(1, get_query_var('paged') ? get_query_var('paged') : 1);
                
                        //     $query_args = array();
                        //     if (isset($_GET['orderby'])) {
                        //         $query_args['orderby'] = sanitize_text_field($_GET['orderby']);
                        //     }
                
                        //     echo paginate_links(array(
                        //         'base'      => esc_url_raw(add_query_arg(array_merge($query_args, array('paged' => '%#%')))),
                        //         'format'    => '',
                        //         'current'   => $current_page,
                        //         'total'     => $total_pages,
                        //     ));
                        // }
                        $total_pages = $loop->max_num_pages;

                        if ($total_pages > 1) {
                            $current_page = max(1, get_query_var('paged'));

                            $query_args = [];
                            if (isset($_GET['orderby'])) {
                                $query_args['orderby'] = sanitize_text_field($_GET['orderby']);
                            }

                            $big = 999999999; // an unlikely integer

                            echo paginate_links(array(
                                'base'    => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
                                'format'  => '/page/%#%/',
                                'current' => $current_page,
                                'total'   => $total_pages,
                                'add_args' => $query_args,
                            ));
                        }
                    ?>
                </div>
            
    <?php endif;
    
    wp_reset_postdata();

?>

                    </div>
                </div>
            </section>
        </main>

<?php get_footer(); ?>