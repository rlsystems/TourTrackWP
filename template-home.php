<?php
/*Template Name: Home*/
wp_enqueue_script('page-home', get_template_directory_uri() . '/js/page-home.js', array('jquery'), false, true);

get_header();

?>


<main class="page-home">

  <!-- Hero -->
  <?php
  get_template_part('template-parts/home/content', 'home-hero');
  ?>

  <!-- Bento -->
  <?php
  get_template_part('template-parts/home/content', 'home-feature-bento');
  ?>

  <!-- Alternating -->
  <?php
  get_template_part('template-parts/home/content', 'home-feature-alternating');
  ?>

  <!-- Support -->
  <?php
  get_template_part('template-parts/home/content', 'home-support');
  ?>

  <!-- Screens -->
  <?php
  get_template_part('template-parts/home/content', 'home-components');
  ?>

  <!-- Pricing-->
  <?php
  get_template_part('template-parts/home/content', 'home-pricing');
  ?>

  <!-- Closer -->
  <?php
  get_template_part('template-parts/home/content', 'home-closer');
  ?>


</main>



<?php get_footer(); ?>