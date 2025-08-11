<?php
/*Template Name: Home Page */
get_header();

// Check value exists.?>
<main class="main-section">
<?php
if (have_rows('home_page_sections')):

    // Loop through rows.
    while (have_rows('home_page_sections')) : the_row(); ?>

            <?php
            // Case: Banner Section layout.
            if (get_row_layout() == 'banner_sections'): ?>
                <section class="home-banner">
                    <div class="swiper homeBanner">
                        <div class="swiper-wrapper">

                            <?php if (have_rows('banner_content')): ?>
                                <?php while (have_rows('banner_content')) : the_row();
                                    $banner_image = get_sub_field('image');
                                    $banner_header = get_sub_field('heading');
                                    $banner_content = get_sub_field('content');
                                    $shop_now = get_sub_field('shop_now');
                                ?>

                                    <div class="swiper-slide">
                                        <div class="wrapper">
                                            <img
                                                src="<?= $banner_image; ?>"
                                                class="banner-img img-fluid" loading="lazy"
                                                alt="banner img">
                                            <div class="content-box">
                                                <div class="inner">
                                                    <h1><?= $banner_header; ?></h1>
                                                    <p class="my-lg-4 my-3"><?= $banner_content; ?></p>
                                                    <a href="<?= $shop_now; ?>"><button class="banner-btn">
                                                            Shop Now
                                                        </button></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>

                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </section>
            <?php
            // Case: stone collection Section layout.
            elseif (get_row_layout() == 'stone_collection_sections'): ?>
                <section class="stone-collection">
                    <div class="container position-relative">
                        <h2 class="heading text-center mb-4">Our Stone
                            Collections</h2>
                        <div class="swiper stoneCollections py-2">
                            <div class="swiper-wrapper">

                                <?php if (have_rows('collection_content')): ?>
                                    <?php while (have_rows('collection_content')) : the_row();
                                        $image = get_sub_field('image');
                                        $image_id = attachment_url_to_postid($image); // Get attachment ID
                                        $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                                        $title = get_sub_field('title');
                                        $view_collection = get_sub_field('view_collection');
                                        $link = get_sub_field('link');
                                    ?>
                                        <div class="swiper-slide">
                                            <div class="card">
                                                <a href="<?= $link; ?>">
                                                    <div class="wrapper">
                                                        <div class="icn-tool" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-custom-class="custom-tooltip" data-bs-title="Read More">
                                                            <i class="bi bi-bag-fill"></i>
                                                        </div>
                                                        <div class="img-box">
                                                            <img
                                                                src="<?= $image; ?>"
                                                                class="img-fluid"
                                                                loading="lazy" alt="<?= $image_alt; ?>">
                                                        </div>
                                                        <div class="view">
                                                            <span
                                                                class="d-block text-center"><?= $title; ?>
                                                            </span>

                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="swiper-button-next stone-slider-btn"></div>
                        <div class="swiper-button-prev stone-slider-btn"></div>
                    </div>
                </section>
            <?php
            // Case: product Section layout.
            elseif (get_row_layout() == 'popular_section'): ?>
                <section class="products">
                    <div class="container position-relative">
                        <h2 class="heading text-center mb-4"><?php echo esc_html(get_sub_field('title')); ?></h2>
                        <div class="swiper popularProducts pb-2 px-1">
                            <div class="swiper-wrapper">
                                <?php custom_shop_loop(); ?>
                            </div>
                        </div>
                        <div class="swiper-button-next products-slider-btn"></div>
                        <div class="swiper-button-prev products-slider-btn"></div>
                    </div>
                </section>
            <?php
            // Case: Advantage Section layout.
            elseif (get_row_layout() == 'advantage_section'): ?>
                <section class="deck">
                    <div class="container">
                        <div class="row row-cols-lg-5 row-cols-md-3 justify-content-center g-2 row-cols-2">
                            <?php if (have_rows('support_benefit')): ?>
                                <?php while (have_rows('support_benefit')) : the_row();
                                    $icons = get_sub_field('icons');
                                    $image_id = attachment_url_to_postid($icons); // Get attachment ID
                                    $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                                    $title = get_sub_field('title');
                                ?>
                                    <div class="col d-flex">
                                        <div class="card w-100">
                                            <img src="<?= $icons; ?>"
                                                alt="<?= $image_alt; ?>">
                                            <h4><?= $title; ?></h4>
                                        </div>
                                    </div>
                            <?php
                                endwhile;
                            endif;
                            ?>
                        </div>
                    </div>
                </section>
            <?php
            // Case: About Us Section layout.
            elseif (get_row_layout() == 'about_us_section'):
                $about_value = get_sub_field('about_title');
                $about_content = get_sub_field('content');
                $about_button_text = get_sub_field('learn_more');
                $about_link = get_sub_field('link');
                $about_image = get_sub_field('about_image');
                $image_id = attachment_url_to_postid($about_image); // Get attachment ID
                $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                // print_r($text_value);
            ?>
                <section class="about-section">
                    <div class="row gx-0 flex-md-row flex-column-reverse">
                        <div class="col-lg-5 col-md-6">
                            <div class="about-context">
                                <h2><?= $about_value; ?></h2>
                                <p><?= $about_content; ?></p>
                                <a href="<?= $about_link; ?>"><button
                                        class="about-section-btn d-block mx-auto"><?= $about_button_text; ?></button>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-6">
                            <div class="img-box">
                                <img
                                    src="<?= $about_image; ?>"
                                    loading="lazy" class="img-fluid" alt="<?= $image_alt; ?>">
                            </div>
                        </div>
                    </div>
                </section>
            <?php
            // Case: newsletter Section layout.
            elseif (get_row_layout() == 'newsletter_section'):
                $title = get_sub_field('title');
                $bg_image = get_sub_field('background_image');
                $icon = get_sub_field('icon');
                $content = get_sub_field('content');
                $newsletter_forms = get_sub_field('news_letter_form');
                // print_r($text_value);
            ?>
                <section class="newsletter" style="background-image: url(<?= $bg_image; ?>);">
                    <div class="container position-relative z-1">
                        <div class="row">
                            <div class="col-lg-2 offset-lg-2">
                                <div class="icn">
                                    <img src="<?= $icon; ?>"
                                        class="img-fluid" alt="newsletter"
                                        loading="lazy">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="context-box">
                                    <h2><?= $title;  ?></h2>
                                    <p><?= $content;  ?></p>
                                    <div class="input-fields">
                                        <?= $newsletter_forms; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            <?php
            // Case: About Us Section layout.
            elseif (get_row_layout() == 'blogs_section'):
                $title = get_sub_field('blog_title');
                $content = get_sub_field('blog_content');
                // print_r($text_value);
            ?>
                <section class="blogs-section">
                    <div class="container position-relative">
                        <div class="section-title">
                            <h2 class="heading text-center"><?= get_sub_field('blog_title'); ?></h2>
                            <p class="text-center mt-4"><?= $content; ?></p>
                        </div>
                        <div class="swiper homeBlogs mt-4 py-1">
                            <div class="swiper-wrapper">

                                <?php $type = 'blogs';
                                $args = array(
                                    'post_type' => $type,
                                    'post_status' => 'publish',
                                    'order' => 'asc',
                                    // 'posts_per_page' => 3,
                                );
                                $my_query = new WP_Query($args);
                                while ($my_query->have_posts()) : $my_query->the_post();

                                    $image_id = get_post_thumbnail_id(get_the_ID());
                                    $image_url = wp_get_attachment_image_url($image_id, 'full');
                                    $alt_text = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                                    $content = get_field('short_content');

                                ?>
                                    <div class="swiper-slide">
                                        <div class="card">
                                            <div class="img-box">
                                                <img
                                                    src="<?php echo  wp_get_attachment_url(get_post_thumbnail_id()); ?>"
                                                    loading="lazy" class="img-fluid"
                                                    alt="<?= $alt_text; ?>">
                                            </div>

                                            <div class="btm">
                                                <div class="publish-details mb-3">
                                                    <span><?php echo get_the_date('jS M Y'); ?> | By
                                                    <?php the_author(); ?></span>
                                                </div>
                                                <div class="card-des">
                                                    <h4><?php the_title(); ?></h4>
                                                    <!-- <p class="my-3"> <?php //$content = get_the_content(); echo implode(' ', array_slice(explode(' ', $content), 0, 20)); ?></p> -->
                                                     <?php if ($content) {
                                                                    // Strip tags to get plain text
                                                                    $text = wp_strip_all_tags($content);

                                                                    // Limit to 80 words
                                                                    $words = explode(' ', $text);
                                                                    if (count($words) > 15) {
                                                                        $words = array_slice($words, 0, 15);
                                                                        $text = implode(' ', $words) . '...';
                                                                    }

                                                                    echo '<p class="my-3">' . esc_html($text) . '</p>';
                                                                } ?>
                                                    <a class="card-link" href="<?php the_permalink(); ?>">Read
                                                        More</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                <?php endwhile;
                                wp_reset_query(); ?>
                            </div>
                        </div>
                        <div class="swiper-pagination blog-pagi"></div>
                        <div class="swiper-button-next blogs-slider-btn"></div>
                        <div class="swiper-button-prev blogs-slider-btn"></div>
                    </div>
                </section>
            <?php
            // Case: About Us Section layout.
            elseif (get_row_layout() == 'customer_reviews'):
                $title = get_sub_field('title');
                $content = get_sub_field('content');
                $short_content = get_sub_field('short_text');
                // print_r($text_value);
            ?>
                <section class="testimonials">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-4 col-md-6">
                                <div class="context-box">
                                    <h2 class="heading"><?= $title; ?></h2>
                                    <p><?= $content; ?></p>
                                    <div class="stars">
                                        <span class="text-black">4.5</span>
                                        <i class="bi bi-star-fill mx-1"></i>
                                        <span><?= $short_content; ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-6 position-relative">
                                <div class="swiper testimonial pb-1">
                                    <?php
                                    $query = new WP_Query(array(
                                        'post_type'      => 'testimonial',
                                        'posts_per_page' => -1,
                                        'orderby'        => 'date',
                                        'order'          => 'DESC',
                                    ));

                                    if ($query->have_posts()) {
                                        echo '<div class="swiper-wrapper">';
                                        while ($query->have_posts()) {
                                            $query->the_post();
                                            $rating = get_post_meta(get_the_ID(), '_testimonial_rating', true);
                                    ?>
                                            <div class="swiper-slide">
                                                <div class="card">
                                                    <p><?php the_content(); ?></p>
                                                    <div class="stars">
                                                        <?php for ($i = 1; $i <= 5; $i++) {
                                                            echo ($i <= $rating) ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
                                                        } ?>
                                                    </div>
                                                    <div class="address">
                                                        <span><?php the_title(); ?> - UK</span>
                                                    </div>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                        echo '</div>';
                                        wp_reset_postdata();
                                    } else {
                                        echo '<p>No testimonials found.</p>';
                                    }

                                    ?>
                                </div>
                                <div
                                    class="swiper-button-next testi-slider-btn"></div>
                                <div
                                    class="swiper-button-prev testi-slider-btn"></div>
                            </div>
                        </div>
                    </div>
                </section>
                <?php
                // Case: About Us Section layout.
                elseif (get_row_layout() == 'page_content'):
                    $content = get_sub_field('content');
                ?>
                
                <section class="cat-desc">
                    <div class="container">
                        <div class="wrapper">
                            <div class="category-description">
                                <?=  $content; ?>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">
                            <button class="read-more-btn">Read More</button>
                        </div>
                    </div>
                </section>
        
<?php

            endif;
           
        // End loop.
        endwhile;
    // No value.
    else :
    // Do something...
    endif;
?>


 </main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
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
<?php get_footer(); ?>