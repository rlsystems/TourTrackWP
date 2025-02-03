<?php
$features_title = get_field('features_title');
$features_subtitle = get_field('features_subtitle');
$features_grid_items = get_field('features_grid_items');
?>

<!-- Grid Features -->
<section class="feature-grid" id="section-features" name="section-features">
    <div class="feature-grid__content">
        <!-- Title -->
        <div class="feature-grid__content__top">
            <h2 class="feature-grid__content__top__title title-primary gradient-text">
                <?php echo $features_title; ?>
            </h2>
            <div class="feature-grid__content__top__subtitle subtext-primary">
                <?php echo $features_subtitle; ?>
            </div>
        </div>

        <!-- Grid -->
        <div class="feature-grid__content__grid">

            <?php foreach ($features_grid_items as $item) :
                $icon = $item['icon'];
                $title = $item['title'];
                $text = $item['text'];
            ?>
                <!-- Feature -->
                <div class="grid-feature">
                    <div class="grid-feature__icon-area">
                        <?php echo $icon; ?>
                    </div>
                    <h3 class="grid-feature__title title-quaternary">
                        <?php echo $title; ?>
                    </h3>
                    <div class="grid-feature__text">
                        <?php echo $text; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
