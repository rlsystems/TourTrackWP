<?php

$title = get_field('usecase_title');
$text = get_field('usecase_text');
$image = get_field('usecase_image');

$founder_avatar = get_field('founder_avatar', 'options');
$founder_name = get_field('founder_name', 'options');
$founder_role = get_field('founder_role', 'options');

?>

<section class="home-usecase" id="section-usecase">

    <div class="home-usecase__content">

        <div class="outline-box">
            <h3 class="outline-box__title title-tertiary">
                <?php echo $title; ?>
            </h3>
            <div class="outline-box__text">
                <?php echo $text; ?>
            </div>

            <div class="outline-box__footer">
                <div class="avatar">
                    <img src="<?php echo esc_url($founder_avatar['url']); ?>" alt="<?php echo $founder_avatar['alt']; ?>" class="avatar__image">
                    <div class="avatar__title-group">
                        <div class="avatar__title-group__title">
                            Ryan Lewis
                        </div>
                        <div class="avatar__title-group__position">
                            - Creator and Director
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

</section>