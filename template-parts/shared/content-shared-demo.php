<?php
$demo_links = get_field('demo_links', 'options');
$demo_snippet = get_field('demo_snippet', 'options');
$demo_title = get_field('demo_title', 'options');
$demo_notices = get_field('demo_notices', 'options');
$logo_white = get_field('logo_white', 'options');

?>
<div class="demo">
 
    <div class="demo__content">
        <button class="icon-button demo-close-button-top demo-close-button">
            <svg>
                <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-x"></use>
            </svg>
        </button>
        <!-- Brand -->
        <div class="demo__content__brand">
            <img src="<?php echo $logo_white['url'] ?>" alt="Nano ASP.NET SaaS Boilerplate" />
        </div>

        <!-- Demos -->
        <div class="demo__content__grid">
            <?php foreach ($demo_links as $demo) : ?>
                <a class="frameworks-button frameworks-button--demo" href="<?php echo $demo['link'] ?>" target="blank">
                    <img src="<?php echo $demo['logo']['url'] ?>" alt="demo" style="height: 20rem" />
                    <span><?php echo $demo['text'] ?></span>

                </a>
            <?php endforeach; ?>
        </div>

        <!-- Snippet -->
        <div class="demo__content__snippet">
            <?php echo removePtags($demo_snippet); ?>
        </div>

        <!-- Notices -->
        <div class="demo__content__notices">
            <?php foreach ($demo_notices as $notice) : ?>
                <div class="demo-notice">
                    <?php echo $notice['item'] ?>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="demo__content__closer alternate-button demo-close-button" >
            Close
        </button>

    </div>

</div>