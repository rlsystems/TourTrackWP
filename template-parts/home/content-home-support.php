<?php
$support_title = get_field('support_title');
$support_subtitle = get_field('support_subtitle');
$support_features = get_field('support_features');
?>

<!-- Support -->
<section class="feature-grid" section-id="support">
    <div class="feature-grid__content">

        <!-- Title -->
        <div class="feature-grid__content__top feature-grid__content__top--divider">
            <div class="feature-grid__content__top__title-group">
                <h2 class="title-primary gradient-text">
                    <?php echo $support_title; ?>
                </h2>
                <p class="subtext-primary">
                    <?php echo removePtags($support_subtitle); ?>
                </p>
            </div>
        </div>

        <!-- Main -->
        <div class="feature-grid__content__main">
            <?php foreach ($support_features as $item) :
                $icon = $item['icon'];
                $title = $item['title'];
                $text = $item['text'];
            ?>
                <!-- Feature -->
                <div class="feature-card">
                    <div class="feature-card__icon">
                        <?php echo $icon; ?>
                    </div>
                    <h3 class="feature-card__title title-tertiary">
                        <?php echo $title; ?>
                    </h3>
                    <div class="feature-card__text">
                        <?php echo $text; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>