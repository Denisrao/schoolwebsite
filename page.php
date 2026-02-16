<?php get_header(); ?>

<main class="inner-page">

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <h1 class="page-title"><?php the_title(); ?></h1>
    </div>
  </section>

  <!-- Page Content -->
  <section class="page-body">
    <div class="container page-content">
      <?php the_content(); ?>
    </div>
  </section>

</main>

<?php get_footer(); ?>