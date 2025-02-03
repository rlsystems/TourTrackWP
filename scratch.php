<?php
wp_enqueue_script('page-toc', get_template_directory_uri() . '/js/page-toc.js', array('jquery'), false, true);

get_header();

$avatar = get_field('founder_avatar', 'options');
$blog_link = get_field('blog_link', 'options');

$image = get_the_post_thumbnail(the_post(), 'landscape-medium');
$tags = get_the_tags();
$categories = get_the_category();


$query = get_post(get_the_ID());
$content = apply_filters('the_content', $query->post_content);
$toc = generateIndex($content)['index'];

?>


<main class="page-blog-single">

    <section class="blog-single-hero">
        <div class="blog-single-hero__content">
            <div class="blog-single-hero__content__return">
                <a href="<?php echo $blog_link ?>" class="alternate-button">Return to Blog</a>

            </div>
            <div class="blog-single-hero__content__date">
                <?php echo get_the_date(); ?>
            </div>

            <h1 class="blog-single-hero__content__title">
                <?php echo get_the_title(); ?>
            </h1>
            <div class="blog-single-hero__content__image-area">
                <?php echo $image ?>
            </div>


            <div class="blog-single-hero__content__toc">
                <div class="blog-single-hero__content__toc__header">
                    Jump to Section
                </div>
                <?php echo $toc; ?>
            </div>
        </div>



    </section>

    <section class="blog-single-main">
        <div class="blog-single-main__content">
            <div class="blog-single-main__content__text">
                <?php $query = get_post(get_the_ID());
                $content = apply_filters('the_content', $query->post_content);
                echo generateIndex($content)['html']; ?>
            </div>


            <div class="blog-single-main__content__author">
                <div class="bio-avatar">
                    <img src="<?php echo esc_url($avatar['url']); ?>" alt="<?php echo $avatar['alt']; ?>" class="bio-avatar__image">
                    <div class="bio-avatar__title-group">
                        <div class="bio-avatar__title-group__title">
                            Ryan Lewis
                        </div>
                        <div class="bio-avatar__title-group__position">
                            Creator & Director
                        </div>
                    </div>
                </div>
            </div>

            <div class="blog-single-main__content__comments">
                <?php
                // If comments are open or we have at least one comment, load up the comment template.
                if (comments_open() || get_comments_number()) :
                    comments_template();
                endif;
                ?>
            </div>

        </div>
        <div class="blog-single-main__notice">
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