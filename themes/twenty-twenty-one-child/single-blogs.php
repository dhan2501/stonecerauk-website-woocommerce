<?php get_header(); ?>
<main class="main-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= site_url(); ?>">Home</a></li>

                <?php //global $post;
                //if ( $post->post_parent ) { 
                ?>
                <!-- <a href="<?php echo get_permalink($post->post_parent); ?>" > -->
                <!-- <li class="breadcrumb-item">  -->
                <?php //echo get_the_title( $post->post_parent ); 
                ?></li>
                <!-- </a> -->
                <?php //} 
                ?>

                <!-- <li class="breadcrumb-item active" aria-current="page"><?php the_title(); ?></li> -->
                <li class="breadcrumb-item"><a href="<?= site_url(); ?>/blogs/">Blogs</a></li>
                <li class="breadcrumb-item active"
                    aria-current="page"><?php echo get_field('blog_title_breadcrumb', get_the_ID()); ?></li>
            </ol>
        </nav>
    </div>
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post(); ?>
            <section class="single-blog">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="read-blog">


                                <h1 class="blog-heading"><?php the_title(); ?></h1>

                                <div class="publish-details">
                                    <div class="date">
                                        <img src="/wp-content/uploads/2025/03/date.png" alt="date" class="img-fluid">
                                        <span><?php echo get_the_date('d/m/Y'); ?></span>
                                    </div>
                                    <div class="topic">
                                        <img src="https://slateblue-loris-683625.hostingersite.com/wp-content/uploads/2025/03/author.png" alt="author" class="img-fluid">
                                        <span><a href="<?= site_url(); ?>/author/jaya_tripathi/"><?php the_author(); ?></a></span>
                                    </div>
                                </div>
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
                                </div>
                                <!-- <div class="blog-content">
                                    <?php //the_content(); 
                                    ?>
                                </div> -->

                                <div class="blog-content">
                                    <?php if (have_rows('blogs_details')): ?>
                                        <?php while (have_rows('blogs_details')): the_row();
                                            $content = get_sub_field('contents');
                                        ?>
                                            <?= $content; ?>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </div>


                                <div class="blog-functions">
                                    <div class="blog-nav">
                                        <?php
                                        $prev_post = get_previous_post();
                                        if (!empty($prev_post)) : ?>
                                            <a href="<?php echo get_permalink($prev_post->ID); ?>">
                                                <button class="blog-nav-btn me-lg-3 me-2">Previous Post</button>
                                            </a>
                                        <?php else : ?>
                                            <!-- <span class="disabled">&laquo; Previous</span> -->
                                            <button class="blog-nav-btn me-lg-3 me-2" disabled style="background: #ccc;color: #666;border-radius: 5px;pointer-events: none;cursor: default;">Previous Post</button>
                                        <?php endif; ?>

                                        <?php
                                        $next_post = get_next_post();
                                        if (!empty($next_post)) : ?>
                                            <a href="<?php echo get_permalink($next_post->ID); ?>">
                                                <button class="blog-nav-btn">Next Post</button>
                                            </a>
                                        <?php else : ?>
                                            <!-- <span class="disabled">&laquo; Previous</span> -->
                                            <button class="blog-nav-btn me-lg-3 me-2" disabled style="background: #ccc;color: #666;border-radius: 5px;pointer-events: none;cursor: default;">Next Post</button>
                                        <?php endif; ?>
                                    </div>



                                    <?php
                                    // Get current post title and URL for sharing
                                    $post_title = urlencode(get_the_title());
                                    $post_url = urlencode(get_permalink());
                                    ?>

                                    <div class="social-icns">
                                        <div class="icn">
                                            <i class="bi bi-share-fill"></i>
                                        </div>
                                        <div class="icn">
                                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $post_url; ?>" target="_blank">
                                                <i class="bi bi-facebook"></i>
                                            </a>
                                        </div>
                                        <div class="icn">
                                            <a href="https://twitter.com/intent/tweet?text=<?php echo $post_title; ?>&url=<?php echo $post_url; ?>" target="_blank">
                                                <i class="bi bi-twitter-x"></i>
                                            </a>
                                        </div>
                                        <div class="icn">
                                            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $post_url; ?>&title=<?php echo $post_title; ?>" target="_blank">
                                                <i class="bi bi-linkedin"></i>
                                            </a>
                                        </div>
                                        <div class="icn">
                                            <a href="https://api.whatsapp.com/send?text=<?php echo $post_title . ' ' . $post_url; ?>" target="_blank">
                                                <i class="bi bi-whatsapp"></i>
                                            </a>
                                        </div>
                                        <div class="icn">
                                            <a href="mailto:?subject=<?php echo $post_title; ?>&body=<?php echo $post_url; ?>">
                                                <i class="bi bi-envelope-fill"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Blog Comment Section -->
                                <!-- <div class="blog-comment-section">
                                    <span class="d-block text">Leave a comment</span>
                                    <form action="">
                                        <textarea class="blog-comment" placeholder="Your Message" name="" id=""></textarea>
                                        <div class="user-details">
                                            <input type="text" placeholder="Your Name">
                                            <input type="text" placeholder="Your Email">
                                        </div>
                                        <button class="submit-blog-review">Submit</button>
                                    </form>
                                </div> -->
                                <!-- Blog Comment Section -->
                                <!-- Blog Comment Section -->
                                <?php
                                if (comments_open() || get_comments_number()) {
                                    comments_template();
                                }
                                ?>
                                <!-- Blog Comment Section -->
                                <div class="blog-comment-section">
                                    <h3 class="d-block text">Leave a Comment</h3>

                                    <?php if (have_comments()) : ?>
                                        <h4 class="comment-title">
                                            <?php echo get_comments_number() . ' Comments'; ?>
                                        </h4>

                                        <ul class="comment-list">
                                            <?php
                                            wp_list_comments(array(
                                                'style'       => 'ul',
                                                'short_ping'  => true,
                                                'avatar_size' => 50,
                                                'callback'    => 'custom_comment_layout',
                                            ));
                                            ?>
                                        </ul>

                                        <?php the_comments_navigation(); ?>
                                    <?php else : ?>
                                        <p class="no-comments">No comments yet. Be the first to share your thoughts!</p>
                                    <?php endif; ?>

                                    <?php
                                    $commenter = wp_get_current_commenter();
                                    $req = get_option('require_name_email');
                                    $aria_req = ($req ? " required" : '');

                                    $fields = array(
                                        '<div class="user-details">',
                                        'author' =>  '<input type="text" id="author" name="author" placeholder="Your Name" value="' . esc_attr($commenter['comment_author']) . '" ' . $aria_req . '>',
                                        'email' =>  '<input type="email" id="email" name="email" placeholder="Your Email" value="' . esc_attr($commenter['comment_author_email']) . '" ' . $aria_req . '>',

                                        //  'email' => '<div class="user-details">
                                        //                 <input type="email" id="email" name="email" placeholder="Your Email" value="' . esc_attr($commenter['comment_author_email']) . '" ' . $aria_req . '>
                                        //              </div>',
                                        ' </div>',
                                    );


                                    $args = array(
                                        'title_reply' => '',
                                        'fields' => $fields,
                                        'comment_field' => '<textarea id="comment" name="comment" class="blog-comment" placeholder="Your Message" required></textarea>',
                                        'submit_button' => '<button type="submit" class="submit-blog-review">Submit</button>',
                                    );

                                    comment_form($args);
                                    ?>
                                </div>



                            </div>
                        </div>

                        <!-- Sidebar with Recent Blogs -->
                        <div class="col-lg-4 offset-lg-1 position-relative mt-lg-0 mt-4">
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
                            </div>
                        </div>
                    </div>
                </div>
            </section>

    <?php endwhile;
    endif;
    ?>
</main>

<?php get_footer(); ?>