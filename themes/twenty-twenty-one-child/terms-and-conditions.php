<?php
/*Template Name: terms and Condition Page */
get_header();
?>
<main class="main-section">
    <section class="extra-pages">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= site_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item active"
                        aria-current="page">Terms And Conditions</li>
                </ol>
            </nav>
            <h1 class="heading">Terms And Conditions</h1>

            <?php the_content(); ?>

    </section>
</main>
<?php get_footer(); ?>