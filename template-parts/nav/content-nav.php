<?php
$documentation_link = get_field('documentation_link', 'options');
$logo_white = get_field('logo_white', 'options');
$contact_page_link = get_field('contact_page_link', 'options');
$demo_page_link = get_field('demo_page_link', 'options');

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
                <a href="<?php echo $demo_page_link; ?>"> <span class="nav-text-desktop">Live Demo</span><span class="nav-text-mobile">Demo</span></a>
                <a href="<?php echo $documentation_link; ?>"> <span class="nav-text-desktop">Documentation</span><span class="nav-text-mobile">Docs</span></a>
            </div>
            <div class="nav-main__content__section">
                <a class="button button--outline" href="<?php echo $contact_page_link; ?>">
                    <span class="nav-text-desktop">Contact</span><span class="nav-text-mobile">Contact</span>
                </a>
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
                <a href="<?php echo $demo_page_link; ?>"> <span class="nav-text-desktop">Live Demo</span><span class="nav-text-mobile">Demo</span></a>
                <a href="<?php echo $documentation_link; ?>"> <span class="nav-text-desktop">Documentation</span><span class="nav-text-mobile">Docs</span></a>
            </div>
            <div class="nav-main__content__section">
                <a class="button button--outline" href="<?php echo $contact_page_link; ?>">
                    <span class="nav-text-desktop">Contact</span><span class="nav-text-mobile">Contact</span>
                </a>
            </div>
        </div>
    </nav>
</header>