<?php
function remove_twenty_twenty_one_styles()
{
  wp_dequeue_style('twenty-twenty-one-style'); // Remove main stylesheet
  wp_deregister_style('twenty-twenty-one-style'); // Unregister the style
}
add_action('wp_enqueue_scripts', 'remove_twenty_twenty_one_styles', 20);

//<p> tag remove from contact form 7 form
add_filter('wpcf7_autop_or_not', '__return_false');


// Start Enable classic editor and widgets.

// add_filter('use_block_editor_for_post', '__return_false');

function disable_block_editor_except_cart($use_block_editor, $post) {
  // Get the cart page ID
  $cart_page_id = wc_get_page_id('cart');

  // Allow block editor only for the cart page
  if ($post && $post->ID == $cart_page_id) {
      return true;
  }

  return false;
}
add_filter('use_block_editor_for_post', 'disable_block_editor_except_cart', 10, 2);



function disable_block_widgets()
{
  remove_theme_support('widgets-block-editor');
}
add_action('after_setup_theme', 'disable_block_widgets');

// End Enable classic editor and widgets.

/*ACF Custom fields*/

if (function_exists('acf_add_options_page')) {

  acf_add_options_page(array(
    'page_title'   => 'Theme General Settings',
    'menu_title'  => 'Theme Settings',
    'menu_slug'   => 'theme-general-settings',
    'capability'  => 'edit_posts',
    'redirect'    => false
  ));

  acf_add_options_sub_page(array(
    'page_title'   => 'Theme Header Settings',
    'menu_title'  => 'Header',
    'parent_slug'  => 'theme-general-settings',
  ));

  acf_add_options_sub_page(array(
    'page_title'   => 'Theme Footer Settings',
    'menu_title'  => 'Footer',
    'parent_slug'  => 'theme-general-settings',
  ));

  acf_add_options_sub_page(array(
    'page_title'   => 'Theme Social Media Settings',
    'menu_title'  => 'Social Media',
    'parent_slug'  => 'theme-general-settings',
  ));

  acf_add_options_sub_page(array(
    'page_title'   => 'Theme Contact Details Settings',
    'menu_title'  => 'Contact Details',
    'parent_slug'  => 'theme-general-settings',
  ));
  acf_add_options_sub_page(array(
    'page_title'   => 'Theme Product Page Global Settings',
    'menu_title'  => 'Product Page',
    'parent_slug'  => 'theme-general-settings',
  ));
}

/* Support Woocommerce Plugin */
function mytheme_add_woocommerce_support()
{
  add_theme_support('woocommerce');
}
add_action('after_setup_theme', 'mytheme_add_woocommerce_support');



function create_blog_custom_post_type()
{
  $labels = array(
    'name'                  => _x('Blogs', 'Post Type General Name', 'textdomain'),
    'singular_name'         => _x('Blog', 'Post Type Singular Name', 'textdomain'),
    'menu_name'             => __('Blogs', 'textdomain'),
    'name_admin_bar'        => __('Blog', 'textdomain'),
    'archives'              => __('Blog Archives', 'textdomain'),
    'attributes'            => __('Blog Attributes', 'textdomain'),
    'parent_item_colon'     => __('Parent Blog:', 'textdomain'),
    'all_items'             => __('All Blogs', 'textdomain'),
    'add_new_item'          => __('Add New Blog', 'textdomain'),
    'add_new'               => __('Add New', 'textdomain'),
    'new_item'              => __('New Blog', 'textdomain'),
    'edit_item'             => __('Edit Blog', 'textdomain'),
    'update_item'           => __('Update Blog', 'textdomain'),
    'view_item'             => __('View Blog', 'textdomain'),
    'view_items'            => __('View Blogs', 'textdomain'),
    'search_items'          => __('Search Blogs', 'textdomain'),
    'not_found'             => __('Not found', 'textdomain'),
    'not_found_in_trash'    => __('Not found in Trash', 'textdomain'),
    'featured_image'        => __('Featured Image', 'textdomain'),
    'set_featured_image'    => __('Set featured image', 'textdomain'),
    'remove_featured_image' => __('Remove featured image', 'textdomain'),
    'use_featured_image'    => __('Use as featured image', 'textdomain'),
    'insert_into_item'      => __('Insert into blog', 'textdomain'),
    'uploaded_to_this_item' => __('Uploaded to this blog', 'textdomain'),
    'items_list'            => __('Blogs list', 'textdomain'),
    'items_list_navigation' => __('Blogs list navigation', 'textdomain'),
    'filter_items_list'     => __('Filter blogs list', 'textdomain'),
  );

  $args = array(
    'label'                 => __('Blogs', 'textdomain'),
    'description'           => __('Custom post type for blogs', 'textdomain'),
    'labels'                => $labels,
    // 'supports'              => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'comments', 'author'),
    'supports'              => array('title', 'thumbnail', 'custom-fields', 'comments', 'author'),
    // 'taxonomies'            => array('category', 'post_tag'),
    'hierarchical'          => false,
    'public'                => true,
    'show_ui'               => true,
    'show_in_menu'          => true,
    'menu_position'         => 5,
    'menu_icon'             => 'dashicons-welcome-write-blog', // Dashicon for blogs
    'show_in_admin_bar'     => true,
    'show_in_nav_menus'     => true,
    'can_export'            => true,
    'has_archive'           => true,
    'exclude_from_search'   => false,
    'publicly_queryable'    => true,
    'capability_type'       => 'post',
    'show_in_rest'          => true, // Enable Gutenberg editor support
  );

  register_post_type('blogs', $args);
}

add_action('init', 'create_blog_custom_post_type', 0);


//create taxonomy for blogs
function register_blog_category_taxonomy() {
    $labels = array(
        'name'              => _x('Blog Categories', 'taxonomy general name', 'textdomain'),
        'singular_name'     => _x('Blog Category', 'taxonomy singular name', 'textdomain'),
        'search_items'      => __('Search Blog Categories', 'textdomain'),
        'all_items'         => __('All Blog Categories', 'textdomain'),
        'parent_item'       => __('Parent Blog Category', 'textdomain'),
        'parent_item_colon' => __('Parent Blog Category:', 'textdomain'),
        'edit_item'         => __('Edit Blog Category', 'textdomain'),
        'update_item'       => __('Update Blog Category', 'textdomain'),
        'add_new_item'      => __('Add New Blog Category', 'textdomain'),
        'new_item_name'     => __('New Blog Category Name', 'textdomain'),
        'menu_name'         => __('Blog Categories', 'textdomain'),
    );

    $args = array(
        'hierarchical'      => true, // Like categories (true) or tags (false)
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true, // Enable for Gutenberg
        'query_var'         => true,
        'rewrite'           => array('slug' => 'blog-category'),
    );

    register_taxonomy('blog_category', array('blogs'), $args);
}
add_action('init', 'register_blog_category_taxonomy');

// End

// Create blogs tag 

function register_blog_tag_taxonomy() {
    $labels = array(
        'name'                       => _x('Blog Tags', 'taxonomy general name', 'textdomain'),
        'singular_name'              => _x('Blog Tag', 'taxonomy singular name', 'textdomain'),
        'search_items'               => __('Search Blog Tags', 'textdomain'),
        'popular_items'              => __('Popular Blog Tags', 'textdomain'),
        'all_items'                  => __('All Blog Tags', 'textdomain'),
        'edit_item'                  => __('Edit Blog Tag', 'textdomain'),
        'update_item'                => __('Update Blog Tag', 'textdomain'),
        'add_new_item'               => __('Add New Blog Tag', 'textdomain'),
        'new_item_name'              => __('New Blog Tag Name', 'textdomain'),
        'separate_items_with_commas' => __('Separate blog tags with commas', 'textdomain'),
        'add_or_remove_items'        => __('Add or remove blog tags', 'textdomain'),
        'choose_from_most_used'      => __('Choose from the most used blog tags', 'textdomain'),
        'not_found'                  => __('No blog tags found.', 'textdomain'),
        'menu_name'                  => __('Blog Tags', 'textdomain'),
    );

    $args = array(
        'hierarchical'          => false, // false = tags
        'labels'                => $labels,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'update_count_callback' => '_update_post_term_count',
        'show_in_rest'          => true, // Enable for Gutenberg
        'query_var'             => true,
        'rewrite'               => array('slug' => 'blog-tag'),
    );

    register_taxonomy('blog_tag', 'blogs', $args);
}
add_action('init', 'register_blog_tag_taxonomy');

// End

// Login & Registration Model Form 
function model_form_for_loginandregistration()
{
    ob_start(); ?>
  <div class="modal fade" id="login-modal" tabindex="-1" aria-labelledby="login-modal" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <ul class="login-options">
            <li>
              <button class="btn log-btn active" type="button">Login</button>
              <button class="btn reg-btn" type="button">Register</button>
            </li>
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- AJAX message -->
          <div id="ajax-response-message" class="mb-3"></div>

          <!-- Login Form -->
          <form id="ajax-login-form" method="post" class="form login-cerd d-block">
            <div class="field mb-3">
              <label>Username or Email</label>
              <input type="text" name="log" placeholder="Enter Your Username/Email" required>
            </div>
            <div class="field mb-3">
              <label>Password</label>
              <input type="password" name="pwd" placeholder="Enter Your Password" required>
            </div>
            <div class="d-flex mt-3 justify-content-between align-items-center">
              <input type="submit" value="Login" class="login-modal-btn">
              <a href="<?php echo esc_url(wp_lostpassword_url()); ?>" class="forgot">Forgot password?</a>
            </div>
          </form>

          <!-- Register Form -->
          <form id="ajax-register-form" method="post" class="form reg-cerd d-none">
            <div class="field mb-3">
              <label>Username</label>
              <input type="text" name="username" placeholder="Choose Your Username" required>
            </div>
            <div class="field mb-3">
              <label>Email</label>
              <input type="email" name="email" placeholder="Enter Your Email" required>
            </div>
            <div class="field mb-3">
              <label>Password</label>
              <input type="password" name="password" placeholder="Enter Your Password" required>
            </div>
            <input type="submit" class="login-modal-btn mt-3" value="Register">
          </form>
        </div>
      </div>
    </div>
  </div>
<?php
    return ob_get_clean();
}
add_shortcode('loginandregistration', 'model_form_for_loginandregistration');


function enqueue_ajax_login_register_scripts()
{
    wp_enqueue_script('ajax-login-register', get_stylesheet_directory_uri()  . '/ajax-login-register.js', array('jquery'), null, true);
    // wp_localize_script('ajax-login-register', 'ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));
    wp_localize_script('ajax-login-register', 'login_ajax_object', array( 'ajax_url' => admin_url('admin-ajax.php'),  'login_nonce' => wp_create_nonce('login_nonce')));
}
add_action('wp_enqueue_scripts', 'enqueue_ajax_login_register_scripts');


add_action('wp_ajax_nopriv_custom_user_registration', 'custom_user_registration');
function custom_user_registration() {
    $username = sanitize_user($_POST['username']);
    $email = sanitize_email($_POST['email']);
    $password = $_POST['password'];

    if (username_exists($username) || email_exists($email)) {
        wp_send_json_error('Username or Email already exists.');
    }

    // Create the user
    $user_id = wp_create_user($username, $password, $email);
    if (is_wp_error($user_id)) {
        wp_send_json_error($user_id->get_error_message());
    }

    // ✅ Set WooCommerce customer role
    $user = new WP_User($user_id);
    $user->set_role('customer');

    // ✅ Email to user
    $user_subject = "Welcome to " . get_bloginfo('name');
    $user_message = "Hi $username,\n\nThank you for registering at " . get_bloginfo('name') . ".\n\nYou can log in here: https://stonecera.co.uk/my-account/";
    wp_mail($email, $user_subject, $user_message);

    // ✅ Email to admin(s)
    $admin_emails = ['digital@mpgstone.com'];
    $admin_subject = "New Customer Registration on " . get_bloginfo('name');
    $admin_message = "A new customer has registered:\n\nUsername: $username\nEmail: $email";

    foreach ($admin_emails as $admin_email) {
        wp_mail($admin_email, $admin_subject, $admin_message);
    }

    // ✅ Final response
    wp_send_json_success('Thank you for registration.');
}

add_action('wp_ajax_nopriv_custom_user_login', 'custom_user_login');
function custom_user_login() {
    $info = array();
    $info['user_login'] = sanitize_user($_POST['log']);
    $info['user_password'] = $_POST['pwd'];
    $info['remember'] = true;

    $user_signon = wp_signon($info, false);

    if (is_wp_error($user_signon)) {
        wp_send_json_error('Invalid login credentials.');
    }

    wp_send_json_success('Login successful. Reloading...');
}
// End Form


add_action('woocommerce_after_single_product_summary', function () {
  global $post; ?>

  <section class="product-reviews">
    <div class="container">
      <div class="wrapper">
        <span class="floating-heading d-block">Reviews</span>
        <div class="swiper prodReview">
          <div class="swiper-wrapper">
            <?php
            $query = new WP_Query(array(
              'post_type'      => 'testimonial',
              'posts_per_page' => -1,
              'orderby'        => 'date',
              'order'          => 'DESC',
            ));

            if ($query->have_posts()) {
              while ($query->have_posts()) {
                $query->the_post();
                $rating = get_post_meta(get_the_ID(), '_testimonial_rating', true);
            ?>
                <div class="swiper-slide">
                  <div class="prod-review">
                    <div class="img-box">
                      <img src="<?= site_url(); ?>/wp-content/uploads/2025/03/profile.png" class="img-fluid" alt="user">
                    </div>
                    <div class="review-box">
                      <span class="d-block cust-name"><?php the_title(); ?></span>
                      <div class="verified">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        <span>Verified Purchase</span>
                      </div>
                      <div class="stars-box">
                        <?php for ($i = 1; $i <= 5; $i++) {
                          echo ($i <= $rating) ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
                        } ?>
                      </div>
                      <p class="review-text"><?php the_content(); ?></p>
                    </div>
                  </div>
                </div>

            <?php
              }
              wp_reset_postdata();
            } else {
              echo '<p>No testimonials found.</p>';
            }

            ?>
          </div>
          <div class="nav-btns-slider">
            <button class="prev-slide">
              <i class="bi bi-chevron-left"></i>
              <span>Prev</span>
            </button>
            <button class="next-slide">
              <span>Next</span>
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php
}, 15);


// Related product Code


function cw_render_wishlist_button($product_id)
{
    $wishlist = isset($_COOKIE['wishlist']) ? json_decode(stripslashes($_COOKIE['wishlist']), true) : [];
    $added = in_array($product_id, $wishlist) ? 'added' : '';

    ob_start();
    echo '<div class="product_wishlist_icon wishlist-size"><button class="wishlist-icon ' . esc_attr($added) . '" data-product-id="' . esc_attr($product_id) . '">'
        . ($added ? '❤️' : '🤍') . '</button></div>';
    return ob_get_clean();
}



function custom_replace_related_products()
{
  remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
  add_action('woocommerce_after_single_product_summary', 'custom_woocommerce_related_products_html', 20);
}
add_action('wp', 'custom_replace_related_products');

function custom_woocommerce_related_products_html()
{
  global $product;

  $related_products = wc_get_related_products($product->get_id(), 10); // Fetch 4 related products

  if ($related_products) {
    echo '<section class="products">';
    echo '<div class="container position-relative">';
    echo '<h2 class="heading text-center mb-4">' . __('You may also like', 'your-theme') . '</h2>';
    echo '<div class="swiper popularProducts pb-2 px-1">';
    echo '<div class="swiper-wrapper">';

    foreach ($related_products as $related_id) {
      $related_product = wc_get_product($related_id);
      $product_link = get_permalink($related_id);
      $product_image = get_the_post_thumbnail($related_id, 'woocommerce_thumbnail');
      // print_r($product_image);
      $product_title = get_the_title($related_id);
      $product_price = $related_product->get_price_html();
      $price_per_m2 = get_post_meta($related_id, '_price_per_m2', true);
      $price_per_pack = get_post_meta($related_id, '_price_per_pack', true);


       // Get the product image ID and URL
       $image_id = get_post_thumbnail_id($related_id);
       $image_url = wp_get_attachment_url($image_id);
 
       // Get the alt text for the image
       $alt_text = get_post_meta($image_id, '_wp_attachment_image_alt', true);
 
       // Fallback for alt text if empty
       if (empty($alt_text)) {
           $alt_text = 'Product image of ' . get_the_title($related_id); // Default alt text
       }

      echo '<div class="swiper-slide">';
      ?>
<!-- <div class="product_wishlist_icon wishlist-size">
    <?php echo do_shortcode('[product_wishlist product_id="' . esc_attr($related_id) . '"]'); ?>
</div> -->
      <?php
      echo '<div class="card">';
      // echo '<a href="' . esc_url($product_link) . '">';
  ?>
  <?php echo cw_render_wishlist_button($related_id); ?>
      <a href="<?php echo esc_url(get_permalink($related_id)); ?>">
        
        <?php
        echo '<div class="wrapper"> <div class="icn-tool" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-custom-class="custom-tooltip" data-bs-title="Read More">
                                                            <i class="bi bi-bag-fill"></i>
                                                        </div>';
        echo '<div class="img-box">';
        // echo $product_image;
        // echo '<img src="'.$product_image.'" alt="">'; 
        ?>
        <img src="<?php echo  wp_get_attachment_url(get_post_thumbnail_id($related_id,)); ?>" alt="<?php echo esc_attr($alt_text); ?>">
        <?php
        echo '</div>';
        echo '<div class="content-box">';
        echo '<div class="cont-des">';
        echo '<h3>' . esc_html($product_title) . '</h3>';
        echo '</div>';
        // echo '<div class="pricing">';  // Pricing div starts
        // $product_id = get_the_ID();
        // $price_per_m2 = get_post_meta($product_id, '_price_per_m2', true);
        ?>
        <!-- <div class="left-side">
          <span class="d-block">Per m<sup>2</sup><span class="vat">Inc. VAT</span></span>
          <span class="price d-block"> -->
            <?php
            // if ( $related_product->is_type('variable') ) {
            //   $variations = $related_product->get_available_variations();
            //   $per_m2_prices = array();
            
            //   foreach ( $variations as $variation_data ) {
            //     $variation_obj = wc_get_product( $variation_data['variation_id'] );
            //     $regular_price = (float) $variation_obj->get_regular_price();
            //     $pack_size_raw = isset($variation_data['attributes']['attribute_pa_pack-size']) ? str_replace('-', '.', $variation_data['attributes']['attribute_pa_pack-size']) : 0;
            //     $pack_size_value = floatval($pack_size_raw);
            
            //     if ( $pack_size_value > 0 && $regular_price > 0 ) {
            //       $per_m2_price = $regular_price / $pack_size_value;
            //       $per_m2_prices[] = $per_m2_price;
            //     }
            //   }
            
            //   if ( ! empty($per_m2_prices) ) {
            //     $min_per_m2_price = min($per_m2_prices);
            //     echo '<span Class="from_style">From: </span> £' . number_format( $min_per_m2_price, 2 ) . '';
                
            //   } else {
            //       echo 'N/A';
            //   }
            // } else {
            //     echo 'N/A'; 
            // }
            
            ?>
          <!-- </span>
        </div>
        <div class="right-side">
          <span class="d-block">Per Pack<span class="vat">Inc. VAT</span></span>
          <span class="price d-block"> -->
            <?php
            // if ( $related_product->is_type('variable') ) {
            //   $variations = $related_product->get_available_variations();
            //   $regular_prices = array();
            
            //   foreach ( $variations as $variation_data ) {
            //     $variation_obj = wc_get_product( $variation_data['variation_id'] );
            //     $regular_price = (float) $variation_obj->get_regular_price(); // <-- important: get_regular_price()
            
            //     if ( $regular_price > 0 ) {
            //       $regular_prices[] = $regular_price;
            //     }
            //   }
            
            //   if ( ! empty( $regular_prices ) ) {
            //     $min_regular_price = min( $regular_prices );
            //     echo '<span Class="from_style">From: </span> ' . wc_price( $min_regular_price ) . '';
            //   } else {
            //     echo 'N/A';
            //   }
            // } else {
            //   $regular_price = $related_product->get_regular_price();
            //   echo '<span Class="from_style">From: </span> ' . wc_price( $regular_price ) . '';
            // }
            ?>
          <!-- </span>
        </div> -->
            <?php
            echo '<div class="pricing">'; // Pricing div starts
            $product_id = get_the_ID();

            // Initialize the best variation data
            $best_price_data = null;

            if ( $related_product->is_type( 'variable' ) ) {
                $variations = $related_product->get_available_variations();

                foreach ( $variations as $variation_data ) {
                    $variation_obj = wc_get_product( $variation_data['variation_id'] );
                    $regular_price = (float) $variation_obj->get_regular_price();

                    // Handle attribute formatting (e.g. 21-6 => 21.6)
                    $pack_size_raw = isset( $variation_data['attributes']['attribute_pa_pack-size'] ) ? 
                        str_replace( '-', '.', $variation_data['attributes']['attribute_pa_pack-size'] ) : 0;
                    $pack_size_value = floatval( $pack_size_raw );

                    if ( $pack_size_value > 0 && $regular_price > 0 ) {
                        $per_m2_price = $regular_price / $pack_size_value;

                        if ( ! $best_price_data || $per_m2_price < $best_price_data['per_m2'] ) {
                            $best_price_data = [
                                'per_m2'     => $per_m2_price,
                                'pack_price' => $regular_price,
                            ];
                        }
                    }
                }
            }
            ?>

            <!-- LEFT SIDE: Per m² Price -->
            <div class="left-side">
              <span class="d-block">Per m<sup>2</sup><span class="vat">Inc. VAT</span></span>
              <span class="price d-block">
                <?php
                if ( $best_price_data ) {
                    echo '<span class="from_style">From: </span> £' . number_format( $best_price_data['per_m2'], 2 );
                } else {
                    echo 'N/A';
                }
                ?>
              </span>
            </div>

            <!-- RIGHT SIDE: Per Pack Price -->
            <div class="right-side">
              <span class="d-block">Per Pack<span class="vat">Inc. VAT</span></span>
              <span class="price d-block">
                <?php
                if ( $best_price_data ) {
                    echo '<span class="from_style">From: </span> ' . wc_price( $best_price_data['pack_price'] );
                } elseif ( ! $related_product->is_type( 'variable' ) ) {
                    $regular_price = $related_product->get_regular_price();
                    echo '<span class="from_style">From: </span> ' . wc_price( $regular_price );
                } else {
                    echo 'N/A';
                }
                ?>
              </span>
            </div>



      <?php
      echo '</div>'; // Closing the "pricing" div
      // echo '<span class="price">' . $product_price . '</span>';
      echo '</div>'; // Closing the "content-box" div
      echo '</div>'; // Closing the "wrapper" div
      echo '</a>';
      echo '</div>'; // Closing the "card" div
      echo '</div>'; // Closing the "swiper-slide" div
    }

    echo '</div>'; // Closing the "swiper-wrapper" div
    echo '</div>'; // Closing the "swiper popularProducts" div
    echo '<div class="swiper-button-next products-slider-btn"></div>';
    echo '<div class="swiper-button-prev products-slider-btn"></div>';
    echo '</div>'; // Closing the "container" div
    echo '</section>'; // Closing the "products" section
  }
//Product Shortdescription 
  $product_short = get_field('product_short_descriptions'); // Replace with your ACF field name
  if (!empty($product_short)) 
  { ?>
        <section class="cat-desc">
          <div class="container">
            <div class="wrapper" style="max-height: fit-content !important;">
              <div class="category-description">
                <?php
              
                    echo $product_short;
                
              ?>
              </div>
            </div>
          </div>
        </section>
<?php
  }
}

// End Related product



// Start Home page ProductList 

// Add Custom Field to WooCommerce Product Edit Page
add_action('woocommerce_product_options_general_product_data', 'add_custom_price_per_m2_field');
function add_custom_price_per_m2_field()
{
  woocommerce_wp_text_input(array(
    'id' => '_price_per_m2',
    'label' => __('Price Per m²', 'woocommerce'),
    'desc_tip' => 'true',
    'description' => __('Enter the price per square meter.', 'woocommerce'),
    'type' => 'number',
    'custom_attributes' => array(
      'step' => '0.01',
      'min'  => '0'
    )
  ));
}

// Save Custom Field Value
add_action('woocommerce_admin_process_product_object', 'save_custom_price_per_m2_field');
function save_custom_price_per_m2_field($product)
{
  if (isset($_POST['_price_per_m2'])) {
    $product->update_meta_data('_price_per_m2', sanitize_text_field($_POST['_price_per_m2']));
  }
}


add_action('woocommerce_product_options_general_product_data', 'add_custom_price_per_pack_field');
function add_custom_price_per_pack_field()
{
  woocommerce_wp_text_input(array(
    'id'          => '_price_per_pack',
    'label'       => __('Price Per Pack', 'woocommerce'),
    'desc_tip'    => 'true',
    'description' => __('Enter the price per pack.', 'woocommerce'),
    'type'        => 'number',
    'custom_attributes' => array(
      'step' => '0.01',
      'min'  => '0'
    )
  ));
}

add_action('woocommerce_admin_process_product_object', 'save_custom_price_per_pack_field');
function save_custom_price_per_pack_field($product)
{
  if (isset($_POST['_price_per_pack'])) {
    $product->update_meta_data('_price_per_pack', sanitize_text_field($_POST['_price_per_pack']));
  }
}



function custom_shop_loop()
{
  $args = array(
    'post_type'      => 'product',
    'posts_per_page' => 12,
    // 'orderby'        => 'date',
    'order'          => 'DESC',
  );

  $query = new WP_Query($args);

  if ($query->have_posts()) {

    while ($query->have_posts()) {
      $query->the_post();
      global $product;

      echo '<div class="swiper-slide">';
      echo '<div class="card">'; ?>
      <div class="product_wishlist_icon wishlist-size"><?= do_shortcode('[product_wishlist]');?></div>
      <?php
      echo '<a href="' . get_permalink() . '">';
      echo '<div class="wrapper">';
      echo '<div class="icn-tool" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-custom-class="custom-tooltip" data-bs-title="Read More">
                                                            <i class="bi bi-bag-fill"></i>
                                                        </div>';
      echo '<div class="img-box">';
      // $product_image = wp_get_attachment_url( get_post_thumbnail_id() );
      $product_id = get_the_ID(); // Get the product ID
      $product_image_id = get_post_thumbnail_id($product_id); // Get the image ID
      $product_image_alt = get_post_meta($product_image_id, '_wp_attachment_image_alt', true); // Get the alt text
      $product_image_url = get_the_post_thumbnail_url($product_id, 'medium'); // Get the image URL
      // echo '<img src="'.$product_image .'" alt="">';
      // Display image with alt text
      if ($product_image_url) {
        echo '<img src="' . esc_url($product_image_url) . '" alt="' . esc_attr($product_image_alt) . '">';
      } else {
        echo '<img src="' . wc_placeholder_img_src() . '" alt="Placeholder Image">'; // Placeholder if no image
      }
      echo '</div>';
      echo '<div class="content-box">';
      echo '<h3>' . get_the_title() . '</h3>';

      // echo '<div class="pricing">';
      // // **Condition: Check Product Type**
      // if ($product->is_type('simple')) {
      //     echo '<p>Price: ' . $product->get_price_html() . '</p>';
      //     echo '<a href="?add-to-cart=' . $product->get_id() . '" class="button add-to-cart">Add to Cart</a>';
      // } elseif ($product->is_type('variable')) {
      //     echo '<p>Starting Price: ' . wc_price($product->get_variation_price('min', true)) . '</p>';
      //     echo '<a href="' . get_permalink() . '" class="button view-options">View Variations</a>';
      // }
      // echo '</div>'; 
      ?>
        <?php
        // global $product;
        // $pack_size = $product->get_attribute('pack-size'); // Replace 'pack_size' with the actual attribute slug

        // if (!empty($pack_size)) {
        //     echo '<p class="pack-size">Pack Size: ' . esc_html($pack_size) . 'Inc VAT</p>';
        // }
        ?>

        <div class="pricing">
          <div class="left-side">
            <span class="d-block">Per m<sup>2</sup><span class="vat">Inc. VAT</span></span>
            <span class="price d-block">
              <?php //echo wc_price(get_post_meta($product_id, '_price_per_m2', true)); ?> 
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
              <?php //echo wc_price(get_post_meta($product_id, '_price_per_pack', true)); 
              ?>
              <!-- Inc VAT -->
            </span>
          </div>
        </div>
      <?php
      echo '</div>';
      echo '</div>';
      echo '</a>';
      echo '</div>';
      echo '</div>';
    }
  } else {
    echo '<p>No products found.</p>';
  }

  wp_reset_postdata();
}


// Adjust Product Price to Use "Price Per Pack" When Added to Cart
add_filter('woocommerce_product_get_price', 'custom_price_per_pack', 10, 2);
add_filter('woocommerce_product_get_regular_price', 'custom_price_per_pack', 10, 2);

function custom_price_per_pack($price, $product)
{
  $price_per_pack = get_post_meta($product->get_id(), '_price_per_pack', true);

  if (!empty($price_per_pack)) {
    return $price_per_pack;
  }

  return $price;
}


// Display "Price Per Pack" in Cart & Checkout
add_filter('woocommerce_cart_item_price', 'display_custom_cart_price', 10, 3);
function display_custom_cart_price($price, $cart_item, $cart_item_key)
{
  $price_per_pack = get_post_meta($cart_item['product_id'], '_price_per_pack', true);

  if (!empty($price_per_pack)) {
    return wc_price($price_per_pack) . ' Inc VAT';
  }

  return $price;
}


// End Home Page product List


add_filter('woocommerce_display_product_attributes', function ($attributes, $product) {
  foreach ($attributes as $key => $attribute) {
    if ($attribute['key'] === 'Pack Size') { // Change to match displayed attribute label
      $attributes[$key]['value'] .= ' (Extra text here)'; // Append extra text
    }
  }
  return $attributes;
}, 10, 2);


function custom_replace_price_with_pack_size($price, $product)
{
  if ($product->is_type('variable')) {
    return $price; // Keep default price for variable products
  }

  $pack_size = wc_get_product_terms($product->get_id(), 'pa_pack-size', array('fields' => 'names'));

  if (! empty($pack_size)) {
    return '<strong>Pack Size:</strong> ' . implode(', ', $pack_size);
  }

  return $price; // Fallback to original price if pack-size is not set
}
add_filter('woocommerce_get_price_html', 'custom_replace_price_with_pack_size', 10, 2);






function custom_get_product_count_by_price($min_price, $max_price)
{
  global $wpdb;

  $query = "
      SELECT COUNT(*)
      FROM {$wpdb->posts} AS p
      JOIN {$wpdb->postmeta} AS pm ON p.ID = pm.post_id
      WHERE p.post_type = 'product'
      AND p.post_status = 'publish'
      AND pm.meta_key = '_price'
      AND CAST(pm.meta_value AS UNSIGNED) BETWEEN %d AND %d
  ";

  return $wpdb->get_var($wpdb->prepare($query, $min_price, $max_price));
}


function custom_product_filter_form()
{
  if (is_shop() || is_product_category()) {
      ?>

      <div id="custom-product-filters">
        <ul class="filter-list">
          <!-- Category Filter -->
          <!-- <li><strong>Categories:</strong>
                  <ul>
                      <li><a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">All</a></li> -->
          <?php
          // $categories = get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => true));
          // foreach ($categories as $category) {
          //     $product_count = $category->count;
          //     $active = (isset($_GET['category']) && $_GET['category'] == $category->slug) ? 'class="active"' : '';
          //     echo "<li><a href='" . esc_url(add_query_arg('category', $category->slug)) . "' $active>{$category->name} ({$product_count})</a></li>";
          // }
          ?>
          <!-- </ul>
              </li> -->

          <!-- Price Filter -->
          <li class="filter-select">
            <div class="fil-name open">
              <span>Price:</span>
              <div class="icn">
                <i class="bi bi-chevron-down"></i>
              </div>
            </div>
            <ul>
              <?php
              $price_ranges = array(
                '30-50' => array('min' => 30, 'max' => 50),
                '50-70' => array('min' => 50, 'max' => 70),
                '70-90' => array('min' => 70, 'max' => 90),
                '90+'   => array('min' => 90, 'max' => 99999)
              );

              foreach ($price_ranges as $key => $range) {
                $count = custom_get_product_count_by_price($range['min'], $range['max']);
                $active = (isset($_GET['price']) && $_GET['price'] == $key) ? 'checked' : '';
                $label = ($key === '90+') ? "£90+" : "£{$range['min']} - £{$range['max']}";
                echo "<li><input class='custom-checkbox' type='checkbox' name='price' value='{$key}' {$active}> <label> <span>{$label}</span> <span>({$count})</span></label></li>";
              }
              ?>
            </ul>
          </li>

          <!-- Attribute Filters -->
          <?php
          $attributes = wc_get_attribute_taxonomies();
          foreach ($attributes as $attribute) {
            $taxonomy = 'pa_' . $attribute->attribute_name;
            $terms = get_terms(array('taxonomy' => $taxonomy, 'hide_empty' => true));

            if (!empty($terms)) {
              echo "<li class='filter-select'>
              <div class='fil-name open'>
                <span>{$attribute->attribute_label}:</span>
                <div class='icn'>
                  <i class='bi bi-chevron-down'></i>
                </div>
              </div>";

              if ($attribute->attribute_name == 'color') { // Color Swatches
                echo "<ul class='color-filter'>";

                foreach ($terms as $term) {
                  $color = get_term_meta($term->term_id, 'color', true);
                  $color_style = !empty($color) ? "background-color: {$color};" : "background-color: #ddd;";
                  $term_count = $term->count;
                  $term_name = $term->name; // Get color name

                  // Check if the color is active (selected)
                  $active = (isset($_GET[$taxonomy]) && $_GET[$taxonomy] == $term->slug) ? 'active' : '';

                  echo "<li class='sel-clr'>
                                    <a href='#' class='color-swatch {$active}' data-term='{$term->slug}' data-taxonomy='{$taxonomy}' style='{$color_style}'></a>
                                    <div class='clr-det'>
                                      <span class='color-name'>{$term_name}</span>
                                      <span class='count'>({$term_count})</span>
                                    </div>
                                  </li>";
                }
              } else { // Checkboxes for other attributes
                echo "<ul class='list-row'>";
                foreach ($terms as $term) {
                  $term_count = $term->count;
                  $active = (isset($_GET[$taxonomy]) && $_GET[$taxonomy] == $term->slug) ? 'checked' : '';
                  echo "
                  <li>
                  <input class='custom-checkbox' type='checkbox' name='{$taxonomy}' value='{$term->slug}' {$active}>
                                      <label>
                                          <span>{$term->name}</span> <span>({$term_count})</span>
                                      </label>
                                    </li>";
                }
              }
              echo "</ul></li>";
            }
          }
          ?>
        </ul>
      </div>


      <script>
        document.addEventListener("DOMContentLoaded", function() {
          // Handle checkbox filters (including price and attributes)
          document.querySelectorAll("#custom-product-filters input[type='checkbox']").forEach(function(checkbox) {
            checkbox.addEventListener("change", function() {
              let params = new URLSearchParams(window.location.search);
              let name = this.name;
              let values = params.getAll(name);

              if (this.checked) {
                values.push(this.value);
              } else {
                values = values.filter(val => val !== this.value);
              }

              params.delete(name);
              values.forEach(val => params.append(name, val));

              window.location.search = params.toString();
            });
          });

          // Handle color swatch filters
          document.querySelectorAll(".color-swatch").forEach(function(swatch) {
            swatch.addEventListener("click", function(event) {
              event.preventDefault();

              let params = new URLSearchParams(window.location.search);
              let taxonomy = this.getAttribute("data-taxonomy");
              let term = this.getAttribute("data-term");
              let values = params.getAll(taxonomy);

              if (this.classList.contains("active")) {
                this.classList.remove("active");
                values = values.filter(val => val !== term);
              } else {
                this.classList.add("active");
                values.push(term);
              }

              params.delete(taxonomy);
              values.forEach(val => params.append(taxonomy, val));

              window.location.search = params.toString();
            });
          });
        });
      </script>

    <?php
  }
}
add_action('woocommerce_before_shop_loop', 'custom_product_filter_form', 15);
add_shortcode('shortside', 'custom_product_filter_form');


// function custom_price_filter_query($query) {
//   if (!is_admin() && $query->is_main_query() && (is_shop() || is_product_category()) && isset($_GET['price'])) {
//       $price_range = explode('-', $_GET['price']);
//       $min_price = isset($price_range[0]) ? intval($price_range[0]) : 0;
//       $max_price = isset($price_range[1]) ? intval($price_range[1]) : 0;

//       if ($max_price > 0) {
//           $query->set('meta_query', array(
//               array(
//                   'key'     => '_price',
//                   'value'   => array($min_price, $max_price),
//                   'compare' => 'BETWEEN',
//                   'type'    => 'NUMERIC'
//               )
//           ));
//       } else {
//           // If it's "£90+" filter, set only minimum price
//           $query->set('meta_query', array(
//               array(
//                   'key'     => '_price',
//                   'value'   => $min_price,
//                   'compare' => '>=',
//                   'type'    => 'NUMERIC'
//               )
//           ));
//       }
//   }
// }
// add_action('pre_get_posts', 'custom_price_filter_query');

function custom_product_filter_query($query)
{
  if (!is_admin() && $query->is_main_query() && (is_shop() || is_product_category())) {
    $meta_query = [];
    $tax_query = [];

    // Handle price filter
    if (isset($_GET['price'])) {
      $price_ranges = explode(',', $_GET['price']);
      $price_conditions = [];

      foreach ($price_ranges as $price_range) {
        $range = explode('-', $price_range);
        $min_price = isset($range[0]) ? intval($range[0]) : 0;
        $max_price = isset($range[1]) ? intval($range[1]) : 99999;

        $price_conditions[] = [
          'key'     => '_price',
          'value'   => [$min_price, $max_price],
          'compare' => 'BETWEEN',
          'type'    => 'NUMERIC'
        ];
      }

      if (!empty($price_conditions)) {
        $meta_query[] = ['relation' => 'OR'] + $price_conditions;
      }
    }

    // Handle attribute filters (including colors)
    $attributes = wc_get_attribute_taxonomies();
    foreach ($attributes as $attribute) {
      $taxonomy = 'pa_' . $attribute->attribute_name;
      if (isset($_GET[$taxonomy])) {
        $selected_terms = explode(',', $_GET[$taxonomy]);
        $tax_query[] = [
          'taxonomy' => $taxonomy,
          'field'    => 'slug',
          'terms'    => $selected_terms,
          'operator' => 'IN',
        ];
      }
    }

    if (!empty($meta_query)) {
      $query->set('meta_query', $meta_query);
    }
    if (!empty($tax_query)) {
      $query->set('tax_query', ['relation' => 'AND'] + $tax_query);
    }
  }
}
add_action('pre_get_posts', 'custom_product_filter_query');




function custom_comment_layout($comment, $args, $depth)
{
    ?>
    <li class="comment-item" id="comment-<?php comment_ID(); ?>">
      <div class="comment-avatar">
        <?php echo get_avatar($comment, 50); ?>
      </div>
      <div class="comment-content">
        <div class="comment-header">
          <span class="comment-author"><?php echo get_comment_author(); ?></span>
          <span class="comment-date"><?php echo get_comment_date('F j, Y'); ?></span>
        </div>
        <p class="comment-text"><?php comment_text(); ?></p>
        <?php
        comment_reply_link(array_merge($args, array(
          'depth' => $depth,
          'max_depth' => $args['max_depth'],
          'reply_text' => 'Reply',
        )));
        ?>
      </div>
    </li>
  <?php
}

function enable_comments_for_all_cpt_posts()
{
  global $wpdb;

  // Replace 'blogs' with your CPT slug
  $wpdb->query("UPDATE {$wpdb->posts} SET comment_status = 'open' WHERE post_type = 'blogs'");
}
add_action('init', 'enable_comments_for_all_cpt_posts');





function custom_woocommerce_products_per_page($cols)
{
  return 12; // Set to 3 products per page
}
add_filter('loop_shop_per_page', 'custom_woocommerce_products_per_page', 20);


function custom_redirect_shop_page()
{
  if (is_shop() && !is_search()) { // Allow search results to work
    wp_redirect(home_url('/products/'), 301); // 301 = Permanent Redirect
    exit;
  }
}
add_action('template_redirect', 'custom_redirect_shop_page');


// Custom Search Form Header section 
function custom_woocommerce_search_form()
{
  ?>
    <div class="search">
      <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
        <input type="hidden" name="post_type" value="product" />
        <i class="bi bi-search"></i>
        <input type="text" name="s" placeholder="Search Products..." value="<?php echo get_search_query(); ?>" />
        <!-- <button type="submit">Search</button>  -->
      </form>
    </div>
  <?php
}
add_shortcode('custom_woocommerce_search', 'custom_woocommerce_search_form');



// function custom_woocommerce_search_filter($query) {
//   if (!is_admin() && $query->is_main_query() && $query->is_search() && isset($_GET['post_type']) && $_GET['post_type'] === 'product') {
//       $search_term = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

//       if (!empty($search_term)) {
//           // Check if the search term includes 'category:'
//           $category_term = '';
//           if (strpos($search_term, 'category:') !== false) {
//               $parts = explode('category:', $search_term);
//               $search_term = trim($parts[0]); // Product search term
//               $category_term = trim($parts[1]); // Category search term
//               print_r($category_term);
//           }

//           // Set the product name filter
//           $query->set('s', $search_term);

//           // If category term is provided, add a tax query for category filtering
//           if (!empty($category_term)) {
//               $query->set('tax_query', [
//                   [
//                       'taxonomy' => 'product_cat',
//                       'field'    => 'slug',
//                       'terms'    => $category_term,
//                       'operator' => 'IN',
//                   ],

//               ]);
//               print_r($query);
//           }
//       }
//   }
// }
// add_action('pre_get_posts', 'custom_woocommerce_search_filter');

function custom_woocommerce_search_filter($query)
{
  if (!is_admin() && $query->is_main_query() && $query->is_search() && isset($_GET['post_type']) && $_GET['post_type'] === 'product' && isset($_GET['s'])) {
    $search_term = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

    if (!empty($search_term)) {
      // Check if the search term matches any product category
      $category = get_term_by('name', $search_term, 'product_cat');

      if ($category) {
        // If the search term matches a category, show products from that category
        $query->set('tax_query', [
          [
            'taxonomy' => 'product_cat',
            'field'    => 'id',
            'terms'    => $category->term_id,
            'operator' => 'IN',
          ],
        ]);

        // Remove the default product name search to show only category-related products
        $query->set('s', '');
      } else {
        // If no category match is found, perform a regular product search
        $query->set('s', $search_term);
      }
    }
  }
}
add_action('pre_get_posts', 'custom_woocommerce_search_filter');





// function custom_woocommerce_search_fix($query) {
//   if ($query->is_search() && !is_admin() && isset($_GET['s'])) {
//       $query->set('post_type', 'product'); // Force WooCommerce to search only products
//   }
// }
// add_action('pre_get_posts', 'custom_woocommerce_search_fix');


// Search Box

add_action('wp_ajax_custom_search_products_categories', 'custom_search_products_categories');
add_action('wp_ajax_nopriv_custom_search_products_categories', 'custom_search_products_categories');

function custom_search_products_categories()
{
  $search = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
  if (empty($search)) {
    wp_die();
  }

  // Search for Products
  $args_product = array(
    'post_type'      => 'product',
    'posts_per_page' => 5,
    's'              => $search,
  );
  $products = new WP_Query($args_product);

  // Search for Product Categories
  $args_category = array(
    'taxonomy'   => 'product_cat',
    'hide_empty' => false,
    'name__like' => $search,
    'number'     => 5,
  );
  $categories = get_terms($args_category);

  if ($products->have_posts() || !empty($categories)) {
    echo '<ul class="custom-search-results">';

    // Display Products
    while ($products->have_posts()) {
      $products->the_post();
      echo '<li class="search-item" data-url="' . esc_url(get_permalink()) . '">
                    <a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>
                  </li>';
    }
    wp_reset_postdata();

    // Display Categories
    foreach ($categories as $category) {
      $category_link = get_term_link($category);
      if (!is_wp_error($category_link)) {
        echo '<li class="search-item" data-url="' . esc_url($category_link) . '">
                        <a href="' . esc_url($category_link) . '"><strong>Category:</strong> ' . esc_html($category->name) . '</a>
                      </li>';
      }
    }

    echo '</ul>';
  } else {
    echo '<p>No results found</p>';
  }

  wp_die();
}


function custom_search_enqueue_scripts()
{
  wp_enqueue_script('custom-search', get_stylesheet_directory_uri() . '/custom-search.js', array('jquery'), null, true);
  wp_localize_script('custom-search', 'ajaxurl', array('ajaxurl' => admin_url('admin-ajax.php')));
}
add_action('wp_enqueue_scripts', 'custom_search_enqueue_scripts');




// product page image gallery
remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20);


add_action('woocommerce_before_single_product_summary', 'custom_woocommerce_product_image_gallery', 20);
function custom_woocommerce_product_image_gallery() {
  global $product;
  $image_id = $product->get_image_id();
  $image_url = wp_get_attachment_image_url($image_id, 'full');
  $gallery_ids = $product->get_gallery_image_ids();


  // Get the alt text for the product image
$alt_text = get_post_meta($image_id, '_wp_attachment_image_alt', true);

// Fallback for alt text if it's empty
if (empty($alt_text)) {
    $alt_text = 'Product image of ' . get_the_title($product->get_id()); // Default alt text
}

  if ($image_url) {
    // --------- PRODUCT GALLERY START ---------
    echo '<div class="product-image-gallery main-gallery">';
    echo '<div class="swiper mainGallery">';
    echo '<div class="product_wishlist_icon">';
    echo do_shortcode('[product_wishlist]');
    echo '</div>';
    echo '<div class="swiper-wrapper">';
    echo '<div class="swiper-slide">
            <div class="zoom-icn" data-imgUrl="' . esc_url($image_url) . '" data-index="1">
              <i class="bi bi-zoom-in"></i>
            </div>
            <img src="' . esc_url($image_url) . '" class="img-fluid" loading="lazy" alt="' . esc_attr($alt_text) . '">
          </div>';

    $index = 2;
    if (!empty($gallery_ids)) {
      foreach ($gallery_ids as $gallery_id) {
        $full_url = wp_get_attachment_image_url($gallery_id, 'full');
        echo '<div class="swiper-slide">
                <div class="zoom-icn" data-imgUrl="' . esc_url($full_url) . '" data-index="' . $index . '">
                  <i class="bi bi-zoom-in"></i>
                </div>
                <img src="' . esc_url($full_url) . '" class="img-fluid" loading="lazy" alt="' . esc_attr($alt_text) . '">
              </div>';
        $index++;
      }
    }
    echo '</div>'; // swiper-wrapper
    echo '</div>'; // mainGallery

    // Thumbnail Gallery
    echo '<div class="swiper thumbGallery" thumbsSlider="">';
    echo '<div class="swiper-button-next product-thumb-btn"></div>
    <div class="swiper-button-prev product-thumb-btn"></div>';
    echo '<div class="swiper-wrapper">';
    echo '<div class="swiper-slide">
            <div class="img-box">
              <img src="' . esc_url($image_url) . '" class="img-fluid" loading="lazy" alt="' . esc_attr(get_the_title()) . '">
            </div>
          </div>';

    if (!empty($gallery_ids)) {
      foreach ($gallery_ids as $gallery_id) {
        $thumb_url = wp_get_attachment_image_url($gallery_id, 'thumbnail');
        echo '<div class="swiper-slide">
                <div class="img-box">
                  <img src="' . esc_url($thumb_url) . '" class="img-fluid" loading="lazy" alt="">
                </div>
              </div>';
      }
    }
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '<span class="prod-img-text">Please note: The Slab size, thickness, finish and color could be slightly varied from the images.
 </span>' ;

    // --------- LIGHTHOUSE GALLERY START ---------
    echo '<div class="lighthouse" style="display:none;">';
    echo '<i class="bi bi-x-circle-fill close-lighthouse-btn"></i>';
    echo '<div class="wrapper">';
    echo '<div class="product-image-gallery">';
    // Main Gallery
    echo '<div class="swiper mainGallery">';
    echo '<div class="swiper-button-next light-main-btn"></div>
    <div class="swiper-button-prev light-main-btn"></div>';
    echo '<div class="swiper-wrapper">';
    echo '<div class="swiper-slide">
            <img src="' . esc_url($image_url) . '" class="img-fluid" loading="lazy" alt="">
          </div>';
    if (!empty($gallery_ids)) {
      foreach ($gallery_ids as $gallery_id) {
        $full_url = wp_get_attachment_image_url($gallery_id, 'full');
        echo '<div class="swiper-slide">
                <img src="' . esc_url($full_url) . '" class="img-fluid" loading="lazy" alt="">
              </div>';
      }
    }
    echo '</div>'; // swiper-wrapper
    echo '</div>'; // mainGallery

    // Thumbnail Gallery
    echo '<div class="swiper thumbGallery" thumbsSlider="">';
    echo '<div class="swiper-button-next light-thumb-btn"></div>
    <div class="swiper-button-prev light-thumb-btn"></div>';
    echo '<div class="swiper-wrapper">';
    echo '<div class="swiper-slide">
            <div class="img-box">
              <img src="' . esc_url($image_url) . '" class="img-fluid" loading="lazy" alt="">
            </div>
          </div>';
    if (!empty($gallery_ids)) {
      foreach ($gallery_ids as $gallery_id) {
        $thumb_url = wp_get_attachment_image_url($gallery_id, 'thumbnail');
        echo '<div class="swiper-slide">
                <div class="img-box">
                  <img src="' . esc_url($thumb_url) . '" class="img-fluid" loading="lazy" alt="">
                </div>
              </div>';
      }
    }
    echo '</div>'; // swiper-wrapper
    echo '</div>'; // thumbGallery
    echo '</div>'; // product-image-gallery
    echo '</div>'; // wrapper
    echo '</div>'; // lighthouse
  }
}


//Start Export and Import product by Id, Product Name, Size, Stock, Regualar Price
// function custom_woocommerce_product_export_columns($columns) {
//   $columns['variation_size'] = __('Size', 'woocommerce');
//   $columns['variation_price'] = __('Regular Price', 'woocommerce');
//   $columns['variation_stock'] = __('Stock Quantity', 'woocommerce');
//   return $columns;
// }
// add_filter('woocommerce_product_export_column_names', 'custom_woocommerce_product_export_columns');
// add_filter('woocommerce_product_export_product_default_columns', 'custom_woocommerce_product_export_columns');

// function custom_woocommerce_product_export_data($value, $product, $column_name) {
//   if ($product->is_type('variation')) {
//       switch ($column_name) {
//           case 'variation_size':
//               return get_post_meta($product->get_id(), 'attribute_pa_size', true);
//           case 'variation_price':
//               return $product->get_regular_price();
//           case 'variation_stock':
//               return $product->get_stock_quantity();
//       }
//   }
//   return $value;
// }
// add_filter('woocommerce_product_export_product_column_variation_size', 'custom_woocommerce_product_export_data', 10, 3);
// add_filter('woocommerce_product_export_product_column_variation_price', 'custom_woocommerce_product_export_data', 10, 3);
// add_filter('woocommerce_product_export_product_column_variation_stock', 'custom_woocommerce_product_export_data', 10, 3);


// function custom_woocommerce_product_import_columns($columns) {
//   $columns['variation_size'] = __('Size', 'woocommerce');
//   $columns['variation_price'] = __('Regular Price', 'woocommerce');
//   $columns['variation_stock'] = __('Stock Quantity', 'woocommerce');
//   return $columns;
// }
// add_filter('woocommerce_csv_product_import_mapping_options', 'custom_woocommerce_product_import_columns');
// add_filter('woocommerce_csv_product_import_mapping_default_columns', 'custom_woocommerce_product_import_columns');

// function custom_woocommerce_product_import_data($object, $data) {
//   if (isset($data['variation_size'])) {
//       update_post_meta($object->get_id(), 'attribute_pa_size', $data['variation_size']);
//   }
//   if (isset($data['variation_price'])) {
//       update_post_meta($object->get_id(), '_regular_price', $data['variation_price']);
//       update_post_meta($object->get_id(), '_price', $data['variation_price']);
//   }
//   if (isset($data['variation_stock'])) {
//       update_post_meta($object->get_id(), '_stock', $data['variation_stock']);
//   }
// }
// add_action('woocommerce_product_import_inserted_product_object', 'custom_woocommerce_product_import_data', 10, 2);
// Add custom columns for export
// function custom_woocommerce_product_export_columns($columns) {
//   $columns['variation_size'] = __('Size', 'woocommerce');
//   $columns['variation_thickness'] = __('Thickness', 'woocommerce');
//   $columns['variation_price'] = __('Regular Price', 'woocommerce');
//   $columns['variation_stock'] = __('Stock Quantity', 'woocommerce');
//   return $columns;
// }
// add_filter('woocommerce_product_export_column_names', 'custom_woocommerce_product_export_columns');
// add_filter('woocommerce_product_export_product_default_columns', 'custom_woocommerce_product_export_columns');

// // Populate custom export data
// function custom_woocommerce_product_export_data($value, $product, $column_name) {
//   if ($product->is_type('variation')) {
//       switch ($column_name) {
//           case 'variation_size':
//               return get_post_meta($product->get_id(), 'attribute_pa_size', true);
//           case 'variation_thickness':
//               return get_post_meta($product->get_id(), 'attribute_pa_thickness', true);
//           case 'variation_price':
//               return $product->get_regular_price();
//           case 'variation_stock':
//               return $product->get_stock_quantity();
//       }
//   }
//   return $value;
// }
// add_filter('woocommerce_product_export_product_column_variation_size', 'custom_woocommerce_product_export_data', 10, 3);
// add_filter('woocommerce_product_export_product_column_variation_thickness', 'custom_woocommerce_product_export_data', 10, 3);
// add_filter('woocommerce_product_export_product_column_variation_price', 'custom_woocommerce_product_export_data', 10, 3);
// add_filter('woocommerce_product_export_product_column_variation_stock', 'custom_woocommerce_product_export_data', 10, 3);

// // Add custom columns for import
// function custom_woocommerce_product_import_columns($columns) {
//   $columns['variation_size'] = __('Size', 'woocommerce');
//   $columns['variation_thickness'] = __('Thickness', 'woocommerce');
//   $columns['variation_price'] = __('Regular Price', 'woocommerce');
//   $columns['variation_stock'] = __('Stock Quantity', 'woocommerce');
//   return $columns;
// }
// add_filter('woocommerce_csv_product_import_mapping_options', 'custom_woocommerce_product_import_columns');
// add_filter('woocommerce_csv_product_import_mapping_default_columns', 'custom_woocommerce_product_import_columns');

// // Handle imported data for variations
// function custom_woocommerce_product_import_data($object, $data) {
//   if ($object->is_type('variation')) {
//       if (isset($data['variation_size'])) {
//           update_post_meta($object->get_id(), 'attribute_pa_size', $data['variation_size']);
//       }
//       if (isset($data['variation_thickness'])) {
//           update_post_meta($object->get_id(), 'attribute_pa_thickness', $data['variation_thickness']);
//       }
//       if (isset($data['variation_price'])) {
//           update_post_meta($object->get_id(), '_regular_price', $data['variation_price']);
//           update_post_meta($object->get_id(), '_price', $data['variation_price']);
//       }
//       if (isset($data['variation_stock'])) {
//           update_post_meta($object->get_id(), '_stock', $data['variation_stock']);
//       }
//   }
// }
// add_action('woocommerce_product_import_inserted_product_object', 'custom_woocommerce_product_import_data', 10, 2);


//new code for product export and import

// Add custom columns for export
function custom_woocommerce_product_export_columns($columns) {
    $columns['variation_size'] = __('Size', 'woocommerce');
    $columns['variation_thickness'] = __('Thickness', 'woocommerce');
    $columns['variation_price'] = __('Regular Price', 'woocommerce');
    $columns['variation_stock'] = __('Stock Quantity', 'woocommerce');
    $columns['variation_pcs'] = __('Pcs', 'woocommerce');
    $columns['variation_finish'] = __('Finish', 'woocommerce');
    return $columns;
}
add_filter('woocommerce_product_export_column_names', 'custom_woocommerce_product_export_columns');
add_filter('woocommerce_product_export_product_default_columns', 'custom_woocommerce_product_export_columns');

// Populate custom export data
function custom_woocommerce_product_export_data($value, $product, $column_name) {
    if ($product->is_type('variation')) {
        switch ($column_name) {
            case 'variation_size':
                return get_post_meta($product->get_id(), 'attribute_pa_size', true);
            case 'variation_thickness':
                return get_post_meta($product->get_id(), 'attribute_pa_thickness', true);
            case 'variation_price':
                return $product->get_regular_price();
            case 'variation_stock':
                return $product->get_stock_quantity();
            case 'variation_pcs':
                return get_post_meta($product->get_id(), 'attribute_pa_pcs', true);
            case 'variation_finish':
                return get_post_meta($product->get_id(), 'attribute_pa_finish', true);
        }
    }
    return $value;
}
add_filter('woocommerce_product_export_product_column_variation_size', 'custom_woocommerce_product_export_data', 10, 3);
add_filter('woocommerce_product_export_product_column_variation_thickness', 'custom_woocommerce_product_export_data', 10, 3);
add_filter('woocommerce_product_export_product_column_variation_price', 'custom_woocommerce_product_export_data', 10, 3);
add_filter('woocommerce_product_export_product_column_variation_stock', 'custom_woocommerce_product_export_data', 10, 3);
add_filter('woocommerce_product_export_product_column_variation_pcs', 'custom_woocommerce_product_export_data', 10, 3);
add_filter('woocommerce_product_export_product_column_variation_finish', 'custom_woocommerce_product_export_data', 10, 3);

// Add custom columns for import
function custom_woocommerce_product_import_columns($columns) {
    $columns['variation_size'] = __('Size', 'woocommerce');
    $columns['variation_thickness'] = __('Thickness', 'woocommerce');
    $columns['variation_price'] = __('Regular Price', 'woocommerce');
    $columns['variation_stock'] = __('Stock Quantity', 'woocommerce');
    $columns['variation_pcs'] = __('Pcs', 'woocommerce');
    $columns['variation_finish'] = __('Finish', 'woocommerce');
    return $columns;
}
add_filter('woocommerce_csv_product_import_mapping_options', 'custom_woocommerce_product_import_columns');
add_filter('woocommerce_csv_product_import_mapping_default_columns', 'custom_woocommerce_product_import_columns');

// Handle imported data for variations
function custom_woocommerce_product_import_data($object, $data) {
    if ($object->is_type('variation')) {
        if (isset($data['variation_size'])) {
            update_post_meta($object->get_id(), 'attribute_pa_size', $data['variation_size']);
        }
        if (isset($data['variation_thickness'])) {
            update_post_meta($object->get_id(), 'attribute_pa_thickness', $data['variation_thickness']);
        }
        if (isset($data['variation_price'])) {
            update_post_meta($object->get_id(), '_regular_price', $data['variation_price']);
            update_post_meta($object->get_id(), '_price', $data['variation_price']);
        }
        if (isset($data['variation_stock'])) {
            update_post_meta($object->get_id(), '_stock', $data['variation_stock']);
        }
        if (isset($data['variation_pcs'])) {
            update_post_meta($object->get_id(), 'attribute_pa_pcs', $data['variation_pcs']);
        }
        if (isset($data['variation_finish'])) {
            update_post_meta($object->get_id(), 'attribute_pa_finish', $data['variation_finish']);
        }
    }
}
add_action('woocommerce_product_import_inserted_product_object', 'custom_woocommerce_product_import_data', 10, 2);



//End

// //  Noindex Attribute Links Manually
// function noindex_woocommerce_attributes() {
//   if (is_tax('pa_color') || is_tax('pa_size') || is_tax('pa_finish') || is_tax('pa_pack-size') || is_tax('pa_pcs') || is_tax('pa_thickness')) { // Add more attributes if needed
//       echo '<meta name="robots" content="noindex, follow">';
//   }
// }
// add_action('wp_head', 'noindex_woocommerce_attributes');



add_filter('wpseo_sitemap_exclude_taxonomy', 'remove_all_attribute_sitemaps', 10, 2);
function remove_all_attribute_sitemaps($exclude, $taxonomy) {
    if (strpos($taxonomy, 'pa_') === 0) {
        return true;
    }
    return $exclude;
}




//Start add Order cancel button
// Add "Cancel Order" button in My Account > Orders List
add_filter('woocommerce_my_account_my_orders_actions', 'custom_add_cancel_order_button', 10, 2);
 
function custom_add_cancel_order_button($actions, $order) {
    if (in_array($order->get_status(), array('pending', 'on-hold', 'processing'))) {
        $actions['cancel'] = array(
            'url'  => wp_nonce_url(add_query_arg('cancel_order', $order->get_id()), 'woocommerce-cancel_order'),
            'name' => __('Cancel', 'woocommerce'),
        );
    }
    return $actions;
}
 
// Add "Cancel Order" button to Order Details Page (View Order)
add_action('woocommerce_order_details_after_order_table', 'custom_add_cancel_button_order_details');
 
function custom_add_cancel_button_order_details($order) {
    if (in_array($order->get_status(), array('pending', 'on-hold', 'processing'))) {
        $cancel_url = wp_nonce_url(add_query_arg('cancel_order', $order->get_id()), 'woocommerce-cancel_order');
        echo '<p><a href="' . esc_url($cancel_url) . '" class="button cancel-order-button">' . __('Cancel Order', 'woocommerce') . '</a></p>';
    }
}
 
// Process Order Cancellation
add_action('wp', 'custom_process_order_cancellation');
 
function custom_process_order_cancellation() {
    if (isset($_GET['cancel_order']) && isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'woocommerce-cancel_order')) {
        $order_id = absint($_GET['cancel_order']);
        $order = wc_get_order($order_id);
 
        if ($order && in_array($order->get_status(), array('pending', 'on-hold', 'processing'))) {
            $order->update_status('cancelled', __('Order cancelled by customer', 'woocommerce'));
            wc_add_notice(__('Your order has been cancelled.', 'woocommerce'), 'success');
            wp_safe_redirect(wc_get_account_endpoint_url('orders'));
            exit;
        }
    }
}


//End Button


add_action('woocommerce_order_details_after_order_table', 'custom_show_order_again_button');

function custom_show_order_again_button($order) {
    if (is_user_logged_in() && $order->has_status(array('completed', 'processing'))) {
        echo '<p class="order-again-button">';
        woocommerce_order_again_button($order);
        echo '</p>';
    }
}

add_filter('woocommerce_order_button_text', 'custom_order_again_button_text');

function custom_order_again_button_text($text) {
    return $text === 'Order Again' ? 'Reorder' : $text;
}



 add_filter( 'woocommerce_account_menu_items', 'bbloomer_hide_downloads_tab_my_account', 9999 );
 
 function bbloomer_hide_downloads_tab_my_account( $items ) {
     $downloads = ! empty( WC()->customer ) ? WC()->customer->get_downloadable_products() : false;
     $has_downloads = (bool) $downloads;
     if ( ! $has_downloads ) unset( $items['downloads'] );
     return $items;
 }
 


 add_action('wp_ajax_filter_postcode_list', 'filter_postcode_list_callback');
 add_action('wp_ajax_nopriv_filter_postcode_list', 'filter_postcode_list_callback');
 
 function filter_postcode_list_callback() {
     global $wpdb;
     $table_name = $wpdb->prefix . 'custom_postcode_shipping';
 
     $search = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
     $like = '%' . $wpdb->esc_like($search) . '%';
 
     $results = $wpdb->get_results(
         $wpdb->prepare(
             "SELECT * FROM $table_name WHERE postcode LIKE %s OR town LIKE %s OR region LIKE %s ORDER BY postcode ASC",
             $like, $like, $like
         ),
         ARRAY_A
     );
 
     // Output HTML table
     if (!function_exists('render_postcode_table')) {
         function render_postcode_table($results) {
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
     }
 
     echo render_postcode_table($results);
     wp_die();
 }
 

add_filter('woocommerce_email_footer_text', 'custom_woocommerce_email_footer_text');
function custom_woocommerce_email_footer_text($footer_text) {
    return 'Thank you for shopping with us!'; // Return empty to remove it completely
}


add_action( 'wp_footer', 'wpm_redirect_cf7' );
function wpm_redirect_cf7() { ?>
    <script type="text/javascript">
    document.addEventListener('wpcf7mailsent', function(event) {
        if ('1ddb4e2' == event.detail.contactFormId) {
          window.location.href = 'https://slateblue-loris-683625.hostingersite.com/thank-you/';
        } 
    }, false);
    </script>
<?php }



function per_m2_mini(){
  global $product;

  if ( ! $product ) return ''; // safety check

  if ( $product->is_type( 'variable' ) ) {
      $variations = $product->get_available_variations();
      $per_m2_prices = array();

      foreach ( $variations as $variation_data ) {
          $variation_obj = wc_get_product( $variation_data['variation_id'] );
          if ( ! $variation_obj ) continue;

          $regular_price = (float) $variation_obj->get_regular_price();
          $pack_size_raw = isset( $variation_data['attributes']['attribute_pa_pack-size'] ) ? 
              str_replace('-', '.', $variation_data['attributes']['attribute_pa_pack-size']) : 0;
          // print($pack_size_raw);

          $pack_size_value = floatval( $pack_size_raw );

          if ( $pack_size_value > 0 && $regular_price > 0 ) {
              $per_m2_price = $regular_price / $pack_size_value;
              $per_m2_prices[] = $per_m2_price;
          }
      }

      if ( ! empty( $per_m2_prices ) ) {
          $min_per_m2_price = min( $per_m2_prices );
          return '<span Class="from_style">From: </span> £' . number_format( $min_per_m2_price, 2 ) . '';
      } else {
          // return $product->get_price_html();
          echo 'N/A';
      }

  } else {
      // return $product->get_price_html();
      echo 'N/A';
  }
}
add_shortcode('shortcode_per_m2_mini', 'per_m2_mini');



// add_filter( 'woocommerce_get_item_data', 'add_per_m2_to_cart_item_data', 10, 2 );
// function add_per_m2_to_cart_item_data( $item_data, $cart_item ) {
//     if ( isset( $cart_item['variation']['attribute_pa_pack-size'] ) && isset( $cart_item['data'] ) ) {
//         $pack_size = str_replace(',', '.', $cart_item['variation']['attribute_pa_pack-size']);
//         $pack_size_value = floatval( $pack_size );
//         $regular_price = (float) $cart_item['data']->get_regular_price();

//         if ( $pack_size_value > 0 && $regular_price > 0 ) {
//             $per_m2_price = $regular_price / $pack_size_value;

//             // Add per m² price to cart item data
//             $item_data[] = array(
//                 'name' => 'Per m²',
//                 'value' => number_format($per_m2_price, 2). ' /m²',
//             );
//         }
//     }
//     return $item_data;
// }


add_filter( 'woocommerce_get_item_data', 'add_per_m2_to_cart_item_data', 10, 2 );
function add_per_m2_to_cart_item_data( $item_data, $cart_item ) {
    if ( isset( $cart_item['variation']['attribute_pa_pack-size'] ) && isset( $cart_item['data'] ) ) {
        $pack_size = str_replace('-', '.', $cart_item['variation']['attribute_pa_pack-size']);
        $pack_size_value = floatval( $pack_size );
        $regular_price = (float) $cart_item['data']->get_regular_price();

        if ( $pack_size_value > 0 && $regular_price > 0 ) {
            $per_m2_price = $regular_price / $pack_size_value;
            $item_data[] = array(
                'name'  => 'Per m²',
                'value' => number_format($per_m2_price, 2). ' /m²',
            );
        }
    }
    return $item_data;
}


add_action( 'woocommerce_add_order_item_meta', 'save_per_m2_to_order_item_meta', 10, 3 );
function save_per_m2_to_order_item_meta( $item_id, $values, $cart_item_key ) {
    if ( isset( $values['variation']['attribute_pa_pack-size'] ) && isset( $values['data'] ) ) {
        $pack_size = str_replace('-', '.', $values['variation']['attribute_pa_pack-size']);
        $pack_size_value = floatval( $pack_size );
        $regular_price = (float) $values['data']->get_regular_price();

        if ( $pack_size_value > 0 && $regular_price > 0 ) {
            $per_m2_price = $regular_price / $pack_size_value;
            wc_add_order_item_meta( $item_id, 'Per m²', number_format($per_m2_price, 2). ' /m²', );
        }
    }
}



// Set minimum product quantity to 1 on single product page and cart page
// function custom_woocommerce_quantity_input_args( $args, $product ) {
//   $args['min_value'] = 1; // Minimum value is 1
//   return $args;
// }
// add_filter( 'woocommerce_quantity_input_args', 'custom_woocommerce_quantity_input_args', 10, 2 );


// // Prevent negative or zero quantities in cart update
// function custom_validate_cart_item_quantity( $passed, $product_id, $quantity ) {
//   if ( $quantity < 1 ) {
//       wc_add_notice( __( 'Quantity cannot be zero or negative.', 'woocommerce' ), 'error' );
//       return false;
//   }
//   return $passed;
// }
// add_filter( 'woocommerce_add_to_cart_validation', 'custom_validate_cart_item_quantity', 10, 3 );


// 1. Set minimum product quantity to 1 on single product page and cart page
function custom_woocommerce_quantity_input_args( $args, $product ) {
  $args['min_value'] = 1; // Minimum value is 1
  return $args;
}
add_filter( 'woocommerce_quantity_input_args', 'custom_woocommerce_quantity_input_args', 10, 2 );

// 2. Prevent adding to cart with 0 or negative quantities
function custom_validate_cart_item_quantity( $passed, $product_id, $quantity ) {
  if ( $quantity < 1 ) {
      wc_add_notice( __( 'Quantity cannot be zero or negative.', 'woocommerce' ), 'error' );
      return false;
  }
  return $passed;
}
add_filter( 'woocommerce_add_to_cart_validation', 'custom_validate_cart_item_quantity', 10, 3 );

// 3. Prevent cart quantity updates with 0 or negative numbers
function custom_prevent_invalid_cart_update() {
  foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
      if ( $cart_item['quantity'] < 1 ) {
          // Reset to 1 if invalid
          WC()->cart->set_quantity( $cart_item_key, 1 );
          wc_add_notice( __( 'Quantity cannot be zero or negative — it has been reset to 1.', 'woocommerce' ), 'error' );
      }
  }
}
add_action( 'woocommerce_before_calculate_totals', 'custom_prevent_invalid_cart_update' );



function custom_variation_quantity_input_script() {
  ?>
  <script type="text/javascript">
  jQuery(document).ready(function($){
      // Prevent typing minus sign only
      $(document).on('keydown', 'input.variation-qty', function(e) {
          if (e.key === '-') {
              e.preventDefault();
          }
      });
  });
  </script>
  <?php
}
add_action( 'wp_footer', 'custom_variation_quantity_input_script' );


// Start remove testimonial url from sitemap

function disable_testimonial_permalink($link, $post) {
    if ($post->post_type === 'testimonial') {
        return ''; // or return home_url('/testimonials/');
    }
    return $link;
}
add_filter('post_type_link', 'disable_testimonial_permalink', 10, 2);


add_filter('wpseo_sitemap_exclude_post_type', function($value, $post_type) {
    return ($post_type === 'testimonial') ? true : $value;
}, 10, 2);

// function exclude_testimonials_from_sitemap($args, $post_type) {
//     if ($post_type === 'testimonial') {
//         return false;
//     }
//     return $args;
// }
// add_filter('wp_sitemaps_post_types', function($post_types) {
//     unset($post_types['testimonial']);
//     return $post_types;
// });

//End code


add_filter('woocommerce_product_import_pre_insert_product_object', 'set_stock_status_if_stock_blank', 10, 2);

function set_stock_status_if_stock_blank($product, $data) {
    $stock = isset($data['stock_quantity']) ? trim($data['stock_quantity']) : '';

    if ($stock === '') {
        $product->set_manage_stock(true);
        $product->set_stock_quantity(0); // Set to 0 to reflect no stock
        $product->set_stock_status('outofstock'); // Set stock status to out of stock
    }

    return $product;
}


add_filter('wpseo_robots', function($robots) {

    if (is_tax() && strpos(get_queried_object()->taxonomy, 'pa_') === 0) {

        return 'noindex,follow';

    }

    return $robots;

});



add_action('wp_footer', 'cf7_redirect_thank_you');
function cf7_redirect_thank_you() {
    ?>
    <script type="text/javascript">
      document.addEventListener('wpcf7mailsent', function(event) {
          // Replace with your actual Contact Form 7 ID
          if (event.detail.contactFormId == '447') {
              window.location.href = "https://stonecera.co.uk/thank-you/";
          }
      }, false);
    </script>
    <?php
}


function add_product_category_schema_json_ld() {
    if (is_product_category()) {
        $term = get_queried_object();
        $schema_json = get_field('item_list', $term);

        if ($schema_json) {
            echo '<script type="application/ld+json">' . $schema_json . '</script>';
        }
    }
}
add_action('wp_head', 'add_product_category_schema_json_ld');


// Output ACF blog_schema for custom post type 'blogs'
function output_custom_blog_schema() {
    if (is_singular('blogs')) {
        $schema = get_field('blog_schema');
        if ($schema) {
            echo $schema;
        }
    }
}
add_action('wp_head', 'output_custom_blog_schema'); // Add to <head>




// Schema for Home page
function add_homepage_schema_json_ld() {
    // if (is_front_page() || is_home()) {
    if (is_front_page()) {
        ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Stonecera",
  "url": "https://stonecera.co.uk/",
  "logo": "https://stonecera.co.uk/wp-content/uploads/2025/02/logo.png",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "44 333 242 0255",
    "contactType": "sales",
    "areaServed": "GB",
    "availableLanguage": "en"
  },
  "sameAs": [
    "https://www.facebook.com/stonecera",
    "https://x.com/Stonecera129622",
    "https://www.instagram.com/stone.cera/",
    "https://www.linkedin.com/company/stonecera/",
    "https://uk.pinterest.com/stonecera0/",
    "https://stonecera.co.uk/"
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Stonecera",
  "image": "https://stonecera.co.uk/wp-content/uploads/2025/02/logo.png",
  "@id": "",
  "url": "https://stonecera.co.uk/",
  "telephone": "44 333 242 0255",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "21 High Street, Harrow On The Hill, Middlesex, England",
    "addressLocality": "Middlesex",
    "postalCode": "HA1 3HT",
    "addressCountry": "GB"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 51.5709579,
    "longitude": -0.3389765
  },
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": [
      "Monday",
      "Tuesday",
      "Wednesday",
      "Thursday",
      "Friday"
    ],
    "opens": "07:00",
    "closes": "16:00"
  },
  "sameAs": [
    "https://www.facebook.com/stonecera",
    "https://x.com/Stonecera129622",
    "https://www.instagram.com/stone.cera/",
    "https://www.linkedin.com/company/stonecera/",
    "https://uk.pinterest.com/stonecera0/",
    "https://stonecera.co.uk/"
  ] 
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Stonecera",
  "url": "https://stonecera.co.uk/",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://stonecera.co.uk/?s={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
        <?php
    }
}
add_action('wp_head', 'add_homepage_schema_json_ld');



// Output custom schema on product pages
add_action('wp_head', 'output_custom_product_schema');
function output_custom_product_schema() {
    if (is_product()) {
        global $post;
        $schema = get_field('schema_markup', $post->ID);
        if (!empty($schema)) {
            // echo '<script type="application/ld+json">' . $schema . '</script>';
            echo $schema;
        }
    }
}

function custom_wpseo_robots_all_pagination($robots) {
    if (is_paged()) {
        $robots['index'] = 'noindex';
        $robots['follow'] = 'follow';
    }
    return $robots;
}
add_filter('wpseo_robots_array', 'custom_wpseo_robots_all_pagination');

//this code for canonical url set dynamicaly
function add_dynamic_canonical_tag() {
    // Check if we are on a specific page that displays products
    if (is_page('products')) { // Assuming the page is titled "Products"
        // Canonical URL for product listing or overview page
        $canonical_url = home_url('/products/'); // Adjust based on your structure

        echo '<link rel="canonical" href="' . esc_url($canonical_url) . '" />';
    }


    // Check if we are on a product category or shop page (pagination handling)
    if (is_product_category() || is_shop()) {
        // Get the current page number for pagination
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        
        // If it's paginated, point to the first page of the product category
        if ($paged > 1) {
            $canonical_url = get_term_link(get_queried_object());
        } else {
            $canonical_url = get_term_link(get_queried_object());
        }

        // Output the canonical tag for the shop or category page
        echo '<link rel="canonical" href="' . esc_url($canonical_url) . '" />';
    }
}
add_action('wp_head', 'add_dynamic_canonical_tag');



// make noindex for blog category
// function noindex_blog_category_taxonomy() {
//     if (is_tax('blog_category')) {
//         echo '<meta name="robots" content="noindex, follow">' . "\n";
//     }
// }
// add_action('wp_head', 'noindex_blog_category_taxonomy');


// add_filter('wpseo_json_ld_output', function($output) {
//     if (is_front_page()) {
//         return false; // disable Yoast schema only on homepage
//     }
//     return $output; // keep schema on other pages
// });

// Show All Products Schema for Products Reviews 
// add_action('wp_footer', 'inject_acf_reviews_data');

// function inject_acf_reviews_data() {
//     if (is_product() && function_exists('get_field')) {
//         $reviews = get_field('product_reviews', 'option'); // ✅ correct usage
//         if ($reviews) {
//             echo '<script type="application/ld+json">' . $reviews . '</script>';
//         }
//     }
// }


add_action('wp_footer', 'inject_product_review_schema_jsonld', 100);

function inject_product_review_schema_jsonld() {
    if (!is_product()) return;

    global $product;

    if (!$product || !is_a($product, 'WC_Product')) return;

    $product_id = $product->get_id();
    $product_name = $product->get_name();
    $product_image = wp_get_attachment_url($product->get_image_id());

    $product_description = get_post_meta($product_id, '_yoast_wpseo_metadesc', true);
    if (!$product_description) {
        $product_description = wp_strip_all_tags(get_the_excerpt($product_id));
    }

    $brand_name = 'Stonecera';

    $schema = [
        "@context" => "https://schema.org/",
        "@type" => "Product",
        "name" => $product_name,
        "image" => $product_image,
        "description" => $product_description,
        "sku" => $product->get_sku(),
        "brand" => [
            "@type" => "Brand",
            "name" => $brand_name
        ],
        "aggregateRating" => [
            "@type" => "AggregateRating",
            "ratingValue" => "5",
            "ratingCount" => "8"
        ]
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}
