<?php
$pricing_title = get_field('pricing_title');
$pricing_subtitle = get_field('pricing_subtitle');
$pricing_amount = get_field('pricing_amount');
$pricing_checklist = get_field('pricing_checklist');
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
            <div class="pricing-card">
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
                        Standard pricing. No hidden fees.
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
                    <button class="button">Start 60-Day Free Trial</button>
                </div>
            </div>

            <!-- Annual -->
            <div class="annual-plan">
                <div class="pricing-card">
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
                        <button class="button">Start 60-Day Free Trial</button>
                    </div>
                </div>
                <div class="annual-plan__snippet">
                    <div class="title-quaternary">Start with 60 days, decide anytime</div>
                    <div class="subtext-quaternary">
                        Try TourTrack free for 60 days. No credit card required. If you decide to continue, you can choose between our monthly or annual plans. Cancel anytime.
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>