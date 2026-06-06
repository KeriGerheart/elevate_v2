<?php
/* Template Name: Add Referral */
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
    <div class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8 bg-off_white rounded-xl">
        <h1 class="text-3xl font-bold text-darker_green mb-6">Add Referral</h1>

        <div class="bg-white p-6 rounded-xl shadow">
            <?php
            acf_set_form_data('referral_form', true);
            acf_form([
                'post_id'       => 'new_post',
                'new_post'      => [
                    'post_type'   => 'referral',
                    'post_status' => 'publish',
                ],
                'field_groups'  => ['122'],
                'submit_value'  => 'Submit Referral',
                'return'        => home_url('/dashboard/?referral=submitted'),
                'html_before_fields' => '<div class="grid grid-cols-1 md:grid-cols-2 gap-6">',
                'html_after_fields'  => '</div>',
            ]);
            ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>