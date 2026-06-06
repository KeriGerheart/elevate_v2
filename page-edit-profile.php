<?php
/* Template Name: Edit Profile */
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url());
    exit;
}

get_header();
get_template_part('sidebar'); 
get_template_part('includes/user-header');

$current_user = wp_get_current_user();
$photo_id = get_user_meta($current_user->ID, 'profile_photo', true);
$photo_url = get_user_meta($current_user->ID, 'photo', true);

?>
<main class="ml-64 mr-6">
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 bg-off_white rounded-xl">
    <h1 class="text-darker_green pt-7">Edit My Profile</h1>

    <?php if ($photo_url) : ?>
    <div class="flex mb-6">
        <img src="<?php echo esc_url($photo_url); ?>" alt="Current Profile Photo" class="w-24 h-24 rounded-full object-cover border-2 border-gray-300">
    </div>
<?php endif; ?>


    <?php if (isset($_GET['updated'])) : ?>
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg">
            Profile updated successfully!
        </div>
    <?php endif; ?>

    <?php echo do_shortcode('[gravityform id="1" title="false" description="false" ajax="true"]'); ?>

    <a href="<?php echo esc_url(home_url('/dashboard/')); ?>" class="inline-block mt-6 text-blue-600 hover:underline">
        ← Back to Dashboard
    </a>
    </div>
</main>
<?php get_footer(); ?>
