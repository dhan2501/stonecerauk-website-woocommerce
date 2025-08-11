<?php
get_header();
$term = get_queried_object(); // Get current blog_category term
?>

<main class="main-section">
    <div class="container blog-container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo home_url(); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo site_url('/blogs/'); ?>">Blogs</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html($term->name); ?></li>
            </ol>
        </nav>

        <h1><?php echo esc_html($term->name); ?> Blogs</h1>

        <?php if (!empty($term->description)) : ?>
            <p class="term-description"><?php echo esc_html($term->description); ?></p>
        <?php endif; ?>
    </div>

    <section class="blogs">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <ul class="left-side">
                        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                                <li class="blog mb-4">
                                    <div class="row">

                                        <div class="col-md-12 mb-4">
                                            <div class="img-box">
                                                <?php
                                                $post_id = get_the_ID(); // Get current post ID
                                                $thumbnail_id = get_post_thumbnail_id($post_id); // Get thumbnail ID
                                                $thumbnail_url = wp_get_attachment_image_src($thumbnail_id, 'full')[0]; // Get image URL
                                                $alt_text = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true); // Get alt text

                                                if ($thumbnail_url) {
                                                    echo '<img src="' . esc_url($thumbnail_url) . '" alt="' . esc_attr($alt_text) . '" loading="lazy" class="img-fluid">';
                                                }
                                                ?>
                                                <!-- <img src="<?php echo  wp_get_attachment_url(); ?>" loading="lazy" class="img-fluid" alt=""> -->
                                            </div>
                                        </div>
                                        <div class="col-l2">
                                            <div class="heading-part">
                                                <h2><?php the_title(); ?></h2>
                                                <div class="publish-details mt-2">
                                                    <div class="date">
                                                        <img src="/wp-content/uploads/2025/03/date.png" alt="date" class="img-fluid">
                                                        <span><?php echo get_the_date('d/m/Y'); ?></span>
                                                    </div>
                                                    <div class="topic">
                                                        <img src="<?php echo site_url(); ?>/wp-content/uploads/2025/03/author.png" alt="author" class="img-fluid">
                                                        <span><a href="<?= site_url(); ?>/author/jaya_tripathi/"><?php the_author(); ?></a></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="blog-text">
                                                <?php
                                                $content = get_field('short_content');
                                                if ($content) {
                                                    $text = wp_strip_all_tags($content);
                                                    $words = explode(' ', $text);
                                                    $trimmed = implode(' ', array_slice($words, 0, 80));
                                                    echo '<p>' . esc_html($trimmed) . '...</p>';
                                                }
                                                ?>
                                                <a href="<?php the_permalink(); ?>">
                                                    <button class="blog-btn">
                                                        <span>Continue Reading</span>
                                                        <i class="bi bi-chevron-right ms-2"></i>
                                                    </button>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php endwhile;
                        else : ?>
                            <p>No blogs found under this category.</p>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Optional: Sidebar for recent blogs or blog categories -->
                <div class="col-lg-4">

                    <div class="blogcat recent-blogs mb-3">
                                <h2 class="text-center">Blog Category</h2>
                                
                                <?php
                                $terms = get_terms(array(
                                    'taxonomy' => 'blog_category',
                                    'hide_empty' => false, // Set to true to hide empty categories
                                ));

                                if (!empty($terms) && !is_wp_error($terms)) {
                                    echo '<ul class="blog-categories">';
                                    foreach ($terms as $term) {
                                        echo '<li>';
                                        echo '<a class="d-flex justify-content-between px-2 py-2 bg-white" href="' . esc_url(get_term_link($term)) . '">';
                                        echo esc_html($term->name) . '<span> (' . intval($term->count) . ')</span>';
                                        echo '</a>';
                                        echo '</li>';
                                    }
                                    echo '</ul>';
                                }
                                ?>
                            </div>




                    <div class="recent-blogs">
                        <h2 class="text-center">Recent Blogs</h2>
                        <ul class="blog-list">
                            <?php
                            $args = array(
                                'post_type'      => 'blogs', // Fetch only blog posts
                                'posts_per_page' => 5, // Number of recent posts to show
                                'orderby'        => 'date',
                                'order'          => 'DESC'
                            );

                            $recent_posts = new WP_Query($args);

                            if ($recent_posts->have_posts()) : ?>
                                <ul class="blog-list">
                                    <?php while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
                                        <li class="blog-item">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php
                                                $post_id = get_the_ID(); // Get current post ID
                                                $thumbnail_id = get_post_thumbnail_id($post_id); // Get thumbnail ID
                                                $thumbnail_url = wp_get_attachment_image_src($thumbnail_id, 'full')[0]; // Get image URL
                                                $alt_text = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true); // Get alt text

                                                if ($thumbnail_url) {
                                                    echo '<img src="' . esc_url($thumbnail_url) . '" alt="' . esc_attr($alt_text) . '" loading="lazy" class="img-fluid">';
                                                }
                                                ?>
                                                <h3><?php the_title(); ?></h3>
                                            </a>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                                <?php wp_reset_postdata(); // Reset query 
                                ?>
                            <?php else : ?>
                                <p>No recent posts found.</p>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>