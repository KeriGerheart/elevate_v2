<?php

function elevate_set_logged_by_user_on_121_save($post_id)
{
    if (get_post_type($post_id) !== 'one_to_one') {
        return;
    }

    if (!get_field('logged_by_user', $post_id)) {
        update_field('logged_by_user', get_current_user_id(), $post_id);
    }
}
add_action('acf/save_post', 'elevate_set_logged_by_user_on_121_save', 20);

function elevate_populate_user_choices_for_field($field)
{
    $users = get_users(array(
        'orderby' => 'display_name',
        'order'   => 'ASC',
    ));

    $choices = array();

    foreach ($users as $user) {
        $choices[$user->ID] = $user->display_name;
    }

    $field['choices'] = $choices;

    return $field;
}
add_filter('acf/load_field/name=met_with', 'elevate_populate_user_choices_for_field');
add_filter('acf/load_field/name=mentor', 'elevate_populate_user_choices_for_field');

function elevate_populate_recipient_user_choices($field)
{
    $users = get_users(array(
        'orderby' => 'display_name',
        'order'   => 'ASC',
    ));

    $choices = array();

    foreach ($users as $user) {
        $choices[$user->ID] = trim($user->first_name . ' ' . $user->last_name);
    }

    $field['choices'] = $choices;

    return $field;
}
add_filter('acf/load_field/name=recipient_user', 'elevate_populate_recipient_user_choices');

function elevate_hide_admin_only_user_fields($field)
{
    if (!current_user_can('administrator')) {
        if (in_array($field['name'], array(
            'member_since',
            'msp_completion_date',
            'committees',
            'power_team_coordinator',
            'mentor',
        ), true)) {
            return false;
        }
    }

    return $field;
}
add_filter('acf/prepare_field', 'elevate_hide_admin_only_user_fields');

function elevate_prepare_post_title_field($field)
{
    if (!empty($GLOBALS['acf_form_context'])) {
        switch ($GLOBALS['acf_form_context']) {
            case 'event':
                $field['label'] = 'Event Name';
                break;
            case 'member_update':
                $field['label'] = 'Update Title';
                break;
        }
    }

    return $field;
}
add_filter('acf/prepare_field/name=_post_title', 'elevate_prepare_post_title_field');

function elevate_prepare_post_content_field($field)
{
    if (!empty($GLOBALS['acf_form_context'])) {
        switch ($GLOBALS['acf_form_context']) {
            case 'event':
                $field['label'] = 'Event Details';
                break;
            case 'member_update':
                $field['label'] = 'Update Details';
                break;
        }
    }

    return $field;
}
add_filter('acf/prepare_field/name=_post_content', 'elevate_prepare_post_content_field');

function elevate_render_referral_field_wrapper_attributes($wrapper, $field)
{
    if (!acf_get_form_data('referral_form')) {
        return $wrapper;
    }

    $left_fields = array(
        'referring_member',
        'to',
        'date',
        'type',
        'full_name_of_referral',
        'referrals_email',
        'referrals_phone',
    );

    $right_fields = array(
        'action_you_should_take',
        'comments',
    );

    if (in_array($field['name'], $left_fields, true)) {
        $wrapper['class'] .= ' col-span-1';
    } elseif (in_array($field['name'], $right_fields, true)) {
        $wrapper['class'] .= ' col-span-1 md:col-span-2';
    }

    return $wrapper;
}
add_filter('acf/render_field_wrapper_attributes', 'elevate_render_referral_field_wrapper_attributes', 10, 2);
