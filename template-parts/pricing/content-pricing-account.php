<?php
$account_page_link = get_field('account_page_link', 'options');
?>


<section class="pricing-account">
    <div class="pricing-account__content">

        <div class="pricing-account__content__text">
            Already have an account? Sign in to access your downloads
        </div>

        <div class="pricing-account__content__cta">
            <a href="<?php echo $account_page_link ?>" class="button button--outline">
                <?php echo (is_user_logged_in()) ? "Account" : "Sign In"; ?>
            </a>
        </div>

    </div>

</section>