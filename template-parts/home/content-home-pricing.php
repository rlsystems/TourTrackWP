<?php
$pricing_title = get_field('pricing_title');
$pricing_subtitle = get_field('pricing_subtitle');

$pricing = get_field('pricing');

$contact_page_link = get_field('contact_page_link', 'options');

?>

<section class="feature-grid" section-id="pricing">
    <div class="feature-grid__content">

        <!-- Title -->
        <div class="feature-grid__content__top feature-grid__content__top--divider">
            <div class="feature-grid__content__top__title-group">
                <h2 class="title-primary gradient-text">
                    <?php echo $pricing_title; ?>
                </h2>
                <p class="subtext-primary">
                    <?php echo removePtags($pricing_subtitle); ?>
                </p>
            </div>
        </div>

        <!-- Price Cards -->
        <div class="feature-grid__content__main feature-grid__content__main--pricing-grid">
            <?php foreach ($pricing as $pricing_item) :
                $pricing_name = $pricing_item['pricing_name'];
                $pricing_amount = $pricing_item['pricing_amount'];
                $pricing_checklist = $pricing_item['pricing_checklist'];
            ?>
                <div class="feature-card pricing-card">
                    <div class="pricing-card__title-group">
                        <div class="pricing-card__title-group__amount">
                            <div class="pricing-card__title-group__amount__number">
                                $<?php echo $pricing_amount; ?>
                            </div>
                            <div class="pricing-card__title-group__amount__rate">
                                / Month
                            </div>
                        </div>
                        <div class="pricing-card__title-group__subtitle">
                            <?php echo $pricing_name; ?>
                        </div>
                    </div>
                    <div class="pricing-card__checklist-title">
                        Plan includes the following features:
                    </div>
                    <ul class="pricing-card__checklist">
                        <?php foreach ($pricing_checklist as $pricing_checklist_item) :
                            $item = $pricing_checklist_item['item'];
                        ?>
                            <li class="pricing-card__checklist__item">
                                <svg>
                                    <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-circle-check"></use>
                                </svg>
                                <span>
                                    <?php echo $item; ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="pricing-card__cta">
                        <a class="button" href="<?php echo $contact_page_link; ?>">Start 60-Day Free Trial</a>
                    </div>
                </div>

            <?php endforeach; ?>
            <!-- Annual -->
            <div class="split-feature">
                <div class="feature-card pricing-card">
                    <div class="pricing-card__title-group pricing-card__title-group--annual">
                        <div class="pricing-card__title-group__amount">
                            <div class="pricing-card__title-group__amount__rate">
                                Annual Plan Option
                            </div>
                            <div class="pricing-card__title-group__amount__number">
                                Save 10%
                            </div>
                        </div>
                        <div class="pricing-card__title-group__subtitle">
                            Annual billing cycle, at $355 per month.
                        </div>
                    </div>
                    <div class="pricing-card__cta">
                        <a class="button" href="<?php echo $contact_page_link; ?>">Start 60-Day Free Trial</a>
                    </div>
                </div>
                <div class="split-feature__snippet">
                    <div class="title-tertiary">Start with 60 days, decide anytime</div>
                    <div>
                        Try TourTrack free for 60 days. No credit card required. If you decide to continue, you can choose between our monthly or annual plans. Cancel anytime.
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>