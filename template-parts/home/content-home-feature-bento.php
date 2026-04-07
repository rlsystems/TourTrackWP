<?php
$bento_title = get_field('bento_title');
$bento_subtitle = get_field('bento_subtitle');
$bento_items = get_field('bento_items');
?>

<!-- Row Features -->
<section class="feature-bento">
    <div class="feature-bento__content">

        <!-- Title -->
        <div class="feature-bento__content__top">
            <div class="feature-bento__content__top__title-group">
                <h2 class="title-primary gradient-text">
                    <?php echo $bento_title; ?>
                </h2>
                <div class="subtext-primary">
                    <?php echo $bento_subtitle; ?>
                </div>
            </div>
        </div>

        <!-- bento -->
        <div class="feature-bento__content__main">
            <div class="bento">

                <?php if ($bento_items) : ?>

                    <?php
                    $first_two  = array_slice($bento_items, 0, 2);
                    $last_three = array_slice($bento_items, 2, 3);
                    ?>

                    <!-- Row 1: 50/50 -->
                    <div class="bento__row bento__row--half">
                        <?php foreach ($first_two as $item) :
                            $title = $item['title'];
                            $text  = $item['text'];
                            $image = $item['image'];
                            $accent_image = $item['accent_image'];
                            $x_position = $item['x_position'];
                            $y_position = $item['y_position'];
                            $scale = $item['scale'] ? $item['scale'] : 90;

                        ?>
                            <div class="bento__col feature-card feature-card--highlight">
                                <?php if ($image) : ?>
                                    <div class="bento__col__image-area">
                                        <img class="bento__col__image-area__main-image" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                                        <img class="bento__col__image-area__accent-image" style="bottom: <?php echo $y_position; ?>%; left: <?php echo $x_position; ?>%; width: <?php echo $scale; ?>%;" src="<?php echo $accent_image['url']; ?>" alt="<?php echo $accent_image['alt']; ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="bento__col__title-group">
                                    <h2 class="title-quaternary"><?php echo $title; ?></h2>
                                    <div class="subtext-quaternary"><?php echo $text; ?></div>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Row 2: 1/3 1/3 1/3 -->
                    <div class="bento__row bento__row--thirds">
                        <?php foreach ($last_three as $item) :
                            $title = $item['title'];
                            $text  = $item['text'];
                            $image = $item['image'];
                            $accent_image = $item['accent_image'];
                            $x_position = $item['x_position'];
                            $y_position = $item['y_position'];
                            $scale = $item['scale'] ? $item['scale'] : 50;

                        ?>
                            <div class="bento__col feature-card feature-card--highlight">
                                <?php if ($image) : ?>
                                    <div class="bento__col__image-area">
                                        <img class="bento__col__image-area__main-image" src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                                        <img class="bento__col__image-area__accent-image" style="bottom: <?php echo $y_position; ?>%; left: <?php echo $x_position; ?>%; width: <?php echo $scale; ?>%;" src="<?php echo $accent_image['url']; ?>" alt="<?php echo $accent_image['alt']; ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="bento__col__title-group">
                                    <h2 class="title-quaternary"><?php echo $title; ?></h2>
                                    <div class="subtext-quaternary"><?php echo $text; ?></div>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>

            </div>
        </div>

    </div>
</section>