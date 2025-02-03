<?php

$pricing_items = get_field('pricing_items');
$contact_page_link = get_field('contact_page_link', 'options');

?>


<section class="pricing-menu">
    <div class="pricing-menu__content">
        <?php
        $count = 1;
        foreach ($pricing_items as $item) :
            $title = $item['title'];
            $full_price = $item['full_price'];
            $deal_price = $item['deal_price'];
            $checklist = $item['checklist'];
            $release_date = $item['release_date'];
            $currency = $item['currency'];
        ?>
            <div class="card-pricing">
                <?php if ($count == 1) : ?>
                    <div class="card-pricing__product">
                        Full Stack
                    </div>
                <?php endif; ?>
                <div class="card-pricing__content">
                    <h2 class="card-pricing__content__title">
                        <?php echo $title ?>
                    </h2>
                    <div class="card-pricing__content__price-group">
                        <?php if ($full_price != "") : ?>
                            <div class="card-pricing__content__price-group__amount-full">
                                <?php echo $full_price ?>
                            </div>
                        <?php endif; ?>

                        <div class="card-pricing__content__price-group__amount ">
                            <?php echo $deal_price ?>
                        </div>
                        <?php if ($currency != "") : ?>
                            <div class="card-pricing__content__price-group__currency">
                                <?php echo $currency ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-pricing__content__badge-area">

                    </div>
                    <div class="card-pricing__content__inclusions">
                        <ul>
                            <?php foreach ($checklist as $checklist_item) : ?>
                                <li>
                                    <div>
                                        <svg>
                                            <use xlink:href="<?php echo bloginfo('template_url') ?>/css/sprite.svg#icon-check"></use>
                                        </svg>
                                    </div>

                                    <?php echo $checklist_item['item']; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>


                <div class="card-pricing__cta">
                    <?php if ($release_date == null) : ?>

                        <a href="<?php echo $contact_page_link ?>" class="button button--full">
                            Inquire
                        </a>

                    <?php else : ?>
                        <span> Estimated release date: <strong><?php echo $release_date ?></strong> </span>
                    <?php endif; ?>
                </div>

            </div>
        <?php $count++;
        endforeach; ?>
    </div>
</section>