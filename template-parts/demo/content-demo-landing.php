<?php

$hero_text = get_field('hero_text');
$hero_subtext = get_field('hero_subtext');
$demo_items = get_field('demo_items');
$contact_page_link = get_field('contact_page_link', 'options');

?>


<!-- Alternating -->
<section class="feature-alternating feature-alternating--demo-landing">
    <div class="feature-alternating__content">

        <!-- Title -->
        <div class="feature-alternating__content__top">
            <div class="feature-alternating__content__top__title-group">
                <h2 class="title-primary gradient-text">
                    <?php echo $hero_text; ?>
                </h2>
                <div class="subtext-primary">
                    <?php echo $hero_subtext; ?>
                </div>
            </div>
        </div>

        <!-- Main -->
        <div class="feature-alternating__content__main">
            <?php foreach ($demo_items as $item) :
                $title = $item['title'];
                $text = $item['text'];
                $cta_link = $item['cta_link'];
                $cta_text = $item['cta_text'];
                $image = $item['image'];
                $is_live_demo = $item['is_live_demo'];

            ?>
                <div class="alternating-item">
                    <div class="alternating-item__content">
                        <h3 class="alternating-item__content__title title-secondary">
                            <?php echo $title; ?>
                        </h3>
                        <div class="alternating-item__content__text">
                            <?php echo $text; ?>
                        </div>
                        <div class="alternating-item__content__cta">
                            <?php if ($is_live_demo) : ?>
                                <a class="button " href="http://sample.tourtrack.app" target="_blank" rel="noopener noreferrer">
                                    Explore
                                </a>
                                <a class="button button--outline" href="<?php echo ($contact_page_link) ?>">
                                    Contact Us
                                </a>
                            <?php else : ?>
                                <a class="button " href="<?php echo ($cta_link) ?>">
                                    <?php echo ($cta_text) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="alternating-item__image-area">
                        <div class="alternating-item__image-area__wrapper">
                            <img class="alternating-item__image-area__wrapper__main-image" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>