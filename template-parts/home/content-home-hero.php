<?php

$title_text = get_field('title_text');
$sub_title_text = get_field('sub_title_text');
$hero_screen = get_field('hero_screen');
$hero_screen_initial = $hero_screen[0];
$ksp_title_text = get_field('ksp_title_text');
$ksp_sub_title_text = get_field('ksp_sub_title_text');
$ksps = get_field('ksps');

?>

<!-- Hero Section -->
<section class="home-hero initial-section" section-id="top">
    <div class="home-hero__content">

        <!-- Copy -->
        <div class="home-hero__content__copy">
            <h1 class="title-hero gradient-text">
                <?php echo $title_text; ?>
            </h1>
            <h2 class="subtext-primary">
                <?php echo removePtags($sub_title_text); ?>
            </h2>
            <div class="home-hero__content__copy__cta" style="display: none;">
                <button class="button demo-modal-button">
                    Watch 2-Minute Overview
                </button>
            </div>
        </div>

        <!-- Image Slider -->
        <div class="home-hero__content__screen" style="margin-top: 6rem;">
            <div class="home-hero__content__screen__frame glass-frame">
                <img src="<?php echo $hero_screen_initial['url'] ?>" alt="<?php echo $hero_screen_initial['alt'] ?>">
            </div>
        </div>
    </div>

</section>


<!-- KSP -->
<section class="feature-grid" section-id="ksp">
    <div class="feature-grid__content">

        <!-- Title -->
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

        <!-- KSP Items -->
        <div class="feature-grid__content__main">
            <?php foreach ($ksps as $item) :
                $icon = $item['icon'];
                $title = $item['title'];
                $text = $item['text'];
            ?>
                <div class="feature-card ksp-card">
                    <div class="ksp-card__icon">
                        <?php echo $icon; ?>
                    </div>
                    <h3 class="ksp-card__title title-tertiary">
                        <?php echo $title; ?>
                    </h3>
                    <div class="ksp-card__text">
                        <?php echo $text; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>