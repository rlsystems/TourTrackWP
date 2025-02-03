<?php

$titleText = get_field('title_text');
$subTitleText = get_field('sub_title_text');
$hero_screen = get_field('hero_screen');
$ksps = get_field('ksps');


$pricing_page_link = get_field('pricing_page_link', 'options');
$video_link = get_field('video_link', 'options');
$documentation_link = get_field('documentation_link', 'options');
$changelog_link = get_field('changelog_link', 'options');
$current_version = get_field('current_version', 'options');

?>

<!-- Hero Section -->
<section class="home-hero">

    <div class="home-hero__content">

        <!-- Wrapper -->
        <div class="home-hero__content__wrapper">

            <!-- Title -->
            <h1 class="title-primary gradient-text">
                <?php echo $titleText; ?>
            </h1>

            <!-- Subtitle -->
            <h2 class="subtext-tertiary">
                <?php echo removePtags($subTitleText); ?>
            </h2>

            <!-- Cta -->
            <div class="home-hero__content__wrapper__cta">
                <button  class="button button--outline" id="pricing-button">
                    Read More
                </button>
                <button class="button button--outline demo-modal-button">
                    Try Demo
                </button>
            </div>

        </div>

        <!-- Image Slider -->
        <div class="home-hero__content__app">
            <div class="home-hero__content__app__slider swiper" id="hero-slider">
                <div class="swiper-wrapper">
                    <?php
                    $count = 0;
                    foreach ($hero_screen as $screen) : ?>

                        <!-- Image -->
                        <div class="feature-slide feature-slide--hero swiper-slide" group="<?php echo $screen['caption'] ?>">
                            <div class="feature-slide__top">
                                <img src="<?php echo bloginfo('template_url') ?>/img/browser-dots.png">
                            </div>
                            <img class="feature-slide__image home-slider-slide" src="<?php echo $screen['url'] ?>" alt="<?php echo $screen['alt'] ?>">
                        </div>
                    <?php $count++;
                    endforeach; ?>
                </div>
            </div>
        </div>
    </div>

</section>

<div class="home-ksps">
    <div class="home-ksps__content">

        <div class="home-ksps__content__items">
            <?php foreach ($ksps as $item) :
                $icon = $item['icon'];
                $title = $item['title'];
            ?>
                <!-- Feature -->
                <div class="ksp-item">
                    <div class="ksp-item__icon">
                        <?php echo $icon; ?>
                    </div>
                    <div class="ksp-item__title title-quaternary">
                        <?php echo $title; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

</div>

</div>