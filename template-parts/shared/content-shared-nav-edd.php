<header class="header">

    <div class="nav-edd">
        <nav class="nav-edd__content">
            <div class="nav-edd__content__logo">
                <?php
                $logo_black = get_field('logo_black', 'options');
                $main_account_page = get_field('main_account_page', 'options');
                ?>
                <a href="<?php echo $main_account_page; ?>">
                    <img src="<?php echo $logo_black['url'] ?>" alt="asp nano" />
                </a>
            </div>
            <div class="nav-edd__content__buttons">
                <?php if (is_page_template('template-confirmation.php') || is_page_template('template-invoice.php')) : ?>
                    <a href="<?php echo $main_account_page; ?>">
                        Account
                        <svg>
                            <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-user"></use>
                        </svg>
                    </a>
                <?php endif; ?>
                <a href="<?php echo get_home_url(); ?>" class="return-button">
                    Return to Site
                    <svg>
                        <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-chevron-right"></use>
                    </svg>
                </a>
            </div>
        </nav>
        <?php if (is_page_template('template-checkout.php') || is_page_template('template-confirmation.php')) : ?>
            <!-- Steps -->
            <div class="nav-edd__steps">
                <div class="nav-edd__steps__widget">
                    <!-- Step -->
                    <div class="checkout-step">
                        <div class="checkout-step__circle">
                            1
                        </div>
                        <div class="checkout-step__text">
                            Personal Details
                        </div>
                    </div>
                    <!-- Step -->
                    <div class="checkout-step <?php echo is_page_template('template-confirmation.php') ? '' : ' checkout-step--incomplete' ?>">
                        <div class="checkout-step__circle">
                            2
                        </div>
                        <div class="checkout-step__text">
                            Payment
                        </div>
                    </div>
                    <!-- Step -->
                    <div class="checkout-step <?php echo is_page_template('template-confirmation.php') ? '' : ' checkout-step--incomplete' ?>">
                        <div class="checkout-step__circle">
                            3
                        </div>
                        <div class="checkout-step__text">
                            Complete
                        </div>
                    </div>

                </div>

            </div>
        <?php endif; ?>
    </div>


</header>