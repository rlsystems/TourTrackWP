<?php

$title_text = get_field('title_text');
$sub_title_text = get_field('sub_title_text');
$hero_screen = get_field('hero_screen');
$hero_screen_initial = $hero_screen[0];


$ksp_title_text = get_field('ksp_title_text');
$ksp_sub_title_text = get_field('ksp_sub_title_text');
$ksps = get_field('ksps');


// $pricing_page_link = get_field('pricing_page_link', 'options');
// $video_link = get_field('video_link', 'options');
// $documentation_link = get_field('documentation_link', 'options');
// $changelog_link = get_field('changelog_link', 'options');
// $current_version = get_field('current_version', 'options');

?>

<!-- Hero Section -->
<section class="home-hero">

    <div class="home-hero__content">

        <!-- Wrapper -->
        <div class="home-hero__content__copy">

            <!-- Title -->
            <h1 class="title-hero">
                <?php echo $title_text; ?>
            </h1>

            <!-- Subtitle -->
            <h2 class="subtext-tertiary">
                <?php echo removePtags($sub_title_text); ?>
            </h2>

            <!-- Cta -->
            <div class="home-hero__content__copy__cta">
                <button class="button demo-modal-button">
                    Watch 2-Minute Overview
                </button>
            </div>
        </div>

        <!-- Image Slider -->
        <div class="home-hero__content__screen">
            <div class="home-hero__content__screen__frame glass-frame">
                <img src="<?php echo $hero_screen_initial['url'] ?>" alt="<?php echo $hero_screen_initial['alt'] ?>">
            </div>
        </div>
    </div>

</section>

<section class="feature-grid">
    <div class="feature-grid__content">
        <div class="feature-grid__content__top">

            <div class="feature-grid__content__top__title-group">

                <h2 class="title-primary gradient-text">
                    <?php echo $ksp_title_text; ?>
                </h2>

                <p class="subtext-primary">
                    <?php echo removePtags($ksp_sub_title_text); ?>
                </p>
            </div>
        </div>


        <div class="feature-grid__content__main">
            <?php foreach ($ksps as $item) :
                $icon = $item['icon'];
                $title = $item['title'];
                $text = $item['text'];

            ?>
                <!-- Feature -->
                <div class="feature-card">
                    <div class="feature-card__icon">
                        <?php echo $icon; ?>
                    </div>
                    <div class="feature-card__title title-quaternary">
                        <?php echo $title; ?>
                    </div>
                    <div class="feature-card__text">
                        <?php echo $text; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

</section>