<?php
$features_row_items = get_field('features_row_items');
?>


<!-- Row Features -->
<section class="feature-rows">
    <div class="feature-rows__content">

        <!-- Rows -->
        <div class="feature-rows__content__rows">

            <?php foreach ($features_row_items as $item) :
                $icon = $item['icon'];
                $title = $item['title'];
                $text = $item['text'];
                $points = $item['points'];
                $image = $item['image'];

            ?>
                <!-- Row Feature -->
                <div class="row-feature">

                    <div class="row-feature__content">

                        <h2 class="row-feature__content__title title-tertiary">
                            <?php echo $title; ?>
                        </h2>
                        <div class="row-feature__content__text">
                            <?php echo $text; ?>
                        </div>
                        <?php if ($points) : ?>
                            <ul class="row-feature__content__points">

                                <?php foreach ($points as $item) : ?>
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
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                    </div>

                    <div class="row-feature__image-area">
                        <img src="<?php echo $image['url'] ?>" alt="<?php echo $image['alt']; ?>">
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>