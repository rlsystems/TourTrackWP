<?php
$components_title = get_field('components_title'); // components
$components_gallery = get_field('components_gallery');

?>


<!-- Frontend Gallery (slider block) -->
<section class="slider-block">
    <div class="slider-block__content">

        <!-- Top - Title/Nav -->
        <div class="slider-block__content__top">
            <!-- Title -->
            <div class="slider-block__content__top__title" style="max-width: 60rem;">
                <h2 class="title-tertiary" style="margin-bottom: 1rem;">
                    <?php echo $components_title; ?>
                </h2>
                <div class="component-filter" style="margin-bottom: .5rem;">
                    <button class="alternate-button component-filter-button active" group="all">
                        All
                    </button>
                    <button class="alternate-button component-filter-button" group="availability">
                        Availability
                    </button>
                    <button class="alternate-button component-filter-button" group="crm">
                        CRM
                    </button>
                    <button class="alternate-button component-filter-button" group="inventory">
                        Inventory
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
                        <div class="feature-slide component-slide swiper-slide" group="<?php echo $image['caption'] ?>">
                            <div class="feature-slide__top">
                                <img src="<?php echo bloginfo('template_url') ?>/img/browser-dots.png">
                            </div>
                            <img class="feature-slide__image component-slider-slide slide-light" src="<?php echo $image['url'] ?>" alt="<?php echo $image['alt'] ?>">
                            <div class="feature-slide__caption">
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

















