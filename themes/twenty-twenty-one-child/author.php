<?php get_header(); ?>

<main class="main-section">
  <div class="author-profile">
    <div class="container">
      <div class="author-box d-none">
        <div class="author-avatar">
          <?php echo get_avatar(get_the_author_meta('ID'), 128); ?>
        </div>
        <div class="author-info">
          <h2><?php the_author(); ?></h2>
          <p><?php the_author_meta('description'); ?></p>

          <p><strong>Website:</strong> <a href="<?php the_author_meta('user_url'); ?>"><?php the_author_meta('user_url'); ?></a></p>
        </div>
      </div>

      <h1 class="fs-3"><?php the_author(); ?>'s Blog Posts</h1>
      <!-- <p class="mt-2"><strong>Email:</strong> <?php the_author_meta('user_email'); ?></p> -->
      <div class="author-posts">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <div class="author-post">
              <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
              <div class="excerpt"><?php the_excerpt(); ?></div>
            </div>
          <?php endwhile;
        else : ?>
          <!-- <p>No posts found.</p> -->
        <?php endif; ?>
      </div>
    </div>
  </div>
  <section class="blogs author-blogs">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="left-side row">
            <?php $type = 'blogs';
            $args = array(
              'post_type' => $type,
              'post_status' => 'publish',
              'order' => 'asc',
              // 'category' => news,
              // 'posts_per_page' => 4,
            );
            $my_query = new WP_Query($args);
            while ($my_query->have_posts()) : $my_query->the_post(); { ?>

                <div class="col-lg-4 col-md-6 col-12 mb-4">
                  <div class="blog">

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
                        <div class="heading-part" style="border: none;">
                          <h2><?php the_title(); ?></h2>
                          <div class="publish-details mt-2">
                            <div class="date">
                              <img src="/wp-content/uploads/2025/03/date.png" alt="date" class="img-fluid">
                              <span><?php echo get_the_date('d/m/Y'); ?></span>
                            </div>
                            <div class="topic d-none">
                              <img src="https://slateblue-loris-683625.hostingersite.com/wp-content/uploads/2025/03/author.png" alt="author" class="img-fluid">
                              <span><a href="<?= site_url(); ?>/author/purnima-kaushik/"><?php the_author(); ?></a></span>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12 ">
                        <div class="blog-text">
                          <p class="d-none"><?php $content = get_the_content();
                                            echo implode(' ', array_slice(explode(' ', $content), 0, 80)); ?>...</p>
                          <a href="<?php the_permalink(); ?>">
                            <button class="blog-btn">
                              <span>Continue Reading</span>
                              <i class="bi bi-chevron-right ms-2"></i>
                            </button>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>



            <?php }
            endwhile;
            wp_reset_query(); ?>

          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>