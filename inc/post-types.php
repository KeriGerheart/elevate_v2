<?php

function register_121_post_type()
{
    register_post_type('one_to_one', array(
        'labels' => array(
            'name'          => '121s',
            'singular_name' => '121 Meeting',
            'add_new'       => 'Log New 121',
            'add_new_item'  => 'Log New 121 Meeting',
            'edit_item'     => 'Edit 121',
            'new_item'      => 'New 121',
            'view_item'     => 'View 121',
            'search_items'  => 'Search 121s',
            'not_found'     => 'No 121s found',
        ),
        'public'          => false,
        'show_ui'         => true,
        'has_archive'     => false,
        'capability_type' => 'post',
        'supports'        => array('title', 'editor'),
        'menu_icon'       => 'dashicons-groups',
    ));
}
add_action('init', 'register_121_post_type');

function register_events_cpt()
{
    register_post_type('event', array(
        'labels' => array(
            'name'          => 'Events',
            'singular_name' => 'Event',
            'add_new_item'  => 'Add New Event',
            'edit_item'     => 'Edit Event',
        ),
        'public'          => true,
        'has_archive'     => true,
        'menu_icon'       => 'dashicons-calendar-alt',
        'show_in_rest'    => true,
        'supports'        => array('title', 'editor'),
        'capability_type' => 'post',
    ));
}
add_action('init', 'register_events_cpt');

function register_referral_cpt()
{
    register_post_type('referral', array(
        'labels' => array(
            'name'          => 'Referrals',
            'singular_name' => 'Referral',
            'add_new'       => 'Add Referral',
            'add_new_item'  => 'Add New Referral',
            'edit_item'     => 'Edit Referral',
            'new_item'      => 'New Referral',
            'view_item'     => 'View Referral',
            'all_items'     => 'All Referrals',
        ),
        'public'          => false,
        'show_ui'         => true,
        'has_archive'     => false,
        'menu_position'   => 25,
        'supports'        => array('title'),
        'capability_type' => 'post',
        'show_in_rest'    => true,
    ));
}
add_action('init', 'register_referral_cpt');

function register_member_update_cpt()
{
    register_post_type('member_update', array(
        'labels' => array(
            'name'          => 'Member Updates',
            'singular_name' => 'Member Update',
        ),
        'public'          => true,
        'has_archive'     => false,
        'show_in_rest'    => true,
        'supports'        => array('title', 'editor', 'author', 'custom-fields'),
        'capability_type' => 'post',
    ));
}
add_action('init', 'register_member_update_cpt');
