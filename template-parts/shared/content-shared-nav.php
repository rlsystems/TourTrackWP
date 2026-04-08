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
    <nav class="nav-main">
        <div class="nav-main__content">
            <div class="nav-main__content__section">
                <a href="<?php echo get_home_url(); ?>" class="brand-logo-link">
                    <img src="<?php echo $logo_white['url'] ?>" alt="Tour Track" />
                </a>
            </div>
            <div class="nav-main__content__section nav-main__content__section--links">
                <a href="<?php echo $documentation_link; ?>">Documentation</a>
            </div>
            <div class="nav-main__content__section">
                <button class="button button--outline">
                    Request Demo
                </button>
            </div>
        </div>
    </nav>

    <!-- FIXED Menu -->
    <nav class="nav-main nav-main--fixed">
        <div class="nav-main__content">
            <div class="nav-main__content__section">
                <a href="<?php echo get_home_url(); ?>" class="brand-logo-link">
                    <img src="<?php echo $logo_white['url'] ?>" alt="Tour Track" />
                </a>
            </div>
            <div class="nav-main__content__section nav-main__content__section--links">
                <a href="<?php echo $documentation_link; ?>">Documentation</a>
            </div>
            <div class="nav-main__content__section">
                <button class="button button--outline">
                    Request Demo
                </button>
            </div>
        </div>
    </nav>
</header>