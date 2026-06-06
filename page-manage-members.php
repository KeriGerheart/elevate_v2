<?php
/* Template Name: Manage Members (Admin Only) */

if (!current_user_can('administrator')) {
    wp_redirect(home_url());
    exit;
}

get_header();

$members = get_users([
    'role'    => 'member',
    'orderby' => 'display_name',
    'order'   => 'ASC',
]);

?>

<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-darker_green mb-8">Manage Members</h1>

    <div class="bg-white shadow rounded-xl overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-4 py-3 font-medium">Name</th>
                    <th class="px-4 py-3 font-medium">Email</th>
                    <th class="px-4 py-3 font-medium">Company</th>
                    <th class="px-4 py-3 font-medium">Power Team</th>
                    <th class="px-4 py-3 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($members as $user): 
                    $company     = get_user_meta($user->ID, 'company', true);
                    $power_team  = get_user_meta($user->ID, 'power_team', true);
                ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800"><?php echo esc_html($user->display_name); ?></td>
                        <td class="px-4 py-3 text-gray-600"><?php echo esc_html($user->user_email); ?></td>
                        <td class="px-4 py-3 text-gray-600"><?php echo esc_html($company ?: '—'); ?></td>
                        <td class="px-4 py-3 text-gray-600"><?php echo esc_html($power_team ?: '—'); ?></td>
                        <td class="px-4 py-3">
                            <a href="<?php echo esc_url(home_url("/admin/edit-member/?user_id={$user->ID}")); ?>" class="text-blue-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php get_footer(); ?>
