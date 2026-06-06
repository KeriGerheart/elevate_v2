<?php
$current_user = wp_get_current_user();
$user_id = $current_user->ID;
$first_name = $current_user->first_name;
$avatar_url = get_user_meta($user_id, 'photo', true); // Adjust if you use a different field
?>

<div class="flex justify-between items-center py-4 px-6 ml-64">
    <!-- Left: Logo or Image -->
    <div class="flex items-center gap-2">
        <img src="<?php echo get_template_directory_uri(); ?>/img/1mm.svg" alt="$1M a Month" class="top-0 absolute">
    </div>

    <!-- Right: Welcome Dropdown -->
    <div class="relative group">
        <button class="flex items-center gap-2 text-darker_green font-medium focus:outline-none">
            <span>Welcome, <?php echo esc_html($first_name); ?></span>
            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
            <?php if ($avatar_url): ?>
                <img src="<?php echo esc_url($avatar_url); ?>" alt="Avatar" class="w-8 h-8 rounded-full object-cover">
            <?php else: ?>
                <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-sm text-white">
                    <?php echo strtoupper(substr($first_name, 0, 1)); ?>
                </div>
            <?php endif; ?>
        </button>

        <!-- Dropdown -->
        <div class="absolute right-0 w-40 bg-white border rounded-lg shadow-lg opacity-0 group-hover:opacity-100 pointer-events-none group-hover:pointer-events-auto transition duration-150 z-10">
            <a href="<?php echo esc_url(home_url('/dashboard')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a>
            <a href="<?php echo esc_url(wp_logout_url(home_url('/login'))); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign Out</a>
        </div>
    </div>
</div>
