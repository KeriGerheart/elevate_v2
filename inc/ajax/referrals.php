<?php

function elevate_load_referrals_ajax_handler()
{
    if (!is_user_logged_in()) {
        wp_send_json_error('Unauthorized', 401);
    }

    $current_user = wp_get_current_user();
    $user_id      = $current_user->ID;
    $is_admin     = current_user_can('manage_options') || current_user_can('view_all_referrals');

    $start       = isset($_POST['start']) ? sanitize_text_field($_POST['start']) : '';
    $end         = isset($_POST['end']) ? sanitize_text_field($_POST['end']) : '';
    $type        = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : '';
    $filter_user = isset($_POST['user']) ? absint($_POST['user']) : 0;

    $meta_query = array();

    if ($start) {
        $meta_query[] = array(
            'key'     => 'referral_date',
            'value'   => str_replace('-', '', $start),
            'compare' => '>=',
            'type'    => 'NUMERIC',
        );
    }

    if ($end) {
        $meta_query[] = array(
            'key'     => 'referral_date',
            'value'   => str_replace('-', '', $end),
            'compare' => '<=',
            'type'    => 'NUMERIC',
        );
    }

    if ($type) {
        $meta_query[] = array(
            'key'     => 'referral_type',
            'value'   => $type,
            'compare' => '=',
        );
    }

    $query_args = array(
        'post_type'      => 'referral',
        'post_status'    => 'publish',
        'posts_per_page' => 5,
    );

    if (!empty($meta_query)) {
        $query_args['meta_query'] = $meta_query;
    }

    if (!$is_admin) {
        $query_args['author'] = $user_id;
    } elseif ($filter_user) {
        $query_args['author'] = $filter_user;
    }

    $referrals = new WP_Query($query_args);

    if ($referrals->have_posts()) :
        while ($referrals->have_posts()) :
            $referrals->the_post();

            $referral_date  = get_field('referral_date');
            $formatted_date = $referral_date ? date('m/d/y', strtotime($referral_date)) : '—';
            $referral_type  = get_field('referral_type') ?: '—';
            $giver_name     = get_the_author_meta('display_name') ?: '—';
            $recipient_id   = get_field('recipient_user');
            $recipient      = $recipient_id ? get_user_by('id', $recipient_id) : null;
            $recipient_name = $recipient ? $recipient->display_name : '—';
            $detail_url     = get_permalink();
?>
            <tr>
                <td class="px-4 py-2 text-sm text-gray-700"><?php echo esc_html($formatted_date); ?></td>
                <td class="px-4 py-2 text-sm text-gray-700"><?php echo esc_html($referral_type); ?></td>
                <td class="px-4 py-2 text-sm text-gray-700"><?php echo esc_html($giver_name); ?></td>
                <td class="px-4 py-2 text-sm text-gray-700"><?php echo esc_html($recipient_name); ?></td>
                <td class="px-4 py-2 text-sm">
                    <a href="<?php echo esc_url($detail_url); ?>" class="text-main_green hover:underline text-sm">View</a>
                </td>
            </tr>
<?php
        endwhile;

        wp_reset_postdata();
    else :
        echo '<tr><td colspan="5" class="text-center py-4 text-gray-500">No referrals found for this filter.</td></tr>';
    endif;

    wp_die();
}
add_action('wp_ajax_load_referrals', 'elevate_load_referrals_ajax_handler');
