<?php
$docs = get_field('docs', 'options');
$current_category = "";
$currentPost = get_post();
$logo_white = get_field('logo_white', 'options');
?>
<div class="mobile-page-nav-menu">
    <button class="mobile-close-button alternate-button ">
        <svg>
            <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-x"></use>
        </svg>
    </button>
    <div class="mobile-page-nav-menu__brand">
        <img src="<?php echo $logo_white['url'] ?>" alt="Tour Track" />
    </div>
    <?php foreach ($docs as $group) : ?>
        <div class="mobile-page-nav-menu__section">
            <div class="mobile-page-nav-menu__section__title">
                <?php echo $group['category'] ?>
            </div>
            <ul class="mobile-page-nav-menu__section__list">
                <?php foreach ($group['guides'] as $g) :
                    $nav_display_name = get_field('display_name', $g) == null ? get_the_title($g) : get_field('display_name', $g);

                ?>
                    <li class="mobile-page-nav-menu__section__list__item <?php echo $currentPost == $g ? " active" : "" ?>">
                        <a href="<?php echo get_permalink($g) ?>"><?php echo $nav_display_name ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</div>