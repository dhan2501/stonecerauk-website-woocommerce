<?php
/*Template Name: About Us Page */
get_header();
?>
    <main class="main-section">
        <section class="about-us-page">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a
                                href="<?= site_url();?>">Home</a></li>
                        <li class="breadcrumb-item active"
                            aria-current="page"><?php the_title(); ?></li>
                    </ol>
                </nav>
                <h1><?php the_title(); ?></h1>
                <hr class="divider mb-4">
<?php
// Check value exists.
if( have_rows('about_page_sections') ):

    // Loop through rows.
    while ( have_rows('about_page_sections') ) : the_row(); ?>
                
                <?php 
                        // Case: About Section layout.
                        if( get_row_layout() == 'about_content_section' ): ?>  
                        <?php
                        $content = get_sub_field('content');
                        $img_1 = get_sub_field('image_1');
                        $img_2 = get_sub_field('image_2');
                        $img_3 = get_sub_field('image_3');
                        $img_4 = get_sub_field('image_4');
                        // $image_id = attachment_url_to_postid($icons); // Get attachment ID
                        // $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);

                        ?>
                        <div class="row">
                    <div class="col-lg-6">
                        <div class="about-text">
                            <?= $content; ?>
                        </div>
                    </div>
                    <div class="col-lg-6 my-auto">
                        <div class="img-box-main">
                            <div class="row">
                                <div class="col-8">
                                    <img loading="lazy" src=" <?= $img_1; ?>" class="img-fluid" alt="">
                                </div>
                                <div class="col-4">
                                    <img loading="lazy" src=" <?= $img_2; ?>" alt="" class="img-fluid">
                                </div>
                            </div>
                            <div class="row sm-img">
                                <div class="col-7">
                                    <img loading="lazy" src=" <?= $img_3; ?>" class="img-fluid" alt="">
                                </div>
                                <div class="col-5">
                                    <img loading="lazy" src=" <?= $img_4; ?>" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>
        <?php elseif(get_row_layout() == 'second_section'):?>
            <?php 
                $content = get_sub_field('content');
                $heading = get_sub_field('heading');
                $img_1 = get_sub_field('image_1');
                $img_2 = get_sub_field('image_2');
                $img_3 = get_sub_field('image_3');
                $img_4 = get_sub_field('image_4');
                // $image_id = attachment_url_to_postid($icons); // Get attachment ID
                //         $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
            ?>
        <section class="more-details">
            <div class="container">
                <div class="row flex-lg-row flex-column-reverse">
                    <div class="col-lg-6">
                        <div class="img-box-main">
                            <div class="img-cont text-end">
                                <img loading="lazy" src="<?=  $img_1; ?>" class="img-fluid img-sm" alt="">
                                <img loading="lazy" src="<?=  $img_2; ?>" class="img-fluid" alt="">
                            </div>
                            <div class="img-cont">
                                <img loading="lazy" src="<?=  $img_3; ?>" class="img-fluid" alt="">
                                <img loading="lazy" src="<?=  $img_4; ?>" class="img-fluid img-md" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 my-auto">
                        <div class="content">
                            <h3><?= $heading; ?></h3>
                            <?= $content; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php elseif(get_row_layout() == 'third_section'):?>
        <?php
            $heading = get_sub_field('heading');
            $sub_heading = get_sub_field('sub_heading');
        ?>
        <section class="advantages">
            <div class="container">
                <div class="section-title">
                    <h2 class="heading text-center"><?= $heading; ?></h2>
                    <p class="text-center mt-4"><?= $sub_heading; ?></p>
                </div>
                <div class="row mt-4">
                <?php if( have_rows('feature_delivery') ): ?>
                    <?php while ( have_rows('feature_delivery') ) : the_row(); 
                        $icons = get_sub_field('icon');
                        $title = get_sub_field('title');
                        $content =  get_sub_field('content');
                    ?>
                    <div class="col-lg-4 col-md-4 d-flex">
                        <div class="card">
                            <div class="icn">
                                <i class="bi <?= $icons; ?>"></i>
                            </div>
                            <h4><?= $title; ?></h4>
                            <p><?= $content; ?></p>
                        </div>
                    </div>
                    <?php
                        endwhile;
                    endif;
                    ?> 
                </div>
            </div>
        </section>
        <?php elseif(get_row_layout() == 'fourth_section'):?>
        <?php
            $heading = get_sub_field('heading');
            $sub_heading = get_sub_field('sub_heading');
            $contact_form_heading = get_sub_field('contact_form_heading');
        ?>
        <section class="contact-top about-pag">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 ">
                        <div class="page-des mb-4">
                            <h2 class="heading"><?= $heading; ?></h2>
                            <p><?= $sub_heading; ?></p>
                            <div class="cont-info">
                                <a href="tel:<?= the_field('phone_text', 'options');?>">
                                    <div class="card">
                                        <div class="icn">
                                            <i
                                                class="bi bi-telephone-fill"></i>
                                        </div>
                                        <div class="info">
                                            <span>
                                                <?= the_field('phone_text', 'options');?>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                                <a href="mailto:<?= the_field('envelope_text', 'options');?>">
                                    <div class="card">
                                        <div class="icn">
                                            <i class="bi bi-envelope-fill"></i>
                                        </div>
                                        <div class="info">
                                            <span>
                                                <?= the_field('envelope_text', 'options');?>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                                <a href>
                                    <div class="card">
                                        <div class="icn">
                                            <i class="bi bi-geo-alt-fill"></i>
                                        </div>
                                        <div class="info">
                                            <span>
                                                <!-- 21 High Street, Harrow On The
                                                Hill, Middlesex, England, HA1
                                                3HT  -->
                                                <?= the_field('address', 'options');?>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 ">
                        <div class="contact-form">
                            <h3><?= $contact_form_heading; ?></h3>
                            <?= do_shortcode('[contact-form-7 id="1ddb4e2" title="Contact Form"]'); ?>
                        </div>
                    </div>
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
<?php get_footer(); ?>