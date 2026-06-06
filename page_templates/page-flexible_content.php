<?php
/* Template Name: Flexible Content */
?>

<?php get_header(); ?>

<main class="bg-white mx-auto max-w-7xl py-12 px-6">
  <div class="mx-auto max-w-1xl text-base leading-7 text-gray-700">
<?php

// Check value exists.
if( have_rows('flexible_content') ):

    // Loop through rows.
    while ( have_rows('flexible_content') ) : the_row();

		// Case: Slider.
		if( get_row_layout() == 'slider_block' ):

			include get_template_directory() . '/includes/flex_sections/slider.php';

        // Case: Multi Column
        elseif( get_row_layout() == 'multi_column_block' ):

            include get_template_directory() . '/includes/flex_sections/multi-column.php';

        // Case: Multi Image Column
        elseif( get_row_layout() == 'multi_img_column_block' ):

            include get_template_directory() . '/includes/flex_sections/multi-img-column.php';

        endif;

    // End loop.
    endwhile;

// No value.
else :
    // Do something...
endif;
?>
	
    </div>
</main>

<?php get_footer(); ?>