<?php
$title = get_field('closer_title');
$subtitle = get_field('closer_subtitle');
$contact_page_link = get_field('contact_page_link', 'options');
$pricing_page_link = get_field('pricing_page_link', 'options');

?>

<section class="closer">

    <div class="closer__content">

        <div class="closer__content__wrapper">
            <h2 class="closer__content__wrapper__title title-tertiary">
                <?php echo $title; ?>
            </h2>
            <h3 class="closer__content__wrapper__subtitle subtext-quaternary">
                <?php echo str_replace(['<p>', '</p>'], '', $subtitle); ?>
            </h3>
            <div class="closer__content__wrapper__cta">
                <a class="button contact-modal-button" style="color: white" href="<?php echo $pricing_page_link; ?>">
                    View Pricing
                </a>
                <a class="button button--outline contact-modal-button" href="<?php echo $contact_page_link ?>">
                    Contact
                </a>

            </div>
        </div>


    </div>

</section>