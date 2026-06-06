<?php
/* Template Name: Dashboard */
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url());
    exit;
}


get_header();
get_template_part('includes/user-header');


$current_user = wp_get_current_user();
$user_id = $current_user->ID;
$photo_url = get_user_meta($user_id, 'photo', true);
$company = get_user_meta($user_id, 'company', true);
$power_team = get_user_meta($user_id, 'power_team', true);
$tagline = get_user_meta($user_id, 'tagline', true);
$member_since = get_user_meta($user_id, 'member_since', true);
$formatted_date = '';
if ($member_since) {
    $date_obj = DateTime::createFromFormat('Ymd', $member_since);
    if ($date_obj) {
        $formatted_date = $date_obj->format('m/d/y');
    }
}
$msp_completion_date = get_user_meta($user_id, 'msp_completion_date', true);
$formatted_msp_date = '';

if ($msp_completion_date) {
    $date_obj = DateTime::createFromFormat('Ymd', $msp_completion_date);
    if ($date_obj) {
        $formatted_msp_date = $date_obj->format('m/d/y');
    }
}
$mentor_id = get_user_meta($user_id, 'mentor', true);
$mentor_name = 'Not set';

if ($mentor_id) {
    $mentor_user = get_userdata($mentor_id);
    if ($mentor_user) {
        $mentor_name = $mentor_user->first_name . ' ' . $mentor_user->last_name;
    }
}
?>
<div x-data="{ open: true }" class="flex min-h-screen relative" x-cloak>
    <?php get_template_part('sidebar'); ?>



    <main
        :class="['transition-all duration-300 flex-1', open ? 'ml-64' : 'ml-0']">
        <?php if (isset($_GET['referral']) && $_GET['referral'] === 'submitted') : ?>
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 4000)"
                x-show="show"
                x-transition
                class="max-w-3xl mx-auto mt-6 px-4 py-3 rounded-xl bg-green-100 text-green-800 text-sm font-medium text-center">
                ✅ Referral submitted successfully!
            </div>
        <?php endif; ?>

        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 bg-off_white rounded-xl">
            <div class="flex gap-7 align-center pt-7">
                <h1 class="text-darker_green">Dashboard</h1>
                <div class="flex gap-2">
                    <p class="text-darker_green/70 self-center">Welcome back, <span class="text-darker_green font-bold"><?php echo esc_html($current_user->first_name); ?></span></p>
                    <a class="underline text-xs text-darker_green self-center" href="<?php echo esc_url(wp_logout_url(home_url('/login/'))); ?>">Not you? Log out</a>
                </div>
            </div>
            <div class="pb-6">
                <div class="bg-white rounded-xl p-6 text-darker_green hover:shadow-xl hover:border hover:border-main_green">
                    <div class="bg-off_white rounded-xl px-2 py-1 text-alert_red border border-alert_red w-max mb-3">
                        <div class="flex gap-2">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/exclamation-triangle-solid.svg" alt="" class="h-5" />
                            <p>You are currently on probation</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-semibold">My Stats Overview</h2>
                        <h2 class="font-semibold">06/24/2024 - 06/24/2025</h2>
                    </div>

                    <div class="flex gap-2 mb-4 items-center">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/contribution.svg" alt="" class="h-6" />
                        <h2 class="font-semibold">Contributions</h2>
                    </div>
                    <div class="grid grid-cols-4 gap-6 flex-1 pb-6">

                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>Referrals Given</h3>
                            <p>35</p>
                            <p>$8,013.00</p>
                        </div>
                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>Visitors</h3>
                            <p class="italic">Within date range</p>
                            <p>8</p>
                        </div>
                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>Visitors</h3>
                            <p class="italic">from 1/1/25</p>
                            <p>8</p>
                        </div>
                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>121s</h3>
                            <p>48</p>
                        </div>

                    </div>
                    <div class="flex gap-2 mb-4 items-center">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/status.svg" alt="" class="h-6" />
                        <h2 class="font-semibold">Membership Standing</h2>
                    </div>

                    <div class="grid grid-cols-4 gap-6 flex-1 pb-6">

                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>Meetings</h3>
                            <p>43</p>
                            <div x-data="{ tooltipOpen: false }" class="relative text-center mt-2">
                                <div
                                    @click="tooltipOpen = !tooltipOpen"
                                    @mouseover="tooltipOpen = true"
                                    @mouseleave="tooltipOpen = false"
                                    class="inline-flex items-center gap-1 mx-auto text-sm text-main_green italic cursor-pointer"
                                    aria-label="Explanation for total contributions">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/question-light.svg" alt="" class="h-4" />
                                    How is this calculated?

                                </div>

                                <div
                                    x-show="tooltipOpen"
                                    x-transition
                                    @click.outside="tooltipOpen = false"
                                    class="absolute z-50 mt-2 left-1/2 -translate-x-1/2 w-64 text-xs text-white bg-gray-800 rounded-lg p-3 shadow-lg">
                                    <strong>Meetings</strong><br />
                                    The total number of meetings held this period, less meetings while you are on a medical leave.
                                </div>
                            </div>
                        </div>
                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>Total Absences</h3>
                            <p>0</p>

                            <div x-data="{ tooltipOpen: false }" class="relative text-center mt-2">
                                <div
                                    @click="tooltipOpen = !tooltipOpen"
                                    @mouseover="tooltipOpen = true"
                                    @mouseleave="tooltipOpen = false"
                                    class="inline-flex items-center gap-1 mx-auto text-sm text-main_green italic cursor-pointer"
                                    aria-label="Explanation for total contributions">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/question-light.svg" alt="" class="h-4" />
                                    How is this calculated?

                                </div>

                                <div
                                    x-show="tooltipOpen"
                                    x-transition
                                    @click.outside="tooltipOpen = false"
                                    class="absolute z-50 mt-2 left-1/2 -translate-x-1/2 w-64 text-xs text-white bg-gray-800 rounded-lg p-3 shadow-lg">
                                    <strong>Total Absences</strong><br />
                                    Missing a meeting is one absence, arriving late or leaving early is half an absence, a sub missing a meeting is one absence, having a sub attend more than 5 times in a 6 month period is one absence.
                                </div>
                            </div>
                        </div>
                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>Total Contributions</h3>
                            <p>91</p>
                            <div x-data="{ tooltipOpen: false }" class="relative text-center mt-2">
                                <div
                                    @click="tooltipOpen = !tooltipOpen"
                                    @mouseover="tooltipOpen = true"
                                    @mouseleave="tooltipOpen = false"
                                    class="inline-flex items-center gap-1 mx-auto text-sm text-main_green italic cursor-pointer"
                                    aria-label="Explanation for total contributions">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/question-light.svg" alt="" class="h-4" />
                                    How is this calculated?

                                </div>

                                <div
                                    x-show="tooltipOpen"
                                    x-transition
                                    @click.outside="tooltipOpen = false"
                                    class="absolute z-50 mt-2 left-1/2 -translate-x-1/2 w-64 text-xs text-white bg-gray-800 rounded-lg p-3 shadow-lg">
                                    <strong>Total Contributions</strong><br />
                                    Sum of referrals given, 121s, and visitors during this period.
                                </div>
                            </div>

                        </div>
                        <div class="bg-off_white rounded-xl p-4 text-alert_red border border-alert_red flex flex-col justify-center text-center">
                            <h3>Average</h3>
                            <p>1.3</p>
                            <div x-data="{ tooltipOpen: false }" class="relative text-center mt-2">
                                <div
                                    @click="tooltipOpen = !tooltipOpen"
                                    @mouseover="tooltipOpen = true"
                                    @mouseleave="tooltipOpen = false"
                                    class="inline-flex items-center gap-1 mx-auto text-sm text-main_green italic cursor-pointer"
                                    aria-label="Explanation for total contributions">
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/question-light.svg" alt="" class="h-4" />
                                    How is this calculated?

                                </div>

                                <div
                                    x-show="tooltipOpen"
                                    x-transition
                                    @click.outside="tooltipOpen = false"
                                    class="absolute z-50 mt-2 left-1/2 -translate-x-1/2 w-64 text-xs text-white bg-gray-800 rounded-lg p-3 shadow-lg">
                                    <strong>Average</strong><br />
                                    Your total contributions divided by the number of possible meetings during this period.
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex gap-2 mb-4 items-center">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/attendance.svg" alt="" class="h-6" />
                            <h2 class="font-semibold">Attendance</h2>
                        </div>

                        <h2 class="font-semibold">12/24/2024 - 06/24/2025</h2>
                    </div>
                    <div class="grid grid-cols-5 gap-6 flex-1 pb-6">

                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>Present</h3>
                            <p>23</p>
                        </div>
                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>Sub</h3>
                            <p>0</p>
                        </div>
                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>Absent</h3>
                            <p>0</p>
                        </div>
                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>Left Early /<br />Arrived Late</h3>
                            <p>0</p>
                        </div>
                        <div class="bg-off_white rounded-xl p-4 text-darker_green border border-main_green flex flex-col justify-center text-center">
                            <h3>Medical Leave</h3>
                            <p>0</p>
                        </div>
                    </div>
                    <div class="flex gap-2 mb-4 items-center">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/exclamation-triangle-solid.svg" alt="" class="h-6" />
                        <h2 class="font-semibold text-alert_red">Alerts</h2>
                    </div>

                    <div class="bg-off_white rounded-xl px-2 py-1 text-alert_red border border-alert_red mb-3">
                        <p>You are currently on probation</p>
                        <p>Your average is below 1.5. You need to do 5 things to raise your average to 1.5.</p>
                        <p>You have exceeded 2 absences for this period. Is there an action item for that?</p>
                        <p>You have less than 4 visitors since 1/1/25. Invite some people!</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6">
                <div class="left-dashboard-col">
                    <div
                        x-data="{
    page: 1,
    loading: false,
    showModal: false,
    modalTitle: '',
    modalContent: '',
    loadUpdates() {
      this.loading = true;
      fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          action: 'load_more_updates',
          page: this.page
        })
      })
      .then(res => res.text())
      .then(html => {
        if (html.trim() !== '') {
          this.$refs.list.insertAdjacentHTML('beforeend', html);
          this.page++;
        } else {
          this.loading = 'done'; // You could use this to hide the Load More button
        }
        this.loading = false;
      });
    }
  }"
                        x-init="() => {
  loadUpdates();

  $nextTick(() => {
    $refs.list.addEventListener('click', (e) => {
      const btn = e.target.closest('button[data-title]');
      if (btn) {
        console.log('Encoded content:', btn.dataset.content);
        try {
          const decoded = atob(btn.dataset.content);
          console.log('Decoded content:', decoded);
          modalTitle = btn.dataset.title;
          modalContent = decoded;
          showModal = true;
        } catch (error) {
          console.error('Error decoding content:', error);
        }
      }
    });
  });
}"


                        class="bg-white rounded-xl p-6 text-darker_green hover:shadow-xl hover:border hover:border-main_green">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="font-semibold">Member Updates</h2>
                            <a href="<?php echo esc_url(home_url('/add-update/')); ?>" class="button_primary text-sm">+ Add Update</a>
                        </div>

                        <ul x-ref="list" class="space-y-4">
                            <!-- AJAX-loaded updates will be inserted here -->
                        </ul>

                        <div class="mt-4 text-center">
                            <button
                                @click="loadUpdates"
                                x-show="!loading"
                                class="button_primary text-sm px-4 py-2">Load More</button>
                            <p x-show="loading === true" class="text-gray-500 text-sm">Loading...</p>
                            <p x-show="loading === 'done'" class="text-gray-400 text-sm">No more updates.</p>
                        </div>

                        <!-- Modal -->
                        <div
                            x-show="showModal"
                            x-transition
                            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                            <div class="bg-white rounded-lg shadow-xl p-6 max-w-lg w-full relative">
                                <button
                                    @click="showModal = false"
                                    class="absolute top-2 right-2 text-gray-600 hover:text-black text-xl">&times;</button>
                                <h3 class="text-lg font-bold mb-2 text-darker_green" x-text="modalTitle"></h3>
                                <div class="text-sm text-gray-800" x-html="modalContent"></div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="right-dashboard-col">
                    <?php
                    $args = [
                        'post_type'      => 'referral',
                        'posts_per_page' => 5,
                        'meta_key'       => 'referral_date',
                        'orderby'        => 'meta_value',
                        'order'          => 'DESC',
                        'meta_query'     => [
                            [
                                'key'     => 'recipient_user',
                                'value'   => $user_id, // already set as $current_user->ID earlier
                                'compare' => '='
                            ]
                        ]
                    ];

                    $referrals_query = new WP_Query($args);
                    ?>

                    <div class="bg-white rounded-xl p-6 text-darker_green hover:shadow-xl hover:border hover:border-main_green mb-6 flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="font-semibold">Referrals Received</h2>
                            <a href="<?php echo esc_url(home_url('/referrals/')); ?>" class="button_primary text-sm">+ View All</a>
                        </div>
                        <div class="flex-1">
                            <?php if ($referrals_query->have_posts()) : ?>
                                <?php while ($referrals_query->have_posts()) : $referrals_query->the_post(); ?>
                                    <?php
                                    $referral_date = get_field('referral_date');
                                    $referrer_name = get_the_author_meta('display_name');
                                    $referral_type = get_field('referral_type');

                                    $formatted_date = $referral_date ? date('m/d/y', strtotime($referral_date)) : 'Unknown Date';

                                    switch ($referral_type) {
                                        case 'social':
                                            $description = 'shared something of yours on social media';
                                            break;
                                        case 'someone_else':
                                            $description = 'referred someone to you';
                                            break;
                                        case 'myself':
                                            $description = 'referred themselves to you';
                                            break;
                                        default:
                                            $description = 'submitted a referral';
                                    }
                                    ?>
                                    <p><span class="font-medium"><?php echo esc_html($formatted_date); ?>:</span> <?php echo esc_html($referrer_name); ?> <?php echo esc_html($description); ?></p>
                                <?php endwhile; ?>
                                <?php wp_reset_postdata(); ?>
                            <?php else : ?>
                                <p>No referrals yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 text-darker_green hover:shadow-xl hover:border hover:border-main_green mb-6 flex flex-col justify-between">
                        <a href="#">
                            <h2 class="font-bold mb-2">Current Guest List</h2>
                            <p>View guest list for meeting on 6/18/25</p>
                        </a>
                    </div>
                    <div class="bg-white rounded-xl p-6 text-darker_green hover:shadow-xl hover:border hover:border-main_green mb-6 flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="font-semibold">My Attendance</h2>
                            <a href="<?php echo esc_url(home_url('/add-update/')); ?>" class="button_primary text-sm">+ View All</a>
                        </div>
                        <div class="flex-1">
                            <p><span class="font-medium">01/01/25:</span> Attended</p>
                            <p><span class="font-medium">01/01/24:</span> Attended</p>
                            <p><span class="font-medium">01/01/23:</span> Attended</p>
                            <p><span class="font-medium">01/01/22:</span> Sub, Sub Name, Attended</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 text-darker_green hover:shadow-xl hover:border hover:border-main_green mb-6 flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="font-semibold">Upcoming Events</h2>
                            <a href="<?php echo esc_url(home_url('/add-update/')); ?>" class="button_primary text-sm">+ View All Events</a>
                        </div>
                        <div class="flex-1">
                            <p class="pb-2">list next 5 events</p>
                            <p class="pb-4">Next Main meeting date</p>
                        </div>


                    </div>
                </div>

            </div>
            <?php
            $debug_query = new WP_Query([
                'post_type' => 'referral',
                'posts_per_page' => 1
            ]);

            if ($debug_query->have_posts()) {
                $debug_query->the_post();
                echo '<pre>';
                print_r(get_fields());
                echo '</pre>';
                wp_reset_postdata();
            }

            ?>
            <?php /* 
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6">



                <div class="bg-white rounded-xl p-6 text-lg hover:shadow-xl hover:border hover:border-main_green">
                    <h2 class="text-darker_green font-bold">My Quick Info</h2>
                    <div class="flex flex-col mb-6">

                        <p><span class="font-medium">Power Team:</span> <?php echo esc_html($power_team ?: 'None assigned'); ?></p>
                        <p><span class="font-medium">MSP Completion Date:</span> <?php echo esc_html($formatted_msp_date ?: 'Not set'); ?></p>
                        <p><span class="font-medium">Accelerater Completion Date:</span> Date</p>
                        <p><span class="font-medium">Mentor:</span> <a href="#"><?php echo esc_html($mentor_name); ?></a></p>
                        <p><span class="font-medium">Committee Roles:</span> Power Team Coordinator - Tech</p>
                        <p><span class="font-medium">Last Presented:</span> Date</p>
                        <p><span class="font-medium">Active Leave/Probation:</span> None</p>




                    </div>
                </div>

            </div>
            */ ?>

    </main>
</div>
<?php get_footer(); ?>