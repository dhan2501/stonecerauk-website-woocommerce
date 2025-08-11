<?php

/**
 * Single Product Meta
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/meta.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     3.0.0
 */

if (! defined('ABSPATH')) {
    exit;
}

global $product;
?>
<div class="product_meta d-none">

    <?php do_action('woocommerce_product_meta_start'); ?>

    <?php if (wc_product_sku_enabled() && ($product->get_sku() || $product->is_type('variable'))) : ?>

        <span class="sku_wrapper"><?php esc_html_e('SKU:', 'woocommerce'); ?> <span class="sku"><?php echo ($sku = $product->get_sku()) ? $sku : esc_html__('N/A', 'woocommerce'); ?></span></span>

    <?php endif; ?>

    <?php echo wc_get_product_category_list($product->get_id(), ', ', '<span class="posted_in">' . _n('Category:', 'Categories:', count($product->get_category_ids()), 'woocommerce') . ' ', '</span>'); ?>

    <?php echo wc_get_product_tag_list($product->get_id(), ', ', '<span class="tagged_as">' . _n('Tag:', 'Tags:', count($product->get_tag_ids()), 'woocommerce') . ' ', '</span>'); ?>

    <?php do_action('woocommerce_product_meta_end'); ?>
</div>
<div class="features-cards">
    <div class="row row-gap-3">
        <?php if( have_rows('product_advantages_section', 'options') ): ?>
                <?php while( have_rows('product_advantages_section', 'options') ): the_row(); 
                    $images = get_sub_field('image');
                    $image_id = attachment_url_to_postid($images); // Get image ID from URL
                    $alt_text = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                    $content = get_sub_field('content');
                ?>                    
                    <div class="col-lg-3 col-md-3 col-sm-6 ">
                        <div class="card">
                            <div class="img-box">
                                <img src="<?= $images; ?>" class="img-fluid" alt="<?= $alt_text; ?>">
                            </div>
                            <div class="text">
                                <h4><?= $content; ?></h4>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
        <?php endif; ?>    
    </div>
</div>
<div class="prod-call">
    <div class="row h-100">
        <div class="col-lg-4 col-md-5 my-md-auto text-md-start text-center mb-2">
            <?php
            $heading = get_field('Connection', 'options');
            ?>
            <h5><?= $heading; ?></h5>
        </div>
        <div class="col-lg-8 col-md-7 d-flex justify-content-md-end justify-content-center align-items-center gap-md-3 gap-1 flex-wrap">
            <?php 
            $tel_num = get_field('phone_number', 'options'); 
            $mail_num = get_field('email_address', 'options'); 
            ?>
                <button class="call-now-btn" type="button" data-bs-toggle="modal" data-bs-target="#callBack">
                    <i class="bi bi-telephone-fill me-2"></i>
                    <span>Get a Call Back</span>
                </button>
            <a href="mailto:<?= $mail_num; ?>">
                <button class="mail-now-btn">
                    <i class="bi bi-envelope me-2"></i>
                    <span>Mail Us</span>
                </button>
            </a>
        </div>
    </div>
</div>
<?php $delivery_time = get_field('delivery_text', 'options'); ?>
<?php $pincode_check = get_field('pin_code_shortcode', 'options');  ?>
<span class="d-block mt-3 estimated-text"><i class="bi bi-geo-alt-fill me-1"></i><?= $delivery_time; ?></span>
<div class="mt-1 pinCheck"><?= $pincode_check; ?></div>
<div class="prod-acc-des">
    <div class="accordion" id="accordionExample">
        <?php 
        // Check value exists.
        if( have_rows('product_descriptions') ):

            // Loop through rows.
            while ( have_rows('product_descriptions') ) : the_row(); 
                if( get_row_layout() == 'material_used' ):
                    $title = get_sub_field('title');
                    $content = get_sub_field('content');
            ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <?= $title; ?>
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <?= $content; ?>
                            </div> 
                        </div>
                    </div>
            <?php
                elseif( get_row_layout() == 'application_area' ):
                    $title = get_sub_field('title');
                    $content = get_sub_field('content');
            ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                               <?= $title; ?>
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <?= $content; ?>
                            </div> 
                        </div>
                    </div>
            <?php
                elseif( get_row_layout() == 'care_instructions' ):
                    $title = get_sub_field('title');
                    $content = get_sub_field('content');
            ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                            <?= $title; ?>
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <?= $content; ?>
                        </div> 
                    </div>
                </div>
            <?php 
            endif;

            // End loop.
            endwhile;
            // No value.
            else :
                // Do something...
            endif; 
            ?>
    </div>
</div>