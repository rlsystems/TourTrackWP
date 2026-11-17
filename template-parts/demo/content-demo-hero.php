<?php

$hero_text = get_field('hero_text');
$hero_subtext = get_field('hero_subtext');
$hero_image = get_field('hero_image');

$show_search_bar = get_field('show_search_bar');


?>

<!-- Hero Section -->
<section class="demo-hero" section-id="top">
    <div class="demo-hero__bg">
        <img src="<?php echo $hero_image['url'] ?>" alt="<?php echo $hero_image['alt'] ?>">
    </div>

    <div class="demo-hero__content">

        <div class="demo-hero__content__copy">
            <h1>
                <?php echo $hero_text ?>
            </h1>
            <h3>
                <?php echo $hero_subtext ?>
            </h3>
        </div>

        <?php if ($show_search_bar && shortcode_exists('tour_track_search_bar')) :  ?>
            <div class="demo-hero__content__widget">
                <?php echo do_shortcode('[tour_track_search_bar]'); ?>
            </div>
        <?php endif; ?>
    </div>

</section>


<!-- Widget content -->
<section class="demo-main" section-id="main">
    <div class="demo-main__content">

        <div class="demo-main__content__widget">
            <?php the_content(); ?>
        </div>
    </div>
</section>