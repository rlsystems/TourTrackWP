<?php
$support_title = get_field('support_title');
$support_subtitle = get_field('support_subtitle');
$support_features = get_field('support_features');


?>

<!-- support Title / Grid -->
<section class="feature-grid" id="section-features">
    <div class="feature-grid__content">
        <!-- Title -->
        <div class="feature-grid__content__top">
            <h2 class="feature-grid__content__top__title title-primary gradient-text">
                <?php echo $support_title; ?>
            </h2>
            <h3 class="feature-grid__content__top__subtitle subtext-primary">
                <?php echo $support_subtitle; ?>
            </h3>
        </div>

        <!-- Grid -->
        <div class="feature-grid__content__grid">

            <?php foreach ($support_features as $item) :
                $icon = $item['icon'];
                $title = $item['title'];
                $text = $item['text'];
            ?>
                <!-- Feature -->
                <div class="grid-feature">
                    <div class="grid-feature__icon-area">
                        <?php echo $icon; ?>
                    </div>
                    <div class="grid-feature__title title-quaternary">
                        <?php echo $title; ?>
                    </div>
                    <div class="grid-feature__text">
                        <?php echo $text; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>


    </div>

</section>