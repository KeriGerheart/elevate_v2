<?php get_header(); ?>
<?php include('includes/hero.php'); ?>

<main class="bg-white py-16 px-6 lg:px-12 flex flex-col md:flex-row">  

    <div class="basis-3/4">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <div class="blog-tile">
        <h2><a href="<?php the_permalink();?>"><?php the_title();?></a></h2>
        <p class="meta">Written by <?php the_author(); ?></p>
        <?php the_excerpt();?>
        <p><a href="<?php the_permalink();?>">Read more</a></p>
        </div>
        <?php endwhile; else : ?>
            <p><?php _e( 'Sorry, no posts matched your criteria.' ); ?></p>
        <?php endif; ?>
    </div>

    <div class="basis-1/4 md:pl-8">
        <?php get_sidebar();?>
    </div>

</main> 

<?php get_footer(); ?>