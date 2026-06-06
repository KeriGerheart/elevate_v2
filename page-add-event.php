<?php
/* Template Name: Add Event */
acf_form_head();

if (!is_user_logged_in()) {
    wp_redirect(wp_login_url());
    exit;
}

get_header();
get_template_part('sidebar');
get_template_part('includes/user-header');

// Determine if editing or creating
$event_id = isset($_GET['event']) ? (int) $_GET['event'] : 0;
$is_edit = $event_id && get_post_type($event_id) === 'event';

// Check permission to edit
if ($is_edit) {
    $current_user_id = get_current_user_id();
    $event_author_id = (int) get_post_field('post_author', $event_id);

    if (!current_user_can('edit_others_posts') && $current_user_id !== $event_author_id) {
        wp_die('You do not have permission to edit this event.');
    }
}
?>

<main class="ml-64">

    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8 bg-off_white rounded-xl">
        <h1 class="text-3xl font-bold text-darker_green mb-6">
            <?php echo $is_edit ? 'Edit Event' : 'Create an Event'; ?>
        </h1>

        <div class="bg-white p-6 rounded-xl shadow">
            <?php
            $GLOBALS['acf_form_context'] = 'event';
            acf_form(array(
                'post_id' => $is_edit ? $event_id : 'new_post',
                'new_post' => array(
                    'post_type' => 'event',
                    'post_status' => 'publish'
                ),
                'post_title' => true,
                'post_content' => true,
                'submit_value' => $is_edit ? 'Update Event' : 'Submit Event',
                'return' => site_url('/events/'),
            ));
            ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>