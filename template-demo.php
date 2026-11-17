<?php
/*Template Name: Demo*/

get_header();

?>


<main class="page-demo">

  <!-- Hero -->
  <?php
  get_template_part('template-parts/demo/content', 'demo-hero');
  ?>

  <!-- Recap -->
  <?php
  get_template_part('template-parts/demo/content', 'demo-recap');
  ?>


</main>



<?php get_footer(); ?>