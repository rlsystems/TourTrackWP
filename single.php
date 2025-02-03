<?php
wp_enqueue_script('page-guide', get_template_directory_uri() . '/js/page-guide.js', array('jquery'), false, true);
$templateUrl = get_template_directory_uri();
wp_localize_script(
    'page-guide',
    'page_vars',
    array(
        'isBlog' =>  true
    )
);

get_header();

$founder_avatar = get_field('founder_avatar', 'options');

$show_secondary_author = get_field('show_secondary_author');
$secondary_author = get_field('secondary_author');
$secondary_author_image = get_field('secondary_author_image');
$secondary_author_only = get_field('secondary_author_only');





$blog_link = get_field('blog_link', 'options');

$image = get_the_post_thumbnail(the_post(), 'landscape-medium');
$tags = get_the_tags();
$categories = get_the_category();



?>

<main class="page-guide">

    <section class="guide guide--blog" id="top">
        <div class="guide__content">

            <!-- Content -->
            <div class="guide__content__main">
                <!-- Heading -->
                <div class="guide__content__main__links">
                    <a href="<?php echo $blog_link ?>" class="alternate-button">Return to Blog</a>
                </div>
                <h1>
                    <?php echo get_the_title(); ?>
                </h1>
                <div class="guide__content__main__authors">
                    <?php if (!$show_secondary_author) : ?>
                        <div class="bio-avatar">
                            <img src="<?php echo esc_url($founder_avatar['url']); ?>" alt="<?php echo $avatar['alt']; ?>" class="bio-avatar__image">
                            <div class="bio-avatar__title-group">
                                <div class="bio-avatar__title-group__title">
                                    Ryan Lewis
                                </div>
                                <div class="bio-avatar__title-group__position">
                                    <?php echo get_the_date(); ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="bio-avatar <?php echo $secondary_author_only ? "" : "bio-avatar--double" ?>">
                            <div class="bio-avatar__image-group">
                                <?php if (!$secondary_author_only) : ?>
                                    <img src="<?php echo esc_url($founder_avatar['url']); ?>" alt="<?php echo $avatar['alt']; ?>" class="bio-avatar__image">
                                <?php endif; ?>
                                <img src="<?php echo esc_url($secondary_author_image['url']); ?>" alt="<?php echo $secondary_author_image['alt']; ?>" class="bio-avatar__image">
                            </div>

                            <div class="bio-avatar__title-group">
                                <div class="bio-avatar__title-group__title">
                                    <?php echo $secondary_author_only ? $secondary_author : "Ryan Lewis, " . $secondary_author ?>
                                </div>
                                <div class="bio-avatar__title-group__position">
                                    <?php echo get_the_date(); ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>


                <!-- Content -->
                <?php $query = get_post(get_the_ID());
                $content = apply_filters('the_content', $query->post_content);
                echo generateIndex($content)['html']; ?>


                <!-- Comments -->
                <div class="guide__content__main__comments">
                    <?php
                    // If comments are open or we have at least one comment, load up the comment template.
                    if (comments_open() || get_comments_number()) :
                        comments_template();
                    endif;
                    ?>
                </div>

            </div>

            <!-- Right Nav -->
            <aside class="guide__content__sidenav">
                <?php echo generateIndex($content)['index']; ?>
            </aside>

            <!-- Mobile -->
            <button class="mobile-page-nav-button" id="guideButton">
                <svg>
                    <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-book"></use>
                </svg>
            </button>

        </div>

    </section>

    <section class="guide-notice">
        <div class="guide-notice__content">
            <div class="notice">
                <div class="notice__text">
                    <div class="notice__text__title">
                        Need an ASP.NET Boilerplate to build your next MVP?
                    </div>
                    <div class="notice__text__sub">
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


<div class="blog-mobile-menu">
    <button class="mobile-close-button icon-button ">
        <svg>
            <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-x"></use>
        </svg>
    </button>
    <?php echo generateIndex($content)['index']; ?>
</div>







<!-- #site-wrapper end-->
<?php get_footer() ?>