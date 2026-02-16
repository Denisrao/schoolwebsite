<?php
/*
Template Name: Circular & Notices Page
*/
get_header();
?>
<main class="circular-page">

  <!-- Circular & Notices Hero -->
  <section class="circular-hero">
    <div class="circular-hero-inner">
      <h1><?php the_title(); ?></h1>
      <p>Stay informed with the latest updates and announcements</p>
    </div>
  </section>

  <!-- Circular & Notices Content -->
  <section class="circular-content">
    <div class="circular-container">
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
