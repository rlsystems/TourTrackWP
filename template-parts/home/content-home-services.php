<?php
$services_title = get_field('services_title');
$services_text = get_field('services_text');
$services_image = get_field('services_image');
$points = get_field('services_points');
$link = get_field('development_page_link', 'options');


?>

<!-- Services -->
<section class="feature-rows">
    <div class="feature-rows__content">

        <!-- Rows -->
        <div class="feature-rows__content__rows">

            <!-- Row Feature -->
            <div class="row-feature single">

                <div class="row-feature__content">

                    <h2 class="row-feature__content__title title-tertiary">
                        <?php echo $services_title; ?>
                    </h2>
                    <div class="row-feature__content__text">
                        <?php echo $services_text; ?>
                    </div>
                    <ul class="row-feature__content__points">
                        <?php
                        if ($points) :
                            foreach ($points as $item) : ?>
                                <li class="row-feature__content__points__point">
                                    <div class="check-circle">
                                        <svg>
                                            <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-f-check"></use>
                                        </svg>
                                    </div>
                                    <span>
                                        <?php echo $item['text']; ?>
                                    </span>
                                </li>
                        <?php endforeach;
                        endif; ?>
                    </ul>

                </div>

                <div class="row-feature__image-area">
                    <img src="<?php echo $services_image['url'] ?>" alt="<?php echo $services_image['alt']; ?>">
                </div>

            </div>
        </div>
    </div>
</section>