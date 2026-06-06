<?php

function elevate_get_event_status($event_id)
{
    $event_date = get_field('event_date', $event_id);

    if (!$event_date) {
        return 'unknown';
    }

    $today = current_time('Ymd');

    return ($event_date >= $today) ? 'upcoming' : 'past';
}

function elevate_format_event_date($event_date)
{
    if (!$event_date) {
        return '';
    }

    $date_obj = DateTime::createFromFormat('Ymd', $event_date);

    return $date_obj ? $date_obj->format('M j, Y') : '';
}

function elevate_format_event_time($time_string)
{
    if (!$time_string) {
        return '';
    }

    $timestamp = strtotime($time_string);

    return $timestamp ? date('g:i A', $timestamp) : $time_string;
}

function elevate_user_can_edit_event($event_id, $user_id = 0)
{
    $user_id = $user_id ?: get_current_user_id();

    if (!$user_id) {
        return false;
    }

    if (current_user_can('edit_others_posts')) {
        return true;
    }

    $post = get_post($event_id);

    if (!$post) {
        return false;
    }

    return (int) $post->post_author === (int) $user_id;
}

function elevate_user_can_delete_event($event_id, $user_id = 0)
{
    $user_id = $user_id ?: get_current_user_id();

    if (!$user_id) {
        return false;
    }

    if (current_user_can('delete_others_posts')) {
        return true;
    }

    $post = get_post($event_id);

    if (!$post) {
        return false;
    }

    return (int) $post->post_author === (int) $user_id;
}

function elevate_serialize_event($event_id, $context = array())
{
    $post = get_post($event_id);

    if (!$post || $post->post_type !== 'event') {
        return null;
    }

    $current_user_id = get_current_user_id();

    $event_date = get_field('event_date', $event_id);
    $start_time = get_field('event_start_time', $event_id);
    $end_time   = get_field('event_end_time', $event_id);
    $event_url  = get_field('event_url', $event_id);
    $event_type = get_field('event_type', $event_id);
    $location   = get_field('event_location', $event_id);

    $allow_registration         = (bool) get_field('allow_registration', $event_id);
    $allow_plus_ones            = (bool) get_field('allow_plus_ones', $event_id);
    $max_plus_ones_per_attendee = (int) get_field('max_plus_ones_per_attendee', $event_id);
    $max_attendees              = (int) get_field('max_total_attendees', $event_id);
    $current_attendee_count     = function_exists('count_event_attendees') ? count_event_attendees($event_id) : 0;
    $already_registered         = function_exists('user_already_registered')
        ? user_already_registered($event_id, $current_user_id)
        : false;

    $is_full = $max_attendees > 0 && $current_attendee_count >= $max_attendees;

    $author_id   = (int) $post->post_author;
    $author_name = get_the_author_meta('display_name', $author_id);

    $item = array(
        'id'          => $event_id,
        'title'       => get_the_title($event_id),
        'description' => apply_filters('the_content', $post->post_content),
        'excerpt'     => has_excerpt($event_id) ? get_the_excerpt($event_id) : wp_trim_words(wp_strip_all_tags($post->post_content), 30),
        'date'        => $event_date,
        'startTime'   => $start_time,
        'endTime'     => $end_time,
        'displayDate' => elevate_format_event_date($event_date),
        'displayTime' => elevate_format_event_time($start_time),
        'location'    => $location ? $location : '',
        'eventUrl'    => $event_url ? $event_url : '',
        'eventType'   => $event_type ? $event_type : '',
        'status'      => elevate_get_event_status($event_id),
        'author'      => array(
            'id'   => $author_id,
            'name' => $author_name ? $author_name : '',
        ),
        'permissions' => array(
            'canEdit'            => elevate_user_can_edit_event($event_id, $current_user_id),
            'canDelete'          => elevate_user_can_delete_event($event_id, $current_user_id),
            'canDuplicate'       => elevate_user_can_edit_event($event_id, $current_user_id),
            'canRsvp'            => is_user_logged_in() && $allow_registration,
            'canViewAttendees'   => is_user_logged_in(),
            'canManageAttendees' => current_user_can('edit_others_posts'),
        ),
        'registration' => array(
            'enabled'                 => $allow_registration,
            'allowPlusOnes'           => $allow_plus_ones,
            'maxPlusOnesPerAttendee'  => $max_plus_ones_per_attendee,
            'maxAttendees'            => $max_attendees,
            'currentAttendeeCount'    => $current_attendee_count,
            'isFull'                  => $is_full,
            'alreadyRegistered'       => $already_registered,
        ),
        'links' => array(
            'edit' => elevate_user_can_edit_event($event_id, $current_user_id)
                ? add_query_arg('eid', $event_id, home_url('/add-event/'))
                : '',
        ),
    );

    return $item;
}
