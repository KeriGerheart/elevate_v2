<?php
/* Template Name: Log a 121 */
acf_form_head();
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url());
    exit;
}

get_header(); ?>


<div class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold mb-6">Log a 121 Meeting</h1>

    <div class="bg-white shadow p-6 rounded-xl">
        <?php
        acf_form(array(
            'post_id'       => 'new_post',
            'new_post'      => array(
                'post_type'   => 'one_to_one',
                'post_status' => 'publish'
            ),

            'submit_value'  => 'Log 121',
            'return'        => home_url('/dashboard/?121=logged') // optional redirect
        ));
        ?>
    </div>
</div>

<?php get_footer(); ?>
