<?php
$components_title = get_field('components_title'); // components
$components_subtitle = get_field('components_subtitle');

$components_gallery = get_field('components_gallery');

?>


<!-- Frontend Gallery (slider block) -->
<section class="slider-block">
    <div class="slider-block__content">

        <!-- Top - Title/Nav -->
        <div class="slider-block__content__top">
            <!-- Title -->
            <div class="slider-block__content__top__title-group" style="max-width: 90rem;">
                <h2 class="title-primary gradient-text">
                    <?php echo $components_title; ?>
                </h2>
                <div class="subtext-primary" style="margin-bottom: 3rem;">
                    <?php echo $components_subtitle; ?>
                </div>
                <div class="component-filter">
                    <button class="alternate-button component-filter-button active" group="all">
                        All
                    </button>
                    <button class="alternate-button component-filter-button" group="availability">
                        Availability
                    </button>
                    <button class="alternate-button component-filter-button" group="reservations">
                        Reservations
                    </button>
                    <button class="alternate-button component-filter-button" group="itineraries">
                        Itineraries
                    </button>
                    <button class="alternate-button component-filter-button" group="crm">
                        CRM
                    </button>
                    <button class="alternate-button component-filter-button" group="reports">
                        Reports
                    </button>
                </div>
            </div>

            <!-- Nav Buttons -->
            <div class="slider-block__content__top__nav">
                <div class="swiper-button-prev swiper-button-prev--primary swiper-components-button-prev">
                    <svg>
                        <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-chevron-left"></use>
                    </svg>
                </div>
                <div class="swiper-button-next swiper-button-next--primary swiper-components-button-next">
                    <svg>
                        <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-chevron-right"></use>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Slider Area -->
        <div class="slider-block__content__slider">

            <!-- Swiper -->
            <div class="swiper prevent-select" id="components-gallery-slider">
                <div class="swiper-wrapper">
                    <?php
                    $count = 0;
                    foreach ($components_gallery as $image) :
                    ?>
                        <!-- Image -->
                        <div class="glass-frame swiper-slide component-slide" group="<?php echo $image['caption'] ?>">
                            <img src="<?php echo $image['url'] ?>" alt="<?php echo $image['alt'] ?>">
                            <div class="component-slide__caption">
                                <?php echo $image['title'] ?>
                            </div>
                        </div>

                    <?php
                        $count++;
                    endforeach; ?>
                </div>
            </div>
        </div>

    </div>
</section>