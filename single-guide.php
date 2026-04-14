<?php
get_header();
wp_enqueue_script('page-guide', get_template_directory_uri() . '/js/page-guide.js', array('jquery'), false, true);
$templateUrl = get_template_directory_uri();
wp_localize_script(
    'page-guide',
    'page_vars',
    array(
        'isBlog' =>  false
    )
);

$docs = get_field('docs', 'options');
$current_category = "";
$currentPost = get_post();
$navigation = get_field('navigation', $currentPost);
$hideRightNav = get_field('hide_right_nav', $currentPost);
$changelog_link = get_field('changelog_link', 'options');
$current_version = get_field('current_version', 'options');
$display_name = get_field('display_name') == null ? get_the_title() : get_field('display_name');


$guideList = [];
foreach ($docs as $group) :
    foreach ($group['guides'] as $guide) :
        $guideList[] = $guide;
    endforeach;
endforeach;
?>


<main class="page-guide">

    <section class="guide" id="top">
        <div class="guide__content">

            <!-- Left Nav -->
            <aside class="guide__content__guidenav">
                <?php foreach ($docs as $group) : ?>
                    <?php if (!$group['hide_header']) : ?>
                        <div class="guide__content__guidenav__divider">
                            <?php echo $group['category'] ?>
                        </div>
                    <?php endif; ?>
                    <ul class="guide__content__guidenav__list">
                        <?php foreach ($group['guides'] as $g) :
                            if ($currentPost == $g) :
                                $current_category = $group['category'];
                            endif;

                            $nav_display_name = get_field('nav_display_name', $g) == null ? get_the_title($g) : get_field('nav_display_name', $g);
                            ?>

                            <li class="<?php echo $currentPost == $g ? " active" : "" ?>">
                                <a href="<?php echo get_permalink($g) ?>"><?php echo $nav_display_name ?></a>
                                <?php if (get_field('is_new', $g)) : ?>
                                    <span class="new-badge">New</span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </aside>

            <!-- Content -->
            <div class="guide__content__main">

                <!-- Main Heading -->
                <div class="guide-heading">
                    <div class="guide-heading__category"> <?php echo $current_category; ?></div>
                    <h1 class="guide-heading__title"> <?php echo $display_name; ?></h1>
                </div>


                <!-- Content -->
                <?php $query = get_post(get_the_ID());
                $content = apply_filters('the_content', $query->post_content);
                echo generateIndex($content)['html']; ?>


                <!-- Prev / Next Buttons -->
                <div class="guide__content__main__bottom">
                    <?php
                    $index = array_search($currentPost, $guideList);
                    $previousGuide = $guideList[$index - 1];
                    $nextGuide = $guideList[$index + 1];
                    ?>
                    <?php if ($previousGuide != null) : ?>
                        <div class="guide__content__main__bottom__previous">
                            <a href="<?php echo get_permalink($previousGuide) ?>">
                                Previous
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if ($nextGuide != null) : ?>
                        <div class="guide__content__main__bottom__next">
                            <a href="<?php echo get_permalink($nextGuide) ?>">
                                Next
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Nav -->
            <aside class="guide__content__sidenav">
                <?php echo generateIndex($content)['index']; ?>

            </aside>

            <!-- Mobile -->
            <button class="alternate-button guide__nav-button" id="guideButton">
                <svg>
                    <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-book"></use>
                </svg>
            </button>

        </div>

    </section>

</main>




<!-- #site-wrapper end-->
<?php get_footer() ?>