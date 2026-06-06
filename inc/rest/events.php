<?php

function elevate_register_event_rest_routes()
{
    register_rest_route('custom/v1', '/events', array(
        'methods'             => 'GET',
        'callback'            => 'elevate_get_events',
        'permission_callback' => function () {
            return is_user_logged_in();
        },
    ));

    register_rest_route('custom/v1', '/events/(?P<id>\d+)', array(
        'methods'             => 'GET',
        'callback'            => 'elevate_get_event',
        'permission_callback' => function () {
            return is_user_logged_in();
        },
    ));

    register_rest_route('custom/v1', '/events/(?P<id>\d+)/rsvp', array(
        'methods'  => 'POST',
        'callback' => 'elevate_rsvp_event',
        'permission_callback' => function () {
            return is_user_logged_in();
        },
    ));

    register_rest_route('custom/v1', '/events/(?P<id>\d+)/rsvp', array(
        'methods'  => 'DELETE',
        'callback' => 'elevate_cancel_rsvp_event',
        'permission_callback' => function () {
            return is_user_logged_in();
        },
    ));

    register_rest_route('custom/v1', '/events/(?P<id>\d+)/attendees', array(
        'methods'  => 'GET',
        'callback' => 'elevate_get_event_attendees',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('custom/v1', '/events/(?P<id>\d+)/attendees/(?P<userId>\d+)', array(
        'methods'  => 'DELETE',
        'callback' => 'elevate_remove_event_attendee',
        'permission_callback' => function () {
            return current_user_can('edit_others_posts');
        },
    ));
}
add_action('rest_api_init', 'elevate_register_event_rest_routes');

function elevate_get_event($request)
{
    $event_id = (int) $request['id'];

    if (!$event_id || get_post_type($event_id) !== 'event') {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Invalid event.',
        ), 404);
    }

    $item = elevate_serialize_event($event_id);

    if (!$item) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Event not found.',
        ), 404);
    }

    return new WP_REST_Response(array(
        'success' => true,
        'item'    => $item,
    ), 200);
}

function elevate_get_events($request)
{
    $scope    = sanitize_text_field($request->get_param('scope') ?: 'upcoming');
    $page     = max(1, (int) ($request->get_param('page') ?: 1));
    $per_page = max(1, min(50, (int) ($request->get_param('per_page') ?: 10)));

    $today = current_time('Ymd');

    $meta_query = array(
        array(
            'key'     => 'event_date',
            'compare' => 'EXISTS',
        ),
    );

    $order = 'ASC';

    if ($scope === 'past') {
        $meta_query[] = array(
            'key'     => 'event_date',
            'value'   => $today,
            'compare' => '<',
            'type'    => 'NUMERIC',
        );
        $order = 'DESC';
    } else {
        $meta_query[] = array(
            'key'     => 'event_date',
            'value'   => $today,
            'compare' => '>=',
            'type'    => 'NUMERIC',
        );
        $order = 'ASC';
    }

    $query = new WP_Query(array(
        'post_type'      => 'event',
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'paged'          => $page,
        'meta_key'       => 'event_date',
        'orderby'        => 'meta_value_num',
        'order'          => $order,
        'meta_query'     => $meta_query,
    ));

    $items = array();

    if ($query->have_posts()) {
        foreach ($query->posts as $post) {
            $serialized = elevate_serialize_event($post->ID);

            if ($serialized) {
                $items[] = $serialized;
            }
        }
    }

    return new WP_REST_Response(array(
        'items' => $items,
        'pagination' => array(
            'page'       => $page,
            'perPage'    => $per_page,
            'totalItems' => (int) $query->found_posts,
            'totalPages' => (int) $query->max_num_pages,
        ),
        'filters' => array(
            'scope' => $scope,
        ),
    ), 200);
}
function elevate_remove_event_attendee($request)
{
    $event_id = (int) $request['id'];
    $user_id_to_remove = (int) $request['userId'];

    if (!$event_id || get_post_type($event_id) !== 'event') {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Invalid event ID',
        ), 400);
    }

    $rsvps = get_normalized_rsvps($event_id);

    $updated_rsvps = array_filter($rsvps, function ($rsvp) use ($user_id_to_remove) {
        return (int) $rsvp['user_id'] !== $user_id_to_remove;
    });

    update_post_meta($event_id, '_event_rsvps', array_values($updated_rsvps));

    return new WP_REST_Response(array(
        'success' => true,
        'message' => 'RSVP removed successfully.',
        'attendees' => elevate_get_event_attendees($request)->get_data(),
    ), 200);
}

function elevate_process_event_rsvp($event_id, $guest_names = array())
{
    $event_id = (int) $event_id;
    $guest_names = is_array($guest_names) ? $guest_names : array();
    $guest_count = count($guest_names);

    $user_id = get_current_user_id();
    $user_info = get_userdata($user_id);
    $user_name = $user_info ? $user_info->display_name : 'Anonymous';

    if (!$event_id || get_post_type($event_id) !== 'event') {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Invalid event ID',
        ), 400);
    }

    $rsvps = get_normalized_rsvps($event_id);

    if (user_already_registered($event_id, $user_id)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'You’ve already RSVP’d.',
        ), 409);
    }

    $max_attendees = get_max_attendees($event_id);
    $current_attendee_count = count_event_attendees($event_id);
    $new_total = $current_attendee_count + 1 + $guest_count;

    if ($max_attendees && $new_total > $max_attendees) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'This event is full.',
        ), 403);
    }

    $rsvps[] = array(
        'user_id'     => $user_id,
        'name'        => $user_name,
        'guest_names' => $guest_names,
        'timestamp'   => time(),
    );

    update_post_meta($event_id, '_event_rsvps', $rsvps);

    return new WP_REST_Response(array(
        'success' => true,
        'message' => 'You’ve successfully RSVP’d!',
        'event'   => elevate_serialize_event($event_id),
    ), 200);
}

function elevate_rsvp_event($request)
{
    $event_id = (int) $request['id'];
    $params = $request->get_json_params();

    $guest_names = isset($params['guest_names']) ? (array) $params['guest_names'] : array();

    return elevate_process_event_rsvp($event_id, $guest_names);
}

function elevate_process_cancel_event_rsvp($event_id)
{
    $event_id = (int) $event_id;
    $user_id = get_current_user_id();

    if (!$event_id || get_post_type($event_id) !== 'event') {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Invalid event ID',
        ), 400);
    }

    $rsvps = get_normalized_rsvps($event_id);

    if (empty($rsvps)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'No RSVPs found.',
        ), 404);
    }

    $updated_rsvps = array_filter($rsvps, function ($entry) use ($user_id) {
        return (int) $entry['user_id'] !== $user_id;
    });

    update_post_meta($event_id, '_event_rsvps', array_values($updated_rsvps));

    return new WP_REST_Response(array(
        'success' => true,
        'message' => 'Your RSVP has been canceled.',
        'event'   => elevate_serialize_event($event_id),
    ), 200);
}

function elevate_cancel_rsvp_event($request)
{
    $event_id = (int) $request['id'];

    return elevate_process_cancel_event_rsvp($event_id);
}

function elevate_get_event_attendees($request)
{
    $event_id = (int) $request['id'];

    if (get_post_type($event_id) !== 'event') {
        return new WP_REST_Response(array(
            'message' => 'Invalid event.',
        ), 404);
    }

    $rsvps     = get_normalized_rsvps($event_id);
    $attendees = array();

    foreach ($rsvps as $entry) {
        $user_id = isset($entry['user_id']) ? (int) $entry['user_id'] : 0;

        $guest_names = isset($entry['guest_names']) && is_array($entry['guest_names'])
            ? array_filter($entry['guest_names'], function ($name) {
                return !empty($name) && !is_numeric($name);
            })
            : array();

        $user_info = get_userdata($user_id);

        if ($user_info) {
            $first_name = get_user_meta($user_id, 'first_name', true);
            $last_name  = get_user_meta($user_id, 'last_name', true);
            $user_name  = trim($first_name . ' ' . $last_name);

            if ($user_name === '') {
                $user_name = $user_info->display_name;
            }
        } else {
            $user_name = 'Unknown User';
        }

        $attendees[] = array(
            'user_id'  => $user_id,
            'name'     => $user_name,
            'guests'   => $guest_names,
            'event_id' => $event_id,
        );
    }

    return new WP_REST_Response(array(
        'attendees' => $attendees,
    ));
}
