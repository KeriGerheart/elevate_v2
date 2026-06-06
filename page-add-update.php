<?php
/* Template Name: Add Update */
acf_form_head();
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url());
    exit;
}
get_header();
get_template_part('sidebar');
get_template_part('includes/user-header');
?>

<main class="ml-64">
    <div class="max-w-2xl mx-auto p-4 bg-white rounded shadow">
        <h2 class="text-xl font-bold mb-4 text-darker_green">Share an Update</h2>
        <?php
        $GLOBALS['acf_form_context'] = 'member_update';
        acf_form([
            'post_id' => 'new_post',
            'new_post' => [
                'post_type' => 'member_update',
                'post_status' => 'publish',
            ],
            'post_title' => true,
            'post_content' => true,
            'submit_value' => 'Submit Update',
        ]);


        ?>
    </div>
</main>

<?php get_footer(); ?>