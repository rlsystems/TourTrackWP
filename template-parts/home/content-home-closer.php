<?php
$closer_title = get_field('closer_title');
$closer_subtitle = get_field('closer_subtitle');
$contact_page_link = get_field('contact_page_link', 'options');

?>
<section class="closer">
    <div class="closer__content">
        <div class="closer__content__top">
            <div class="closer__content__top__title-group">
                <h2 class="title-primary dark-text">
                    <?php echo $closer_title; ?>
                </h2>
                <p class="subtext-primary dark-text">
                    <?php echo removePtags($closer_subtitle); ?>
                </p>
            </div>
        </div>
        <div class="closer__content__main">
            <a class="button" href="<?php echo $contact_page_link; ?>">Request a Live Demo</a>
        </div>
    </div>
</section>