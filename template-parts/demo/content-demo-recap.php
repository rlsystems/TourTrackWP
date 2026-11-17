<?php
$recap_text = get_field('recap_text');
$cta_buttons = get_field('cta_buttons');
?>


<!-- KSP -->
<section class="demo-recap" section-id="recap">
    <div class="demo-recap__content">

        <!-- KSP Items -->
        <div class="demo-recap__content__copy">
            <?php echo $recap_text ?>
        </div>
        <div class="demo-recap__content__cta">
            <?php foreach ($cta_buttons as $cta) : ?>
                <a href="<?php echo $cta['link'] ?>">
                    <button class="button button--inverse"><?php echo $cta['label'] ?></button>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>