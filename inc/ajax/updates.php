<?php

function elevate_load_more_updates()
{
    $paged = isset($_POST['page']) ? intval($_POST['page']) : 1;

    $query = new WP_Query(array(
        'post_type'      => 'member_update',
        'posts_per_page' => 10,
        'paged'          => $paged,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();

            $author_id = get_the_author_meta('ID');
            $name      = get_the_author_meta('first_name') . ' ' . get_the_author_meta('last_name');
            $avatar    = get_avatar($author_id, 32);
            $title     = get_the_title();
            $content   = apply_filters('the_content', get_the_content());

            $encoded_content = base64_encode($content);
?>
            <li class="flex items-start space-x-4 border-b pb-4">
                <div class="flex-shrink-0"><?php echo $avatar; ?></div>
                <div>
                    <p class="text-sm text-darker_green">
                        <span class="font-semibold"><?php echo esc_html($name); ?></span>
                        shared an update:
                        <button
                            class="text-main_green hover:underline font-medium"
                            data-title="<?php echo esc_attr($title); ?>"
                            data-content="<?php echo esc_attr($encoded_content); ?>">
                            <?php echo esc_html($title); ?>
                        </button>
                    </p>
                </div>
            </li>
<?php
        }
    }

    wp_die();
}
add_action('wp_ajax_load_more_updates', 'elevate_load_more_updates');
add_action('wp_ajax_nopriv_load_more_updates', 'elevate_load_more_updates');
