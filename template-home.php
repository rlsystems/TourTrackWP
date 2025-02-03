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

  <!-- features grid -->
  <?php
  get_template_part('template-parts/home/content', 'home-features-grid');
  ?>

  <!-- features row-->
  <?php
  get_template_part('template-parts/home/content', 'home-features-rows');
  ?>

  <!-- technology -->
  <?php
  get_template_part('template-parts/home/content', 'home-technology');
  ?>

  <!-- components (screens) -->
  <?php
  get_template_part('template-parts/home/content', 'home-components');
  ?>

  <!-- Support -->
  <?php
  get_template_part('template-parts/home/content', 'home-support');
  ?>

  <!-- Services-->
  <?php
  get_template_part('template-parts/home/content', 'home-services');
  ?>

  <!-- Closer -->
  <?php
  get_template_part('template-parts/shared/content', 'shared-closer');
  ?>


</main>



<?php get_footer(); ?>