<?php
$account_page_link = get_field('account_page_link', 'options');
$pricing_page_link = get_field('pricing_page_link', 'options');
$contact_page_link = get_field('contact_page_link', 'options');
$documentation_link = get_field('documentation_link', 'options');
$blog_link = get_field('blog_link', 'options');
$logo_white = get_field('logo_white', 'options');

?>


<header class="header">


    <!-- STATIC Header -->
    <nav class="nav-static">
        <div class="nav-static__content">
            <div class="nav-static__content__logo">
                <a href="<?php echo get_home_url(); ?>">
                    <img src="<?php echo $logo_white['url'] ?>" alt="Tour Track" />
                </a>
            </div>
            <div class="nav-static__content__right">
                <div class="nav-static__content__right__links">
                    <a href="<?php echo $pricing_page_link; ?>">Pricing & FAQ</a>
                </div>
                <div class="nav-static__content__right__cta">
                    <a class="button button--outline contact-modal-button" href="<?php echo $contact_page_link ?>">
                        Contact
                    </a>
                    <button class="button demo-modal-button">
                        Live Demo
                    </button>
                </div>
                <div class="nav-static__content__right__burger">
                    <button class="burger"></button>
                </div>

            </div>
        </div>
    </nav>

    <!-- FIXED Menu -->
    <nav class="nav-fixed">
        <div class="nav-fixed__content">
            <div class="nav-fixed__content__logo">
                <a href="<?php echo get_home_url(); ?>">
                    <?php
                    $logo_white = get_field('logo_white', 'options');
                    ?>
                    <img src="<?php echo $logo_white['url'] ?>" alt="asp nano" />
                </a>
            </div>
            <div class="nav-fixed__content__right">
                <div class="nav-fixed__content__right__links">
                    <a href="<?php echo $pricing_page_link; ?>">Pricing & FAQ</a>
                </div>
                <div class="nav-fixed__content__right__cta">
                    <a class="button button--outline contact-modal-button" href="<?php echo $documentation_link ?>">
                        Docs
                    </a>
                    <a class="button button--outline contact-modal-button" href="<?php echo $contact_page_link ?>">
                        Contact
                    </a>
                    <button class="button demo-modal-button">
                        Live Demo
                    </button>

                </div>
                <div class="nav-fixed__content__right__burger">
                    <button class="burger"></button>
                </div>
            </div>
        </div>

    </nav>

    <div class="mobile-menu">
        <div class="mobile-menu__content">
            <div class="mobile-menu__content__links">
                <a href="<?php echo $documentation_link; ?>">Docs</a>
                <a href="<?php echo $blog_link; ?>">Blog</a>
                <a href="<?php echo $pricing_page_link; ?>">Pricing & FAQ</a>

                <a href="<?php echo $account_page_link ?>">
                    <?php echo (is_user_logged_in()) ? "Account" : "Sign In"; ?>
                </a>
            </div>
            <div class="mobile-menu__content__cta">
                <a class="button button--outline contact-modal-button" href="<?php echo $contact_page_link ?>">
                    Contact
                </a>
                <?php if ('post' != get_post_type() && !is_page_template('template-blog.php')) : ?>
                    <button class="button demo-modal-button">
                        Live Demo
                    </button>
                <?php endif; ?>
            </div>
        </div>

    </div>



</header>