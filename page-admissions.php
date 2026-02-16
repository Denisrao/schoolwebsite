<?php
/*
Template Name: Admissions Page
*/
get_header();
?>
<main class="admissions-page">

  <!-- Admissions Hero -->
  <section class="admissions-hero">
    <div class="admissions-hero-inner">
      <h1><?php the_title(); ?></h1>
    </div>
  </section>

  <!-- Admissions Content -->
  <section class="admissions-content">
    <div class="admissions-container">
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
