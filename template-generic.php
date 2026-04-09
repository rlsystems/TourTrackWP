<?php
/*Template Name: Generic*/

get_header();

?>


<?php
$title = get_the_title();

?>

<main class="page-generic">

    <section class="feature-grid initial-section">
        <div class="feature-grid__content">

            <!-- Title -->
            <div class="feature-grid__content__top" style="margin-top: 0;">
                <div class="feature-grid__content__top__title-group">
                    <h1 class="title-primary">
                        <?php echo $title; ?>
                    </h1>
                </div>
            </div>

            <!-- Main -->
            <div class="feature-grid__content__main feature-grid__content__main--generic">
                <div class="generic-content">
                    <?php echo the_content() ?>
                </div>
            </div>
        </div>
    </section>

</main>



<?php get_footer(); ?>