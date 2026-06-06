<?php if (has_post_thumbnail($post->ID)) : ?>
	<?php $featured_image_url = wp_get_attachment_url(get_post_thumbnail_id($post->ID), 'full'); ?>
	<section id="hero" class="flex bg-black items-center justify-center p-20 md:p-32 lg:p-36" style="background-image:url(<?php echo $featured_image_url; ?>);background-size:cover;background-position:center;background-repeat:no-repeat">	
<?php else : ?>
	<section id="hero" class="flex bg-black items-center justify-center p-20 md:p-32 lg:p-36">
<?php endif; ?>
	<h1 class="text-4xl md:text-5xl lg:text-6xl font-medium text-white">
		<?php echo the_title(); ?>
	</h1>
</section>