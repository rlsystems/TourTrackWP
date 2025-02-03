<?php
/*Template Name: Blog*/
get_header();

$title = get_field('title');
$subtitle = get_field('subtitle');
$featured_article = get_field('featured_article');
$documentation_image = get_field('documentation_image');
$documentation_link = get_field('documentation_link', 'options');

$articles = get_posts(array(
    'numberposts' => -1, // Retrieve all posts
    'post__not_in' => array($featured_article->ID), // Exclude the featured article
    'meta_key' => 'priority', // The name of your ACF field
    'orderby' => 'meta_value_num', // Order by numeric custom field
    'order' => 'DESC' // Descending order, so higher numbers appear first
));
?>


<main>

    <!-- Top -->
    <section class="header-section">
        <div class="header-section__content">
            <h1 class="header-section__content__title"><?php echo $title; ?></h1>
            <h3 class="header-section__content__subtitle"><?php echo removePtags($subtitle); ?></h2>
        </div>
    </section>

    <!-- Mail -->
    <section class="blog-main">
        <div class="blog-main__content">
            <div class="blog-main__content__featured">

                <!-- Blog Item -->
                <a class="blog-item-featured" href="<?php echo get_permalink($featured_article) ?>">
                    <div class="blog-item-featured__image-area">
                        <?php echo get_the_post_thumbnail($featured_article->ID, 'landscape-small'); ?>
                    </div>
                    <div class="blog-item-featured__text-area">
                        <div class="blog-item-featured__text-area__title">
                            <?php echo get_the_title($featured_article); ?>
                        </div>
                        <div class="blog-item-featured__text-area__snippet">
                            <?php echo get_the_excerpt($featured_article); ?>
                        </div>
                        <div class="blog-item-featured__text-area__cta">
                            Read Article
                            <svg>
                                <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-triangle-sm-right"></use>
                            </svg>
                        </div>
                    </div>
                </a>
                <!-- Blog Item -->

            </div>

            <div class="blog-main__content__grid">
                <?php
                $count = 0;
                foreach ($articles as $a) :
                    $title = get_the_title($a);
                    $snippet = get_the_excerpt($a);
                    $categories = get_the_category($a);
                    $tags = get_the_tags($a);
                    $image = get_the_post_thumbnail($a->ID, 'landscape-small');
                ?>
                    <!-- Blog Item -->
                    <a class="blog-item" href="<?php echo get_permalink($a) ?>">
                        <div class="blog-item__image-area">
                            <?php echo $image; ?>
                        </div>
                        <div class="blog-item__text-area">
                            <div class="blog-item__text-area__title">
                                <?php echo $title; ?>
                            </div>
                            <div class="blog-item__text-area__snippet">
                                <?php echo $snippet; ?>
                            </div>
                        </div>
                    </a>
                    <?php if ($count == 3) : ?>
                        <a class="guide-double" href="<?php echo $documentation_link ?>">
                            <img src="<?php echo esc_url($documentation_image['url']); ?>" alt="<?php echo $documentation_image['alt']; ?>">

                        </a>
                    <?php endif; ?>
                    <!-- Blog Item -->

                <?php $count++;
                endforeach; ?>
            </div>

            <div class="blog-main__content__notice">
                <div class="blog-main__content__notice__text">
                    <div class="blog-main__content__notice__text__title">
                        Need an ASP.NET Boilerplate to build your next MVP?
                    </div>
                    <div class="blog-main__content__notice__text__sub">
                        Check out Nano ASP.NET multi-tenant SaaS boilerplate project and save weeks or months of development time.
                    </div>
                </div>
                <a class="button" href="<?php echo get_home_url(); ?>">
                    Learn More
                </a>
            </div>
        </div>
    </section>
</main>


<!-- #site-wrapper end-->
<?php get_footer() ?>