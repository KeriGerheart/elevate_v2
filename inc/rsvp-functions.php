<?php

function count_event_attendees($event_id)
{
    $rsvps = get_post_meta($event_id, '_event_rsvps', true);

    if (!is_array($rsvps)) {
        $rsvps = [];
    } elseif (count($rsvps) === 1 && isset($rsvps[0][0]['user_id'])) {
        $rsvps = $rsvps[0];
    }

    $count = 0;
    foreach ($rsvps as $entry) {
        $count++;
        if (!empty($entry['guest_names']) && is_array($entry['guest_names'])) {
            $count += count($entry['guest_names']);
        }
    }

    return $count;
}

function get_normalized_rsvps($event_id)
{
    $rsvps = get_post_meta($event_id, '_event_rsvps', true);

    if (!is_array($rsvps)) {
        return [];
    }

    if (count($rsvps) === 1 && isset($rsvps[0][0]['user_id'])) {
        return $rsvps[0];
    }

    return $rsvps;
}

function user_already_registered($event_id, $user_id)
{
    $rsvps = get_normalized_rsvps($event_id);

    foreach ($rsvps as $entry) {
        if (!empty($entry['user_id']) && (int) $entry['user_id'] === (int) $user_id) {
            return true;
        }
    }

    return false;
}

function get_max_attendees($event_id)
{
    return (int) get_field('max_total_attendees', $event_id);
}
