<?php
/*Template Name: Generic*/

get_header();

?>


<?php
$title = get_the_title();
//$data = tour_track_get_data();
//console_log($data);
?>

<main class="page-generic">

    <section class="generic-hero">
        <h1 class="generic-hero__content">
            <div class="generic-hero__content__title"><?php echo $title; ?></div>
        </h1>
    </section>



    <section class="generic-main">
        <div class="generic-main__content">
            <?php echo the_content() ?>

        </div>

    </section>



</main>



<?php get_footer(); ?>