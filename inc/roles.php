<?php

function elevate_custom_manage_privacy_options($caps, $cap, $user_id, $args)
{
    if (!is_user_logged_in()) {
        return $caps;
    }

    $user_meta = get_userdata($user_id);

    if ($user_meta && array_intersect(array('editor', 'administrator'), $user_meta->roles)) {
        if ('manage_privacy_options' === $cap) {
            $manage_name = is_multisite() ? 'manage_network' : 'manage_options';
            $caps = array_diff($caps, array($manage_name));
        }
    }

    return $caps;
}
add_action('map_meta_cap', 'elevate_custom_manage_privacy_options', 1, 4);

function elevate_register_member_role()
{
    add_role('member', 'Member', array(
        'read' => true,
    ));
}
add_action('init', 'elevate_register_member_role');

add_filter('show_admin_bar', '__return_false');
