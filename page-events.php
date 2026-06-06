<?php
/* Template Name: Events */

if (!is_user_logged_in()) {
    wp_redirect(wp_login_url());
    exit;
}

get_header();
get_template_part('sidebar');
get_template_part('includes/user-header');
?>

<main class="ml-64">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 bg-off_white rounded-xl">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-darker_green">Events</h1>

            <a
                href="<?php echo esc_url(home_url('/add-event/')); ?>"
                class="inline-flex items-center gap-2 px-4 py-2 bg-main_green text-white text-sm font-semibold rounded-lg shadow hover:bg-green-700 transition">
                Add Event
            </a>
        </div>

        <div id="events-app"></div>
    </div>
</main>

<div id="event-modal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full relative">
        <button id="close-event-modal" class="absolute top-2 right-4 text-2xl text-gray-500 hover:text-black">&times;</button>
        <div id="event-modal-content" class="p-6 overflow-y-auto max-h-[80vh]"></div>
    </div>
</div>

<div id="attendees-modal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl max-w-xl w-full relative p-6">
        <button id="close-attendees-modal" class="absolute top-2 right-4 text-2xl text-gray-500 hover:text-black">&times;</button>
        <h2 id="modal-event-title" class="text-2xl font-bold text-darker_green mb-4">Attendees</h2>
        <ul id="attendees-list" class="space-y-2"></ul>
    </div>
</div>

<?php get_footer(); ?>