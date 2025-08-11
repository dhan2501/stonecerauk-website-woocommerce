<?php
/*Template Name: Product Catalouges */
get_header();
?>
<main class="main-section">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= site_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active"
                            aria-current="page">Product Catalouges</li>
                    </ol>
                </nav>
            </div>
            <section class="category-page">
                <div class="container">
                    <div class="page-des mb-4">
                        <h1>Product Catalouges</h1>
                    </div>
                </div>
                <hr class="divider">
            </section>
            <section class="product-cat">
                <div class="container">
                    <div class="row">
                    <?php if( have_rows('catalogue') ): ?>
                        <?php while( have_rows('catalogue') ): the_row(); 
                            $catalogue_title = get_sub_field('title');
                            $image = get_sub_field('catalogue_front_image');
                            $catalogue_pdf = get_sub_field('catalogue_pdf');
                        ?>
                        <div class="col-lg-3 col-md-6 col-12">
                            <a href="<?= $catalogue_pdf; ?>" target="_blank">
                                <div class="card">
                                    <img src="<?= $image; ?>" alt="">
                                    <h2 class="title py-2"><?= $catalogue_title; ?></h2>
                                </div>
                            </a>
                        </div>

                        <?php endwhile; ?>
                    <?php endif; ?>
                    </div>
                </div>
            </section>
        </main>

<?php get_footer(); ?>