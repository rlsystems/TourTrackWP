<?php
/*Template Name: Contact*/


get_header();


?>


<?php
$title = get_field('title');
$subtitle = get_field('subtitle');
$contact_form_id = get_field('form_id');

?>

<main class="page-contact">

    <section class="contact-hero">
        <div class="contact-hero__content">
            <h1 class="contact-hero__content__title title-secondary"><?php echo $title; ?></h1>
            <div class="contact-hero__content__subtitle subtext-secondary"><?php echo removePtags($subtitle); ?></div>
        </div>
    </section>

    <section class="contact-form">
        <div class="contact-form__content">
            <?php
            if (is_plugin_active('wpforms/wpforms.php')) {
                wpforms_display($contact_form_id);
            } else {
                echo 'Forms Plugin Missing';
            }

            ?>

            <div class="contact-form__content__fine-print">
                Your information is kept strictly confidential and will not be shared with third parties.
            </div>
        </div>
    </section>


</main>



<?php get_footer(); ?>