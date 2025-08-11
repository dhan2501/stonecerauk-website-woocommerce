<?php
/*Template Name: Privacy Policy Page */
get_header();
?>
<main class="main-section">
    <section class="extra-pages">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= site_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item active"
                        aria-current="page">Privacy Policy</li>
                </ol>
            </nav>
            <h1 class="heading mb-4">Privacy Policy</h1>

            <?php the_content(); ?>

    </section>
</main>
<?php get_footer(); ?>