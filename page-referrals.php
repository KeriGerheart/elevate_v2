<?php
/* Template Name: All Referrals */

if (!is_user_logged_in()) {
    wp_redirect(wp_login_url());
    exit;
}

get_header();
$current_user = wp_get_current_user();
$user_id = $current_user->ID;

// Custom capability for future roles
$can_view_all = current_user_can('manage_options') || current_user_can('view_all_referrals');
?>

<div x-data="referralFilter()" class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-darker_green mb-6">Referrals</h1>

    <!-- Filter Form -->
    <form @submit.prevent="fetchReferrals" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium text-gray-700">Start Date</label>
            <input type="date" x-model="filters.start" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">End Date</label>
            <input type="date" x-model="filters.end" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Type</label>
            <select x-model="filters.type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">All</option>
                <option value="given">Given</option>
                <option value="received">Received</option>
            </select>
        </div>
        <?php if ($can_view_all) : ?>
            <div>
                <label class="block text-sm font-medium text-gray-700">User ID (debug)</label>
                <input type="text" x-model="filters.user" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
        <?php endif; ?>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-600">Date</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-600">Type</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-600">From</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-600">To</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody x-ref="tableBody" class="bg-white divide-y divide-gray-200">
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500">Loading referrals...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    function referralFilter() {
        return {
            filters: {
                start: '',
                end: '',
                type: '',
                <?php if ($can_view_all) : ?>
                    user: '',
                <?php endif; ?>
            },
            fetchReferrals() {
                const formData = new URLSearchParams(this.filters);
                fetch('<?php echo admin_url('admin-ajax.php?action=load_referrals'); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: formData.toString(),
                    })
                    .then(res => res.text())
                    .then(html => {
                        this.$refs.tableBody.innerHTML = html;
                    });
            },
            init() {
                this.fetchReferrals();
            }
        }
    }
</script>

<?php get_footer(); ?>