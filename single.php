<?php get_header(); ?>

<?php include('includes/hero.php'); ?>

<main class="bg-white mx-auto max-w-7xl py-12 px-6">
      <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <h1><?php the_title();?></h1>
        <?php the_content();?>
      <?php endwhile; else : ?>
        <p><?php _e( 'Sorry, no posts matched your criteria.' ); ?></p>
      <?php endif; ?>
</main>

<?php get_footer(); ?>