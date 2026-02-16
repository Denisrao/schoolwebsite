<?php
/*
Template Name: News Page
*/
get_header();
?>
<main class="news-page">

  <!-- News Hero -->
  <section class="news-hero">
    <div class="news-hero-inner">
      <h1><?php the_title(); ?></h1>
      <p>Latest updates, announcements, and school highlights</p>
    </div>
  </section>

  <!-- News Listing -->
  <section class="news-listing">
    <div class="news-container">

      <?php
      $news_query = new WP_Query(array(
        'post_type'      => 'post',
        'posts_per_page' => 6,
      ));

      if ($news_query->have_posts()) :
        while ($news_query->have_posts()) : $news_query->the_post();
      ?>
      
        <article class="news-card">
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p class="news-date"><?php echo get_the_date(); ?></p>
          <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
          <a class="news-readmore" href="<?php the_permalink(); ?>">Read More</a>
        </article>

      <?php
        endwhile;
        wp_reset_postdata();
      else :
        echo '<p>No news available at the moment.</p>';
      endif;
      ?>

    </div>
  </section>

</main>

<?php get_footer(); ?>
