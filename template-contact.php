<?php
/*Template Name: Contact*/
get_header();
?>


<?php
$title = get_field('title');
$subtitle = get_field('subtitle');
$contact_form_id = get_field('form_id');
$info_title = get_field('info_title');
$info_list = get_field('info_list');

?>

<main class="page-contact">

    <section class="feature-grid initial-section" section-id="contact">
        <div class="feature-grid__content">

            <!-- Title -->
            <div class="feature-grid__content__top" style="margin-top: 0;">
                <div class="feature-grid__content__top__title-group">
                    <h2 class="title-primary gradient-text">
                        <?php echo $title; ?>
                    </h2>
                    <p class="subtext-primary">
                        <?php echo removePtags($subtitle); ?>
                    </p>
                </div>
            </div>

            <!-- Main -->
            <div class="feature-grid__content__main feature-grid__content__main--contact-grid">
                <div class="split-feature">
                    <div class="feature-card contact-card">
                        <div class="contact-card__title">
                            <div class="title-secondary gradient-text"><?php echo $info_title; ?></div>
                        </div>
                        <ul class="contact-card__list">
                            <?php foreach ($info_list as $item) : ?>
                                <li class="contact-card__list__item">
                                    <div class="contact-card__list__item__icon">
                                        <?php echo $item['icon']; ?>

                                    </div>
                                    <div class="contact-card__list__item__text">
                                        <div class="title-tertiary"><?php echo $item['text']; ?></div>
                                        <div><?php echo $item['snippet']; ?></div>

                                    </div>

                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="split-feature__snippet">
                        <div class="title-tertiary">Joining Leading Small-Ship Operators Worldwide</div>
                        <div>
                            Try TourTrack free for 60 days. No credit card required. If you decide to continue, you can choose between our monthly or annual plans. Cancel anytime.
                        </div>
                    </div>
                </div>


                <div class="feature-card form-card">
                    <div class="title-secondary">Sent Us A Message</div>
                    <?php
                    if (is_plugin_active('wpforms/wpforms.php')) {
                        wpforms_display($contact_form_id);
                    } else {
                        echo 'Forms Plugin Missing';
                    }

                    ?>
                </div>
            </div>
        </div>
    </section>


</main>



<?php get_footer(); ?>