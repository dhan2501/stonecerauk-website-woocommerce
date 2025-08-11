<?php
/*Template Name: Contact Us Page */
get_header();
?>
        <main class="main-section">
            <section class="category-page contact-top">

                <div class="container mb-lg-5 mb-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a
                                    href="<?= site_url(); ?>">Home</a></li>
                            <li class="breadcrumb-item active"
                                aria-current="page">Contact Us</li>
                        </ol>
                    </nav>
                    <div class="row g-0">
                        <div class="col-lg-6 ">
                            <div class="page-des mb-4">
                                <h1><?= get_field('heading_contact');?></h1>
                                <p><?= get_field('short_content');?></p>
                                <div class="cont-info">
                                    <a href="tel: <?= get_field('phone_number');?>">
                                        <div class="card">
                                            <div class="icn">
                                                <i
                                                    class="bi bi-telephone-fill"></i>
                                            </div>
                                            <div class="info">
                                                <span>
                                                    <?= get_field('phone_number');?>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="mailto: <?= get_field('email_address');?>">
                                        <div class="card">
                                            <div class="icn">
                                                <i class="bi bi-envelope-fill"></i>
                                            </div>
                                            <div class="info">
                                                <span>
                                                    <?= get_field('email_address');?>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="https://maps.app.goo.gl/JWta7aDZHLd4Mc6n9" target="_blank">
                                        <div class="card">
                                            <div class="icn">
                                                <i class="bi bi-geo-alt-fill"></i>
                                            </div>
                                            <div class="info">
                                                <span><?= get_field('address');?></span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 ">
                            <div class="contact-form">
                                <h3><?= get_field('heading');?></h3>
                                <?= get_field('form_shortcode');?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-lg-12">
                        <div class="map-box">
                            <iframe
                                src="<?= get_field('map_link'); ?>"
                                style="border:0;" allowfullscreen loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    
                </div>
            </section>

        </main>
<?php get_footer(); ?>