<?php
get_header();

$changelog_link = get_field('changelog_link', 'options');
$image = get_the_post_thumbnail(the_post(), 'landscape-medium');


?>


<main class="page-guide">

    <section class="guide guide--blog mb-xl">
        <div class="guide__content">




            <!-- Content -->
            <div class="guide__content__main">
                <!-- Heading -->
                <div class="guide__content__main__links">
                    <a href="<?php echo $changelog_link ?>" class="alternate-button">View all release notes</a>
                </div>
                <h1>
                    <?php echo get_the_title(); ?>
                </h1>
   

                <?php echo get_the_content() ?>

            </div>



        </div>


    </section>




</main>


<!-- #site-wrapper end-->
<?php get_footer() ?>