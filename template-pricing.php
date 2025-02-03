<?php
/*Template Name: Pricing*/

wp_enqueue_script('page-pricing', get_template_directory_uri() . '/js/page-pricing.js', array('jquery'), false, true);
$templateUrl = get_template_directory_uri();
wp_localize_script(
  'page-pricing',
  'page_vars',
  array(
    'templateUrl' =>  $templateUrl
  )
);

get_header();


?>


<?php
$title = get_field('title');
$subtitle = get_field('subtitle');
$faqs = get_field('faqs');
$pricing_items = get_field('pricing_items');

?>

<main class="page-pricing">

  <!-- Top -->
  <section class="header-section">
    <div class="header-section__content">
      <h1 class="header-section__content__title"><?php echo $title; ?></h1>
      <h3 class="header-section__content__subtitle"><?php echo removePtags($subtitle); ?></h2>
    </div>
  </section>


  <?php
  get_template_part('template-parts/pricing/content', 'pricing-menu');
  ?>


  <?php
  get_template_part('template-parts/pricing/content', 'pricing-faqs');
  ?>






</main>



<?php get_footer(); ?>