<?php
/*Template Name: FAQ's Page */
get_header();
?>
<main class="main-section">
    <section class="faqs">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= site_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item active"
                        aria-current="page">FAQs</li>
                </ol>
            </nav>
            <h1 class="heading"><?= the_field('heading'); ?></h1>

            <?php if (have_rows('faqs_section')) : ?>

                <?php while (have_rows('faqs_section')) : the_row(); ?>
                    <?php $questions = get_sub_field('faqs_question');
                    $answers = get_sub_field('faqs_answers');
                    ?>
                    <div class="box">
                        <div class="question">
                            <?= $questions; ?>
                        </div>
                        <div class="answercont">
                            <div class="answer">
                                <?= $answers; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>

            <?php endif; ?>
        </div>
    </section>
</main>
<script>
    let question = document.querySelectorAll(".question");

    question.forEach(question => {
        question.addEventListener("click", event => {
            const active = document.querySelector(".question.active");
            if (active && active !== question) {
                active.classList.toggle("active");
                active.nextElementSibling.style.maxHeight = 0;
            }
            question.classList.toggle("active");
            const answer = question.nextElementSibling;
            if (question.classList.contains("active")) {
                answer.style.maxHeight = answer.scrollHeight + "px";
            } else {
                answer.style.maxHeight = 0;
            }
        })
    })
</script>
<?php get_footer(); ?>