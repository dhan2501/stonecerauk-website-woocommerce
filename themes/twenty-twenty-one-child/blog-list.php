<?php 
/*Template Name: All Blog List  */
get_header();
?>
 <main class="main-section">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo home_url();?>">Home</a></li>
                        <li class="breadcrumb-item active"
                            aria-current="page"><?php the_title(); ?></li>
                    </ol>
                </nav>
            </div>
            <section class="category-page">
                <div class="container">
                    <div class="page-des mb-4">
                        <!-- <h1>Category Heading</h1> -->
                        <p><?php the_content(); ?></p>
                    </div>
                </div>
                <hr class="divider">
            </section>
            <section class="blogs">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-9">
                            <ul class="left-side">
                            <?php $type = 'blogs';
                                            $args=array(
                                            'post_type' => $type,
                                            'post_status' => 'publish',
                                            'order'=>'asc',
                                            // 'category' => news,
                                            // 'posts_per_page' => 4,
                                            );
                                            $my_query = new WP_Query($args);
                                        while ($my_query->have_posts()) : $my_query->the_post(); {?>
                                    
                                    
                            

                                <li class="blog">
                                    <div class="heading-part">
                                        <h2><?php the_title(); ?></h2>
                                        <div class="publish-details mt-2">
                                            <div class="date">
                                                <img src="/wp-content/uploads/2025/03/date.png" alt="date" class="img-fluid">
                                                <span><?php echo get_the_date('d/m/Y'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-md-7">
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
                                                <!-- <img src="<?php echo  wp_get_attachment_url();?>" loading="lazy" class="img-fluid" alt=""> -->
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="blog-text">
                                                <p><?php $content = get_the_content(); echo implode(' ', array_slice(explode(' ', $content), 0, 80)); ?></p>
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
                                <?php }endwhile; wp_reset_query(); ?>	

                            </ul>
                        </div>
                        <div class="col-lg-3">
                            <div class="recent-blogs">
                                <h2 class="text-center">Recent Blogs</h2>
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
                                                    <h3><?php the_title(); ?></h3>
                                                </a>
                                            </li>
                                    <?php endwhile; ?>                                                                                 
                                </ul>
                                <?php wp_reset_postdata(); // Reset query ?>
                                    <?php else : ?>
                                        <p>No recent posts found.</p>
                                    <?php endif; ?>                         
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
<?php get_footer(); ?>