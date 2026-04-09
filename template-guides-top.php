<?php
/*Template Name: Guides Top*/
get_header();
$title = get_field('title');
$subtitle = get_field('subtitle');
$current_version = get_field('current_version', 'options');
$changelog_link = get_field('changelog_link', 'options');
$docs = get_field('docs', 'options');
?>


<main class="page-guides-top">

    <section class="feature-grid initial-section">
        <div class="feature-grid__content">

            <!-- Title -->
            <div class="feature-grid__content__top" style="margin-top: 0;">
                <div class="feature-grid__content__top__title-group">
                    <h1 class="title-primary gradient-text">
                        <?php echo $title; ?>
                    </h1>
                    <p class="subtext-primary">
                        <?php echo removePtags($subtitle); ?>
                    </p>
                </div>
            </div>

            <!-- Main -->
            <div class="guides-top-grid">
                <?php if ($docs) : ?>
                    <?php foreach ($docs as $group) : ?>
                        <div class="feature-card guide-card">
                            <div class="guide-card__title-group">
                                <div class="guide-card__title-group__title">
                                    <?php echo $group['category'] ?>
                                </div>
                                <div class="guide-card__title-group__text">
                                    <?php echo $group['category_text'] ?>
                                </div>
                                <?php if ($group['category_icon']) : ?>
                                    <div class="guide-card__title-group__icon">
                                        <div class="guide-card__title-group__icon__box">
                                            <img src="<?php echo $group['category_icon']['url'] ?>" alt="<?php echo $group['category_icon']['alt']; ?>">

                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <ul class="guide-card__list">
                                <?php foreach ($group['guides'] as $g) :
                                    $nav_display_name = get_field('nav_display_name', $g) == null ? get_the_title($g) : get_field('nav_display_name', $g); ?>
                                    <li>
                                        <a href="<?php echo get_permalink($g) ?>">
                                            <svg>
                                                <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-file-text2"></use>
                                            </svg>
                                            <?php echo $nav_display_name ?>
                                            <?php if (get_field('is_new', $g)) : ?>
                                                <span class="new-badge">New</span>
                                            <?php endif; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div class="coming-soon" style="margin-bottom: 20rem;">Coming Soon</div>

                <?php endif; ?>
            </div>
        </div>
    </section>

</main>




<?php get_footer(); ?>