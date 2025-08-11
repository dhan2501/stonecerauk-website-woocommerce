<?php
/**
 * Plugin Name: Customer Reviews & Testimonials
 * Plugin URI:  https://stonecera.co.uk/
 * Description: A simple plugin to add customer reviews as a custom post type with star ratings. **Shortcode [customer_reviews]**
 * Version:     1.0
 * Author:      Senior Developer Dhananjay Gupta
 * Author URI:  https://stonecera.co.uk/
 * License:     GPL2
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Enqueue Stylesheet
function customer_reviews_enqueue_styles() {
    wp_enqueue_style(
        'customer-reviews-style',
        plugin_dir_url(__FILE__) . 'css/styles.css',
        array(),
        '1.0'
    );
}
add_action('wp_enqueue_scripts', 'customer_reviews_enqueue_styles');

// Register Custom Post Type
function create_testimonial_cpt() {
    $args = array(
        'labels' => array(
            'name' => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New Testimonial',
            'edit_item' => 'Edit Testimonial',
            'new_item' => 'New Testimonial',
            'view_item' => 'View Testimonial',
            'search_items' => 'Search Testimonials',
            'not_found' => 'No Testimonials Found',
            'not_found_in_trash' => 'No Testimonials Found in Trash',
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-testimonial',
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields','excerpt'),
        'rewrite' => array('slug' => 'testimonials'),
    );
    register_post_type('testimonial', $args);
}
add_action('init', 'create_testimonial_cpt');

// Add Custom Meta Box for Star Rating
function add_testimonial_meta_box() {
    add_meta_box(
        'testimonial_rating',
        'Star Rating',
        'testimonial_rating_callback',
        'testimonial',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'add_testimonial_meta_box');

function testimonial_rating_callback($post) {
    $rating = get_post_meta($post->ID, '_testimonial_rating', true);
    ?>
    <label for="testimonial_rating">Rating (1-5):</label>
    <select name="testimonial_rating" id="testimonial_rating">
        <?php for ($i = 1; $i <= 5; $i++) : ?>
            <option value="<?php echo $i; ?>" <?php selected($rating, $i); ?>><?php echo $i; ?></option>
        <?php endfor; ?>
    </select>
    <?php
}

function save_testimonial_rating($post_id) {
    if (isset($_POST['testimonial_rating'])) {
        update_post_meta($post_id, '_testimonial_rating', $_POST['testimonial_rating']);
    }
}
add_action('save_post', 'save_testimonial_rating');

// Shortcode to Display Testimonials
function display_testimonials_shortcode($atts) {
    ob_start();
    $query = new WP_Query(array(
        'post_type'      => 'testimonial',
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));

    if ($query->have_posts()) {
        echo '<div class="testimonials-list">';
        while ($query->have_posts()) {
            $query->the_post();
            $rating = get_post_meta(get_the_ID(), '_testimonial_rating', true);
            ?>
            <div class="testimonial-item">  
                 <div class="testimonial-content"><?php the_content(); ?></div>             
                <div class="testimonial-rating">
                    <?php for ($i = 1; $i <= 5; $i++) {
                        echo ($i <= $rating) ? '⭐' : '☆';
                    } ?>
                </div>                
                <h3><?php the_title(); ?></h3>
            </div>
            <?php
        }
        echo '</div>';
        wp_reset_postdata();
    } else {
        echo '<p>No testimonials found.</p>';
    }
    return ob_get_clean();
}
add_shortcode('customer_reviews', 'display_testimonials_shortcode');

// Enqueue Styles
// function testimonial_styles() {
//     echo '<style>
//         .testimonials-list { display: grid; grid-gap: 20px; }
//         .testimonial-item { border: 1px solid #ddd; padding: 15px; border-radius: 8px; }
//         .testimonial-rating { color: gold; font-size: 20px; }
//     </style>';
// }
// add_action('wp_head', 'testimonial_styles');

function restrict_plugin_deletion($actions, $plugin_file) {
    if ($plugin_file == plugin_basename(__FILE__)) {
        unset($actions['delete']); // Remove the delete link
    }
    return $actions;
}
add_filter('plugin_action_links', 'restrict_plugin_deletion', 10, 2);


function show_custom_plugin_warning() {
    $screen = get_current_screen();
    if ($screen->id === 'plugins') {
        echo '<div class="notice notice-warning"><p><strong>Important:</strong> The "Customer Reviews & Testimonials" plugin is a required plugin and should not be deleted.</p></div>';
    }
}
add_action('admin_notices', 'show_custom_plugin_warning');
