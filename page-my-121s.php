<?php
/* Template Name: My 121s */
acf_form_head();
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url());
    exit;
}
get_header();

$current_user_id = get_current_user_id();

$from_date = $_GET['from_date'] ?? null;
$to_date   = $_GET['to_date'] ?? null;

// User filter (OR condition)
$user_involved_query = [
    'relation' => 'OR',
    [
        'key'     => 'logged_by_user',
        'value'   => $current_user_id,
        'compare' => '=',
    ],
    [
        'key'     => 'met_with',
        'value'   => $current_user_id,
        'compare' => '=',
    ],
];

// Full meta_query starts as an AND group
$meta_query = [
    $user_involved_query
];

// Add date range as an AND condition
if ($from_date || $to_date) {
    $from = $from_date ? date('Ymd', strtotime($from_date)) : '19000101';
    $to   = $to_date   ? date('Ymd', strtotime($to_date))   : date('Ymd');

    $meta_query[] = [
        'key'     => 'date_of_meeting', // your ACF field name
        'value'   => [$from, $to],
        'compare' => 'BETWEEN',
        'type'    => 'NUMERIC'
    ];
}

$args = [
    'post_type'      => 'one_to_one',
    'posts_per_page' => -1,
    'meta_query'     => $meta_query,
];


$meetings = get_posts($args);

?>

<div class="max-w-5xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold mb-6">My 121 Meetings</h1>

    <!-- Date filter form -->
    <form method="get" class="mb-6 flex flex-wrap gap-4 items-end">
    <div>
        <label for="from_date" class="block mb-1 font-medium">From:</label>
        <input type="date" id="from_date" name="from_date" value="<?php echo esc_attr($_GET['from_date'] ?? ''); ?>" class="border px-3 py-2 rounded-md shadow-sm">
    </div>

    <div>
        <label for="to_date" class="block mb-1 font-medium">To:</label>
        <input type="date" id="to_date" name="to_date" value="<?php echo esc_attr($_GET['to_date'] ?? ''); ?>" class="border px-3 py-2 rounded-md shadow-sm">
    </div>

    <div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Apply Filter</button>
        <?php if (!empty($_GET['from_date']) || !empty($_GET['to_date'])): ?>
            <a href="<?php echo esc_url(get_permalink()); ?>" class="ml-4 text-sm text-gray-500 hover:underline">Clear Filter</a>
        <?php endif; ?>
    </div>
</form>


    <?php if ($meetings): ?>
        <div class="bg-white shadow overflow-hidden rounded-xl">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">With</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Comments</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($meetings as $meeting): 
                        $logged_by = get_field('logged_by_user', $meeting->ID);
                        $met_with  = get_field('met_with', $meeting->ID);
                        $date      = get_field('date_of_meeting', $meeting->ID);
                        $date_obj = DateTime::createFromFormat('Ymd', $date);
                        $formatted_date = $date_obj ? $date_obj->format('m/d/Y') : '';
                        $comments  = get_field('comments', $meeting->ID);
                        $other_user_id = ($logged_by == $current_user_id) ? $met_with : $logged_by;
                        $other_user = get_user_by('ID', $other_user_id);
                    ?>
                    <pre>
<?php
echo 'Raw Date: ';
var_dump($date);
?>
</pre>

                        <tr>
                        <td class="px-6 py-4 whitespace-nowrap"><?php echo esc_html($formatted_date); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap"><?php echo esc_html($other_user->display_name); ?></td>
                        <td class="px-6 py-4 whitespace-pre-wrap text-sm text-gray-700"><?php echo esc_html($comments); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-gray-600">You haven't logged or participated in any 121s<?php echo $filter_date ? ' on that date.' : '.'; ?></p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
