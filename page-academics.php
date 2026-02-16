<?php
/*
Template Name: Academics Page
*/
get_header();
?>
<main class="academics-page">

  <!-- Academics Hero -->
  <section class="academics-hero">
    <div class="academics-hero-inner">
      <h1><?php the_title(); ?></h1>
    </div>
  </section>

  <!-- Academics Main Content -->
  <section class="academics-content">
    <div class="academics-container">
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
