<?php
$alternating_title = get_field('alternating_title');
$alternating_subtitle = get_field('alternating_subtitle');

$alternating_items = get_field('alternating_items');
?>


<!-- Row Features -->
<section class="feature-alternating">
    <div class="feature-alternating__content">

        <!-- Title -->
        <div class="feature-alternating__content__top">

            <div class="feature-alternating__content__top__title-group">
                <h2 class="title-primary gradient-text">
                    <?php echo $alternating_title; ?>
                </h2>
                <div class="subtext-primary">
                    <?php echo $alternating_subtitle; ?>
                </div>

            </div>

        </div>

        <!-- alternating -->
        <div class="feature-alternating__content__main">

            <?php foreach ($alternating_items as $item) :
                $icon = $item['icon'];
                $title = $item['title'];
                $text = $item['text'];
                $points = $item['points'];
                $image = $item['image'];
                $accent_image = $item['accent_image'];
                $x_position = $item['x_position'];
                $y_position = $item['y_position'];
                $scale = $item['scale'] ? $item['scale'] : 90;

            ?>
                <!-- Row Feature -->
                <div class="alternating-item">

                    <div class="alternating-item__content">

                        <h2 class="alternating-item__content__title title-tertiary">
                            <?php echo $title; ?>
                        </h2>
                        <div class="alternating-item__content__text">
                            <?php echo $text; ?>
                        </div>
                        <?php if ($points) : ?>
                            <ul class="alternating-item__content__points">

                                <?php foreach ($points as $item) : ?>
                                    <li class="alternating-item__content__points__point">

                                        <svg>
                                            <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-circle-check"></use>
                                        </svg>
                                        <span>
                                            <?php echo $item['text']; ?>
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                    </div>

                    <div class="alternating-item__image-area">
                        <div class="alternating-item__image-area__wrapper">
                            <img class="alternating-item__image-area__wrapper__main-image" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                            <img class="alternating-item__image-area__wrapper__accent-image" style="bottom: <?php echo $y_position; ?>%; left: <?php echo $x_position; ?>%; width: <?php echo $scale; ?>%;" src="<?php echo $accent_image['url']; ?>" alt="<?php echo $accent_image['alt']; ?>">
                        </div>

                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>