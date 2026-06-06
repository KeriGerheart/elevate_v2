<?php get_header(); ?>

<?php require(get_template_directory() . '/includes/hero.php');?>

<main class="bg-white mx-auto max-w-7xl py-12 px-6">
    <div class="mx-auto max-w-3xl text-base leading-7 text-gray-700">
      <?php the_content();?>
    </div>
</main>

<?php get_footer(); ?>