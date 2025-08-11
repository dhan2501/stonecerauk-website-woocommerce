<?php
/*Template Name: All Categories Page */
get_header();
?>
<main class="main-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <!-- <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active"
                            aria-current="page">Category Name</li>
                    </ol> -->

            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo home_url(); ?>">Home</a>


                    <?php global $post;
                    if ($post->post_parent) { ?>
                        <a href="<?php echo get_permalink($post->post_parent); ?>">
                <li class="breadcrumb-item active"
                    aria-current="page">
                    <?php echo get_the_title($post->post_parent); ?></li>
                </a>
            <?php } ?>
            <li class="breadcrumb-item active" aria-current="page"><a><?php the_title(); ?></a></li>
        </nav>
    </div>
    <section class="category-page">
        <div class="container">
            <div class="page-des mb-4">
                <h1><?php the_title(); ?></h1>
                <p><? //= get_field('page_content') 
                    ?></p>
            </div>
        </div>
        <hr class="divider">
    </section>

    <section class="all-cat">
        <div class="container">
            <div class="row main-row g-4">

                <div class="col-lg-5 card-heigth-big">
                    <div class="row h-100">
                        <div class="col-lg-12">
                            <div class="card">
                                <a href="<?= get_field('url_one'); ?>">
                                    <div class="wrapper">
                                        <div class="img-box">
                                            <img src="<?= get_field('image_one') ?>" loading="lazy" class="img-fluid" alt="">
                                        </div>
                                        <div class="content-box">
                                            <div class="title-box">
                                                <h2><?= get_field('category_name_one') ?></h2>
                                                <div class="icn">
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </div>
                                            </div>
                                            <!-- <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit, aliquam! Minima consequatur assumenda, nobis numquam dolor obcaecati. Dolore, velit laboriosam.</p> -->
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="row g-4">
                        <div class="col-lg-6 card-heigth-square">
                            <div class="card">
                                <a href="<?= get_field('url_two'); ?>">
                                    <div class="wrapper">
                                        <div class="img-box">
                                            <img src="<?= get_field('image_two') ?>" loading="lazy" class="img-fluid" alt="">
                                        </div>
                                        <div class="content-box">
                                            <div class="title-box">
                                                <h2><?= get_field('second_category_name') ?></h2>
                                                <div class="icn">
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </div>
                                            </div>
                                            <!-- <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit, aliquam! Minima consequatur assumenda, nobis numquam dolor obcaecati. Dolore, velit laboriosam.</p> -->
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6 card-heigth-square">
                            <div class="card">
                                <a href="<?= get_field('url_three'); ?>">
                                    <div class="wrapper">
                                        <div class="img-box">
                                            <img src="<?= get_field('image_three') ?>" loading="lazy" class="img-fluid" alt="">
                                        </div>
                                        <div class="content-box">
                                            <div class="title-box">
                                                <h2><?= get_field('third_category_name') ?></h2>
                                                <div class="icn">
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </div>
                                            </div>
                                            <!-- <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit, aliquam! Minima consequatur assumenda, nobis numquam dolor obcaecati. Dolore, velit laboriosam.</p> -->
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6 card-heigth-square">
                            <div class="card">
                                <a href="<?= get_field('url_fourth'); ?>">
                                    <div class="wrapper">

                                        <div class="img-box">
                                            <img src="<?= get_field('fourth_image') ?>" loading="lazy" class="img-fluid" alt="">
                                        </div>
                                        <div class="content-box">
                                            <div class="title-box">
                                                <h2><?= get_field('fourth_category_name') ?></h2>
                                                <div class="icn">
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </div>
                                            </div>
                                            <!-- <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit, aliquam! Minima consequatur assumenda, nobis numquam dolor obcaecati. Dolore, velit laboriosam.</p> -->
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6 card-heigth-square">
                            <div class="card">
                                <a href="<?= get_field('url_eighth'); ?>">
                                    <div class="wrapper">
                                        <div class="img-box">
                                            <img src="<?= get_field('eighth_image') ?>" loading="lazy" class="img-fluid" alt="">
                                        </div>
                                        <div class="content-box">
                                            <div class="title-box">
                                                <h2><?= get_field('bricks_category_name') ?></h2>
                                                <div class="icn">
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </div>
                                            </div>
                                            <!-- <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit, aliquam! Minima consequatur assumenda, nobis numquam dolor obcaecati. Dolore, velit laboriosam.</p> -->
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-12 card-heigth-btm">
                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="card">
                                <a href="<?= get_field('url_fifth'); ?>">
                                    <div class="wrapper">
                                        <div class="img-box">
                                            <img src="<?= get_field('fifth_image') ?>" loading="lazy" class="img-fluid" alt="">
                                        </div>
                                        <div class="content-box">
                                            <div class="title-box">
                                                <h2><?= get_field('fifth_category_name') ?></h2>
                                                <div class="icn">
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </div>
                                            </div>
                                            <!-- <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit, aliquam! Minima consequatur assumenda, nobis numquam dolor obcaecati. Dolore, velit laboriosam.</p> -->
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <a href="<?= get_field('url_sixth'); ?>">
                                    <div class="wrapper">
                                        <div class="img-box">
                                            <img src="<?= get_field('sixth_image') ?>" loading="lazy" class="img-fluid" alt="">
                                        </div>
                                        <div class="content-box">
                                            <div class="title-box">
                                                <h2><?= get_field('sixth_category_name') ?></h2>
                                                <div class="icn">
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </div>
                                            </div>
                                            <!-- <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit, aliquam! Minima consequatur assumenda, nobis numquam dolor obcaecati. Dolore, velit laboriosam.</p> -->
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <a href="<?= get_field('url_seventh'); ?>">
                                    <div class="wrapper">
                                        <div class="img-box">
                                            <img src="<?= get_field('seventh_image') ?>" loading="lazy" class="img-fluid" alt="">
                                        </div>
                                        <div class="content-box">
                                            <div class="title-box">
                                                <h2><?= get_field('seventh_category_name') ?></h2>
                                                <div class="icn">
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </div>
                                            </div>
                                            <!-- <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit, aliquam! Minima consequatur assumenda, nobis numquam dolor obcaecati. Dolore, velit laboriosam.</p> -->
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>