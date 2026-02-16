<?php
/*
Template Name: Activities Section
*/
get_header();
?>

<main class="activities-page">

  <section class="page-header">
    <div class="container">
      <h1 class="page-title"><?php the_title(); ?></h1>
    </div>
  </section>

  <section class="page-body">
    <div class="container page-content">
      <?php
      while ( have_posts() ) :
        the_post();
        the_content();
      endwhile;
      ?>
    </div>
  </section>

</main>

<?php get_footer(); ?>
