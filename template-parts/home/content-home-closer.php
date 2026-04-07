<?php
$closer_title = get_field('closer_title');
$closer_subtitle = get_field('closer_subtitle');


?>
<section class="closer">
    <div class="closer__content">
        <div class="closer__content__top">

            <div class="closer__content__top__title-group">

                <h2 class="title-primary dark-text">
                    <?php echo $closer_title; ?>
                </h2>

                <p class="subtext-primary  dark-text">
                    <?php echo removePtags($closer_subtitle); ?>
                </p>
            </div>
        </div>


        <div class="closer__content__main">
            <button class="button">Request a Live Demo</button>
        </div>

    </div>

</section>