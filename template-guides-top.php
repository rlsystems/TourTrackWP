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

    <!-- Top -->
    <section class="header-section">
        <div class="header-section__content">
            <h1 class="header-section__content__title"><?php echo $title; ?></h1>
            <h3 class="header-section__content__subtitle"><?php echo $subtitle; ?></h2>
        </div>
    </section>

    <!-- Main -->
    <section class="guides-top-main">

        <div class="guides-top-main__grid">
            <?php if ($docs) : ?>
                <?php foreach ($docs as $group) : ?>
                    <div class="top-category">
                        <div class="top-category__title-group">
                            <div class="top-category__title-group__title">
                                <?php echo $group['category'] ?>
                            </div>
                            <div class="top-category__title-group__text">
                                <?php echo $group['category_text'] ?>
                            </div>
                            <?php if ($group['category_icon']) : ?>
                                <div class="top-category__title-group__icon">
                                    <div class="top-category__title-group__icon__box">
                                        <img src="<?php echo $group['category_icon']['url'] ?>" alt="<?php echo $group['category_icon']['alt']; ?>">

                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <ul class="top-category__list">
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
                Coming Soon
            <?php endif; ?>

        </div>

    </section>

</main>



<?php get_footer(); ?>