<?php
/*Template Name: Sent Message*/

get_header();
$contact_page_link = get_field('contact_page_link', 'options');


?>


<main class="confirmation-page">

    <!-- Confirmation -->
    <section class="feature-grid initial-section" section-id="confirmation">
        <div class="feature-grid__content">

            <!-- Title -->
            <div class="feature-grid__content__top" style="margin-top: 0;">
                <div class="feature-grid__content__top__title-group">
                    <h2 class="title-primary gradient-text">
                        Message Sent Successfully

                    </h2>
                    <p class="subtext-primary">
                        We've received your message and will respond shortly.

                    </p>
                </div>
            </div>

            <!-- Main -->
            <div class="feature-grid__content__main feature-grid__content__main--generic">



                <div class="feature-card confirmation-card">
                    <div class="confirmation-card__icon">

                        <svg xmlns="http://www.w3.org/2000/svg" height="24" width="24" viewBox="0 0 24 24">
                            <title>24 n check</title>
                            <g stroke-linecap="square" stroke-miterlimit="10" fill="currentColor" stroke-linejoin="miter" class="nc-icon-wrapper">
                                <path data-cap="butt" fill="none" stroke="currentColor" stroke-width="2" d="M20.7,9.4c0.2,0.8,0.3,1.7,0.3,2.6 c0,5.5-4.5,10-10,10S1,17.5,1,12S5.5,2,11,2c1.9,0,3.7,0.5,5.3,1.5" stroke-linecap="butt"></path>
                                <polyline data-color="color-2" fill="none" stroke="currentColor" stroke-width="2" points=" 7,10 11,14 22,3 "></polyline>
                            </g>
                        </svg>
                    </div>
                    <div class="confirmation-card__title title-primary">
                        Thank You! Your Message Has Been Received
                    </div>
                    <div class="confirmation-card__subtext subtext-tertiary">
                        We’ve successfully received your message. A cruise industry expert will be in touch with you within 24 business hours to schedule a time that works best for you.
                    </div>

                </div>

                <a class="button" href="<?php echo $contact_page_link; ?>">Return to Home Page</a>

            </div>
        </div>
    </section>

</main>



<?php get_footer(); ?>