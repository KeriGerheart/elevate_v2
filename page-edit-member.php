<?php
/* Template Name: Edit Member (Admin Only) */
acf_form_head();

if (!current_user_can('administrator')) {
    wp_redirect(home_url());
    exit;
}

get_header();

$user_id = $_GET['user_id'] ?? null;

if ($user_id && get_userdata($user_id)):
?>

<div class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-6">Edit Member Info</h1>

    <div class="bg-white shadow p-6 rounded-xl">
        <?php
        acf_form([
            'form_attributes' => ['id' => 'edit-member-form'],
            'post_id'         => 'user_' . $user_id,
            'field_groups'    => ['86'], 
            'submit_value'    => 'Save Changes',
            'return'          => add_query_arg(['updated' => 'true'], get_permalink())
        ]);
        ?>
    </div>
</div>

<?php else: ?>
    <p class="text-center mt-10 text-red-600">User not found.</p>
<?php endif;

get_footer(); ?>
