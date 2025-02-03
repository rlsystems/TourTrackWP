<?php
/*Template Name: Change Log*/
get_header();

$title = get_field('title');
$subtitle = get_field('subtitle');
$entries = get_field('entries');

?>

<main class="page-guides-top">

    <!-- Top -->
    <section class="header-section">
        <div class="header-section__content">
            <h1 class="header-section__content__title"><?php echo $title; ?></h1>
            <h3 class="header-section__content__subtitle"><?php echo $subtitle; ?></h2>
        </div>
    </section>

    <section class="changelog">

        <div class="changelog__content">
            <?php
            $count = 0;
            foreach ($entries as $entry) : ?>
                <div class="changelog-section">
                    <div class="changelog-section__header">
                        <div class="changelog-section__header__date">
                            <?php echo $entry['date']; ?>
                        </div>
                        <div class="changelog-section__header__title-group">
                            <?php if ($entry['link']) : ?>
                                <a href="<?php echo $entry['link']; ?>" class="changelog-section__header__title-group__title">
                                    <div class="changelog-section__header__title-group__title__text">
                                        <?php echo $entry['title']; ?>
                                    </div>
                                    <div class="changelog-section__header__title-group__title__notes">
                                        View Release Notes
                                    </div>
                                </a>
                            <?php else : ?>
                                <div class="changelog-section__header__title-group__title">
                                    <div class="changelog-section__header__title-group__title__text">
                                        <?php echo $entry['title']; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="changelog-section__header__title-group__badge-area">
                                <?php if ($count == 0) : ?>
                                    <span>Current</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>


                    <ul class="changelog-section__list">
                        <?php foreach ($entry['items'] as $item) : ?>
                            <li class="changelog-section__list__item">
                                <div class="changelog-section__list__item__badge-area">
                                    <div class="change-item <?php echo $item['category']; ?>"><?php echo $item['category']; ?></div>
                                </div>
                                <div>
                                    <?php echo $item['text']; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php $count++;
            endforeach; ?>
        </div>

    </section>

</main>



<?php get_footer(); ?>